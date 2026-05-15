<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\Emisor;
use FactelBundle\Form\EmisorType;
use JMS\SecurityExtraBundle\Annotation\Secure;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileNotFoundException;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

/**
 * Emisor controller.
 *
 * @Route("/emisor")
 */
class EmisorController extends Controller {

    /**
     * Lists all Emisor entities.
     *
     * @Route("/", name="emisor")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {
        if ($this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $em = $this->getDoctrine()->getManager();
            $planes = $em->getRepository('FactelBundle:Plan')->findBy(array("activo" => true));
            $cantidad = $em->getRepository('FactelBundle:Plan')->countfacturas();
            
            $entities = $em->getRepository('FactelBundle:Emisor')->findAll();

            $deleteForms = array();
            foreach ($entities as $entity) {
                $deleteForms[$entity->getId()] = $this->createDeleteForm($entity->getId())->createView();
            }
         

            //dump($entities);die;
            return array(
                'entities' => $entities,
                'deleteForms' => $deleteForms,
                'planes' => $planes,
                'buenas' => $cantidad
                
            );
        } else {
            $user = $this->get("security.context")->getToken()->getUser();
            return $this->render(
                            'FactelBundle:Emisor:show.html.twig', array('entity' => $user->getEmisor())
            );
        }
    }

    /**
     * @Route("/backup_d", name="copia_seguridad_db")
     * @Method("GET")
     * @Secure(roles="ROLE_ADMIN")
     * @Template()
     */
    public function copia_seguridad_dbAction() {
        $form = $this->createcopiadbForm();

        return array(
            'form' => $form->createView(),
        );
    }

    public function createcopiadbForm() {

        $builder = $this->createFormBuilder();
        $builder->setAction($this->generateUrl('create-copia'));
        $builder->setMethod('POST');

        //$builder->add('Productos', 'file');

        $builder->add('import', 'submit', array(
            'label' => 'Generar Copia DB',
            'attr' => array('class' => 'import'),
        ));
        return $builder->getForm();
    }

    /**
     * @Route("/backup_data", name="copia_seguridad_data")
     * @Method("GET")
     * @Secure(roles="ROLE_ADMIN")
     * @Template()
     */
    public function copia_seguridad_dataAction() {
        $form = $this->createcopiadataForm();

        return array(
            'form' => $form->createView(),
        );
    }

    public function createcopiadataForm() {

        $builder = $this->createFormBuilder();
        $builder->setAction($this->generateUrl('create-copia-data'));
        $builder->setMethod('POST');

        //$builder->add('Productos', 'file');

        $builder->add('import', 'submit', array(
            'label' => 'Generar Copia DATA',
            'attr' => array('class' => 'import'),
        ));
        return $builder->getForm();
    }

    /**
     * @Route("/backup_emisores", name="copia_seguridad_emisores")
     * @Method("GET")
     * @Secure(roles="ROLE_ADMIN")
     * @Template()
     */
    public function copia_seguridad_emisoresAction() {
        $form = $this->createcopiaemisoresForm();

        return array(
            'form' => $form->createView(),
        );
    }

    public function createcopiaemisoresForm() {

        $builder = $this->createFormBuilder();
        $builder->setAction($this->generateUrl('create-copia-emisores'));
        $builder->setMethod('POST');

        //$builder->add('Productos', 'file');

        $builder->add('import', 'submit', array(
            'label' => 'Exportar Emisores',
            'attr' => array('class' => 'import'),
        ));
        return $builder->getForm();
    }

    /**
     * Creates a new Emisor entity.
     *
     * @Route("/", name="emisor_create")
     * @Secure(roles="ROLE_ADMIN")
     * @Method("POST")
     * @Template("FactelBundle:Emisor:new.html.twig")
     */
    public function createAction(Request $request) {
        $entity = new Emisor();
        $form = $this->createCreateForm($entity);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $numeroArtesanoCalificado = $form->get('numeroartesanocalificado')->getData();
            $fullDirArchivo = $form['dirDocAutorizados']->getData();
            if (!is_dir($fullDirArchivo)) {
                mkdir($fullDirArchivo, 0777, true);
            }
            $dirAutorizado = $fullDirArchivo;
            if (!is_dir($dirAutorizado)) {
                mkdir($dirAutorizado, 0777, true);
            }
            $entity->setDirDocAutorizados($dirAutorizado);
            $newLogo = $form['logo']->getData();
            $newLogo->move($fullDirArchivo, $newLogo->getClientOriginalName());
            $newFirma = $form['firma']->getData();
            $newFirma->move($fullDirArchivo, $newFirma->getClientOriginalName());

            $entity->setDirLogo($fullDirArchivo . "/" . $newLogo->getClientOriginalName());
            $entity->setDirFirma($fullDirArchivo . "/" . $newFirma->getClientOriginalName());
            if($form->get('artesanocalificado')->getData() == 'SI'){
                $entity->setNumeroartesanocalificado($numeroArtesanoCalificado);
            }else{
                $entity->setNumeroartesanocalificado('');
            }
            $em = $this->getDoctrine()->getManager();
            $em->persist($entity);
            $em->flush();

            return $this->redirect($this->generateUrl('emisor'));
        }

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * Creates a new Emisor entity.
     *
     * @Route("/configurar-plan", name="config-plan")
     * @Secure(roles="ROLE_ADMIN")
     * @Method("POST")
     */
    public function configAction(Request $request) {
        $fechaInicio = $request->request->get("fechaInicial");
        $fechaFin = $request->request->get("fechaFinal");
        $idPlan = $request->request->get("plan");
        $idEmisor = $request->request->get("idEmisor");
        $em = $this->getDoctrine()->getManager();
        $emisor = new Emisor();
        $emisor = $em->getRepository('FactelBundle:Emisor')->find($idEmisor);
        $plan = $em->getRepository('FactelBundle:Plan')->find($idPlan);
        $fechaModificada = str_replace("/", "-", $fechaInicio);
        $fecha = new \DateTime($fechaModificada);

        $emisor->setFechaInicio($fecha);
        $fechaModificada = str_replace("/", "-", $fechaFin);
        $fecha = new \DateTime($fechaModificada);
        $emisor->setFechaFin($fecha);
        $emisor->setPlan($plan);
        $emisor->setCantComprobante(0);
        $emisor->setCantidadFactura($plan->getCantComprobante());
        $em->persist($emisor);
        $em->flush();

        $this->get('session')->getFlashBag()->add(
                'confirm', "Se ha configurado el plan " . $plan->getNombre() . " al emisor " . $emisor->getRazonSocial()
        );
        return $this->redirect($this->generateUrl('emisor'));
    }

    /**
     * Creates a new Emisor entity.
     *
     * @Route("/configurar-factura", name="config-factura")
     * @Secure(roles="ROLE_ADMIN")
     * @Method("POST")
     */
    /*public function configFacturaAction(Request $request) {
        $factura = $request->request->get("factura");
        $idEmisor = $request->request->get("idEmisor2");
        //dump('entrando papa',$idEmisor,$factura);die;
        $em = $this->getDoctrine()->getManager();
        $emisor = new Emisor();

        $emisor = $em->getRepository('FactelBundle:Emisor')->find($idEmisor);
        $emisor->setCantidadFactura($factura);
        $em->persist($emisor);
        $em->flush();

        $this->get('session')->getFlashBag()->add(
                'confirm', "Se ha configurado la meta de la factura para al emisor " . $emisor->getRazonSocial()
        );
        return $this->redirect($this->generateUrl('emisor'));
    }*/

    /**
     * Creates a form to create a Emisor entity.
     *
     * @param Emisor $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createCreateForm(Emisor $entity) {
        $form = $this->createForm(new EmisorType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('emisor_create'),
            'method' => 'POST',
            'attr' => array('id' => "create")
        ));


        return $form;
    }

    /**
     * Displays a form to edit an existing Emisor entity.
     *
     * @Route("/borrar-doc-prueba", name="borrar_doc")
     * @Secure(roles="ROLE_EMISOR_ADMIN,ROLE_EMISOR")
     * @Method("GET")
     */
    public function deleteDocumentoPrueba() {
        $em = $this->getDoctrine()->getManager();
        $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        $emisor = new Emisor();
        $emisor = $em->getRepository('FactelBundle:Emisor')->find($emisorId);
        foreach ($emisor->getFacturas() as $factura) {
            if ($factura->getAmbiente() == "1") {
                foreach ($factura->getMensajes() as $mensaje) {
                    $em->remove($mensaje);
                }

                foreach ($factura->getFacturasHasProducto() as $facturaHasProducto) {
                    foreach ($facturaHasProducto->getImpuestos() as $impuesto) {
                        $em->remove($impuesto);
                    }
                    foreach ($facturaHasProducto->getDetallesAdicionales() as $detalle) {
                        $em->remove($detalle);
                    }
                    $em->remove($facturaHasProducto);
                }
                $reembolsos = $factura->getReembolsos();
                foreach ($reembolsos as $reembolso) {
                    $em->remove($reembolso);
                }
                
                $em->remove($factura);
            }
        }

        foreach ($emisor->getNotasCredito() as $notaCredito) {
            if ($notaCredito->getAmbiente() == "1") {
                foreach ($notaCredito->getMensajes() as $mensaje) {
                    $em->remove($mensaje);
                }

                foreach ($notaCredito->getNotaCreditoHasProducto() as $notaCreditoHasProducto) {
                    foreach ($notaCreditoHasProducto->getImpuestos() as $impuesto) {
                        $em->remove($impuesto);
                    }
                    foreach ($notaCreditoHasProducto->getDetallesAdicionales() as $detalle) {
                        $em->remove($detalle);
                    }
                    $em->remove($notaCreditoHasProducto);
                }
                $em->remove($notaCredito);
            }
        }
        foreach ($emisor->getNotasDebito() as $notaDebito) {
            if ($notaDebito->getAmbiente() == "1") {
                foreach ($notaDebito->getMensajes() as $mensaje) {
                    $em->remove($mensaje);
                }

                foreach ($notaDebito->getMotivos() as $motivo) {
                    $em->remove($motivo);
                }
                foreach ($notaDebito->getImpuestos() as $impuesto) {
                    $em->remove($impuesto);
                }
                $em->remove($notaDebito);
            }
        }

        foreach ($emisor->getRetencion() as $retencion) {
            if ($retencion->getAmbiente() == "1") {
                foreach ($retencion->getMensajes() as $mensaje) {
                    $em->remove($mensaje);
                }

                foreach ($retencion->getImpuestos() as $impuestos) {
                    $em->remove($impuestos);
                }
                $em->remove($retencion);
            }
        }

        foreach ($emisor->getGuias() as $guia) {
            if ($guia->getAmbiente() == "1") {
                foreach ($guia->getMensajes() as $mensaje) {
                    $em->remove($mensaje);
                }

                foreach ($guia->getGuiasHasProducto() as $guiaHasProducto) {
                    $em->remove($guiaHasProducto);
                }
                $em->remove($guia);
            }
        }
        
        foreach ($emisor->getLiquidacionescompra() as $liquidacion) {
            if ($liquidacion->getAmbiente() == "1") {
                foreach ($liquidacion->getMensajes() as $mensaje) {
                    $em->remove($mensaje);
                }
                foreach ($liquidacion->getLiquidacionesCompraHasProducto() as $liquidacionCompraHasProducto) {
                     foreach ($liquidacionCompraHasProducto->getImpuestos() as $impuesto) {
                        $em->remove($impuesto);
                    }
                    $em->remove($liquidacionCompraHasProducto);
                }
                
                $reembolsos = $liquidacion->getReembolsos();
                foreach ($reembolsos as $reembolso) {
                    $em->remove($reembolso);
                }
                
                $em->remove($liquidacion);
            }
        }
        $em->flush();
        return $this->redirect($this->generateUrl('home'));
    }

    /**
     * Displays a form to create a new Emisor entity.
     *
     * @Route("/nuevo", name="emisor_new")
     * @Secure(roles="ROLE_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function newAction() {
        $entity = new Emisor();
        $form = $this->createCreateForm($entity);

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * Finds and displays a Emisor entity.
     *
     * @Route("/{id}", name="emisor_show")
     * @Method("GET")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Emisor')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Emisor entity.');
        }

        $deleteForm = $this->createDeleteForm($id);

        return array(
            'entity' => $entity,
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
     * Displays a form to edit an existing Emisor entity.
     *
     * @Route("/{id}/editar", name="emisor_edit")
     * @Secure(roles="ROLE_ADMIN, ROLE_EMISOR_ADMIN,ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Emisor')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Emisor entity.');
        }
        //dump($entity);die;
        $editForm = $this->createEditForm($entity);
        $deleteForm = $this->createDeleteForm($id);

        return array(
            'entity' => $entity,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
     * Creates a form to edit a Emisor entity.
     *
     * @param Emisor $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createEditForm(Emisor $entity) {
        $form = $this->createForm(new EmisorType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('emisor_update', array('id' => $entity->getId())),
            'method' => 'PUT',
            'attr' => array('id' => "update")
        ));

        return $form;
    }

    /**
     * Edits an existing Emisor entity.
     *
     * @Route("/{id}", name="emisor_update")
     * @Method("PUT")
     * @Secure(roles="ROLE_ADMIN, ROLE_EMISOR_ADMIN,ROLE_EMISOR")
     * @Template("FactelBundle:Emisor:edit.html.twig")
     */
    public function updateAction(Request $request, $id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Emisor')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Emisor entity.');
        }
        $passfirma = $entity->getPassFirma();
        $passcorreo = $entity->getPassCorreo();

        $dirlogo = $entity->getDirLogo();
        $dirfirma = $entity->getDirFirma();

        $deleteForm = $this->createDeleteForm($id);
        $editForm = $this->createEditForm($entity);
        $editForm->handleRequest($request);

        if ($editForm->isValid()) {
            if($entity->getPassFirma() == 'defecto'){
                $entity->setPassFirma($passfirma);
            }
            if($entity->getPassCorreo() == 'defecto'){
                $entity->setPassCorreo($passcorreo);
            }
            if (isset($editForm['dirDocAutorizados'])) {
                $fullDirArchivo = $editForm['dirDocAutorizados']->getData();
                if (!is_dir($fullDirArchivo)) {
                    mkdir($fullDirArchivo, 0777, true);
                }
            } else {
                $fullDirArchivo = $entity->getDirDocAutorizados();
            }
            
            $dirAutorizado = $fullDirArchivo;
            $entity->setDirDocAutorizados($dirAutorizado);
            $newLogo = $editForm['logo']->getData();
            if (preg_match("/" . preg_quote($newLogo->getClientOriginalName(), '/') . "/", $dirlogo)) {
                //echo "La palabra '{$newLogo->getClientOriginalName()}' se encontró.";
            } else {
                //echo "La palabra '{$newLogo->getClientOriginalName()}' no se encontró.";
                $newLogo->move($fullDirArchivo, $newLogo->getClientOriginalName());
            }
            
            $newFirma = $editForm['firma']->getData();
            if (preg_match("/" . preg_quote($newFirma->getClientOriginalName(), '/') . "/", $dirfirma)) {
                //echo "La palabra '{$newLogo->getClientOriginalName()}' se encontró.";
            } else {
                //echo "La palabra '{$newLogo->getClientOriginalName()}' no se encontró.";
                $newFirma->move($fullDirArchivo, $newFirma->getClientOriginalName());
            }
            $entity->setDirLogo($fullDirArchivo . "/" . $newLogo->getClientOriginalName());
            $entity->setDirFirma($fullDirArchivo . "/" . $newFirma->getClientOriginalName());
            $em->persist($entity);
            $em->flush();
            return $this->redirect($this->generateUrl('emisor_show', array('id' => $id)));
        }

        return array(
            'entity' => $entity,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
     * Deletes a Emisor entity.
     * @Secure(roles="ROLE_ADMIN")
     * @Route("/{id}", name="emisor_delete")
     * @Method("DELETE")
     */
    public function deleteAction(Request $request, $id) {
        $form = $this->createDeleteForm($id);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $entity = $em->getRepository('FactelBundle:Emisor')->find($id);

            if (!$entity) {
                throw $this->createNotFoundException('Unable to find Emisor entity.');
            }

            $em->remove($entity);
            $em->flush();
        }

        return $this->redirect($this->generateUrl('emisor'));
    }

    /**
     * Creates a form to delete a Emisor entity by id.
     *
     * @param mixed $id The entity id
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm($id) {
        return $this->createFormBuilder(null, array('attr' => array('id' => 'delete')))
                        ->setAction($this->generateUrl('emisor_delete', array('id' => $id)))
                        ->setMethod('DELETE')
                        ->getForm()
        ;
    }

    /**
     *
     * @Route("/create-copia-emisores", name="create-copia-emisores")
     * @Method("POST")
     * @Secure(roles="ROLE_ADMIN")
     */
    public function create_copia_emisoresAction(Request $request) {
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        if ($this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisores = $em->getRepository('FactelBundle:Emisor')->findAll();
        } else {
            $emisores = $em->getRepository('FactelBundle:Emisor')->findById($this->get("security.context")->gettoken()->getuser()->getEmisor()->getId());
        }

        $facturaArray = array();
        $i = 0;
        
        foreach ($emisores as $entity) {
            if($entity->getPlan() == null){
                $plan = 'sin plan';
            }else{
                $plan = $entity->getPlan()->getPeriodo().' - $'.$entity->getPlan()->getPrecio().'- Cant:'.$entity->getPlan()->getCantComprobante();
            }
            if($entity->getNombreComercial() == '' or $entity->getNombreComercial() == null){
                $comercial = '---';
            }else{
                $comercial = $entity->getNombreComercial();
            }
            if($entity->getObligadoContabilidad() == 'SI'){
                $obligado = 'SI';
            }else{
                $obligado = 'NO';
            }
            if($entity->getDirLogo() == '' or $entity->getDirLogo() == null){
                $dirlogo = '---';
            }else{
                $dirlogo = $entity->getDirLogo();
            }
            if($entity->getDirFirma() == '' or $entity->getDirFirma() == null){
                $dirfirma = '---';
            }else{
                $dirfirma = $entity->getDirFirma();
            }
            if($entity->getDirDocAutorizados() == '' or $entity->getDirDocAutorizados() == null){
                $dirdocautorizados = '---';
            }else{
                $dirdocautorizados = $entity->getDirDocAutorizados();
            }
            if($entity->getContribuyenteEspecial() == '' or $entity->getContribuyenteEspecial() == null){
                $contribuyenteespecial = '---';
            }else{
                $contribuyenteespecial = $entity->getContribuyenteEspecial();
            }
            $facturaArray[$i] = [$plan,
                $entity->getRuc(),
                $entity->getAmbiente() == 1 ? 'Pruebas' : 'Producción',
                $entity->getTipoEmision() == 1 ? 'Normal' : 'Indisponibilidad SRI',
                $entity->getRazonSocial(),
                $comercial,
                $entity->getDireccionMatriz(),
                $contribuyenteespecial,
                $obligado,
                $dirlogo,
                $dirfirma,
                $dirdocautorizados,
                $entity->getPassFirma() != null ? $entity->getPassFirma() : '---',
                $entity->getServidorCorreo() != null ? $entity->getServidorCorreo() : '---',
                $entity->getCorreoRemitente() != null ? $entity->getCorreoRemitente() : '---',
                $entity->getPassCorreo() != null ? $entity->getPassCorreo() : '---',
                $entity->getPuerto(),
                $entity->getSSL() == 0 || $entity->getSSL() == null ? 'NO' : 'SI',
                $entity->getActivo() == 1  ? 'ACTIVO' : 'INACTIVO',
                $entity->getCantComprobante(),
                $entity->getFechaInicio() != null ? $entity->getFechaInicio() : '---',
                $entity->getFechaFin() != null ? $entity->getFechaFin() : '---',
                $entity->getResolucionAgenteRetencion() != null ? $entity->getResolucionAgenteRetencion() : '---'
            ];   
            $i++;
        }
        
        $phpExcelObject = $this->get('phpexcel')->createPHPExcelObject();

        $phpExcelObject->getProperties()
                ->setCreator("InvoExress")
                ->setLastModifiedBy("InvoExress")
                ->setTitle("Emisores")
                ->setSubject("Emisores")
                ->setDescription("Emisores")
                ->setKeywords("Emisores");

        $phpExcelObject->setActiveSheetIndex(0);
        $phpExcelObject->getActiveSheet()->setTitle("Emisores");

        $phpExcelObject->setActiveSheetIndex(0)
                ->setCellValue('A2', '#')
                ->setCellValue('B2', 'Plan')
                ->setCellValue('C2', 'Ruc')
                ->setCellValue('D2', 'Ambiente')
                ->setCellValue('E2', 'Tipo Emision')
                ->setCellValue('F2', 'Razon Social')
                ->setCellValue('G2', 'Nombre Comercial')
                ->setCellValue('H2', 'Direccion Matriz')
                ->setCellValue('I2', 'contribuyente Especial')
                ->setCellValue('J2', 'Obligado Contabilidad')
                ->setCellValue('K2', 'Logo')
                ->setCellValue('L2', 'Firma')
                ->setCellValue('M2', 'DocAutorizados')
                ->setCellValue('N2', 'Pass Firma')
                ->setCellValue('O2', 'Servidor Correo')
                ->setCellValue('P2', 'Correo Remitente')
                ->setCellValue('Q2', 'Pass Correo')
                ->setCellValue('R2', 'Puerto')
                ->setCellValue('S2', 'SSL')
                ->setCellValue('T2', 'ACTIVO/INACTIVO')
                ->setCellValue('U2', 'Cant Comprobantes')
                ->setCellValue('V2', 'Fecha Inicio Plan')
                ->setCellValue('W2', 'Fecha Fin Plan')
                ->setCellValue('X2', 'Resolucion Agente retencion')
        ;
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('A')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('B')
                ->setWidth(25);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('C')
                ->setWidth(15);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('D')
                ->setWidth(70);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('E')
                ->setWidth(30);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('F')
                ->setWidth(80);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('G')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('H')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('I')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('J')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('K')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('L')
                ->setWidth(25);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('M')
                ->setWidth(15);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('N')
                ->setWidth(70);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('O')
                ->setWidth(30);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('P')
                ->setWidth(80);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('Q')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('R')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('S')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('T')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('U')
                ->setWidth(15);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('V')
                ->setWidth(70);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('W')
                ->setWidth(30);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('X')
                ->setWidth(80);

        $row = 3;
        $no = 0;
        foreach ($facturaArray as $value) {
            $phpExcelObject->setActiveSheetIndex(0)
                    ->setCellValue('A' . $row, $no)
                    ->setCellValue('B' . $row, $value[0])
                    ->setCellValue('C' . $row, $value[1])
                    ->setCellValue('D' . $row, $value[2])
                    ->setCellValue('E' . $row, $value[3])
                    ->setCellValue('F' . $row, $value[4])
                    ->setCellValue('G' . $row, $value[5])
                    ->setCellValue('H' . $row, $value[6])
                    ->setCellValue('I' . $row, $value[7])
                    ->setCellValue('J' . $row, $value[8])
                    ->setCellValue('K' . $row, $value[9])
                    ->setCellValue('L' . $row, $value[10])
                    ->setCellValue('M' . $row, $value[11])
                    ->setCellValue('N' . $row, $value[12])
                    ->setCellValue('O' . $row, $value[13])
                    ->setCellValue('P' . $row, $value[14])
                    ->setCellValue('Q' . $row, $value[15])
                    ->setCellValue('R' . $row, $value[16])
                    ->setCellValue('S' . $row, $value[17])
                    ->setCellValue('T' . $row, $value[18])
                    ->setCellValue('U' . $row, $value[19])
                    ->setCellValue('V' . $row, $value[20])
                    ->setCellValue('W' . $row, $value[21])
                    ->setCellValue('X' . $row, $value[22])
            ;
            $row++;
            $no++;
        }

        $writer = $this->get('phpexcel')->createWriter($phpExcelObject, 'Excel5');
        $response = $this->get('phpexcel')->createStreamedResponse($writer);

        $dispositionHeader = $response->headers->makeDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT, 'Emisores.xls'
        );
        $response->headers->set('Content-Type', 'text/vnd.ms-excel; charset=utf-8');
        $response->headers->set('Pragma', 'public');
        $response->headers->set('Cache-Control', 'maxage=1');
        $response->headers->set('Content-Disposition', $dispositionHeader);

        return $response;
    }

    /**
     *
     * @Route("/create-copia", name="create-copia")
     * @Method("POST")
     * @Secure(roles="ROLE_ADMIN")
     */
    public function create_copiaAction(Request $request) {
        
        $entityManager = $this->getDoctrine()->getManager();
        // Obtener la conexión de la base de datos
        $connection = $entityManager->getConnection();
        // Obtener el nombre de la base de datos
        $databaseName = $connection->getDatabase();
        // Obtener el archivo de respaldo
        $backupFilename = 'backup_' . date('Ymd_His') . '.sql';

        // Utiliza $this->container->getParameter() para obtener los parámetros
        $kernelProjectDir = realpath(__DIR__ . '/../../..');
        $backupPath2 = $kernelProjectDir . '/copiaseguridad';
        $backupPath = $kernelProjectDir . '/copiaseguridad/' . $backupFilename;
        // Verificar si el directorio de destino existe, si no, intenta crearlo
        if (!file_exists($backupPath2) && !is_dir($backupPath2)) {
            // Intentar crear el directorio
            if (!mkdir($backupPath2, 0777, true)) {
                throw new \RuntimeException('No se pudo crear el directorio de destino.');
            }
        }
        // Ejecutar el comando mysqldump para exportar la base de datos
        $command = sprintf(
            'mysqldump -u %s -p%s %s > %s',
            $connection->getUsername(),
            $connection->getPassword(),
            $databaseName,
            $backupPath
        );
        exec($command);

        // Crear una respuesta con el archivo de respaldo como contenido
        $response = new Response(file_get_contents($backupPath));

        // Establecer las cabeceras de respuesta para la descarga del archivo
        $response->headers->set('Content-Type', 'application/sql');
        $response->headers->set('Content-Disposition', $response->headers->makeDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            $backupFilename
        ));

        // Eliminar el archivo de respaldo
        unlink($backupPath);

        return $response;
    }

    /**
     *
     * @Route("/create-copia-data", name="create-copia-data")
     * @Method("POST")
     * @Secure(roles="ROLE_ADMIN")
     */
    public function create_copia_dataAction(Request $request) {
        // Ruta del directorio a comprimir
       // $directoriocarpetacomprimir = 'C:/var/www/html/FactelWebCliente/web/DTOS/';
        //Prueba
        //$directoriocarpetacomprimir = '/home/Facturacion/Empresa2prueba/';
        //Produccion
        $directoriocarpetacomprimir = '/var/www/html/FactelWebCliente/web';
        
        // Verificar si el directorio existe
        if (!file_exists($directoriocarpetacomprimir)) {
            throw new FileNotFoundException(sprintf('El directorio "%s" no existe.', $directoriocarpetacomprimir));
        }
        
        // Nombre y ruta del archivo de respaldo
        $backupFilename = 'DTOS_EMPRESAS.zip';
        $kernelProjectDir = realpath(__DIR__ . '/../../..');

        $backupPath = $kernelProjectDir . '/copiaseguridad/' . $backupFilename;
        $backupPath2 = $kernelProjectDir . '/copiaseguridad';
        // Verificar si el directorio de destino existe, si no, intenta crearlo
        if (!file_exists($backupPath2) && !is_dir($backupPath2)) {
            // Intentar crear el directorio
            if (!mkdir($backupPath2, 0777, true)) {
                throw new \RuntimeException('No se pudo crear el directorio de destino.');
            }
        }
        // Ejecutar el comando mysqldump para exportar la base de datos
        //linux
        /*$command = sprintf(
            'zip -r %s %s',
            $backupPath,
            $directoriocarpetacomprimir
        );*/
        //exec($command);
        //windows
        // Comando para comprimir el directorio usando PowerShell
        $command = sprintf(
            'zip -r %s %s &',
            $backupPath,
            $directoriocarpetacomprimir
        );
        $process = new Process($command);
        $process->setTimeout(50000);

        try {
            $process->mustRun();
        } catch (ProcessFailedException $exception) {
            throw new \RuntimeException('Error al crear la copia de seguridad: ' . $exception->getMessage());
        }

        // Crear una respuesta con el archivo de respaldo como contenido
        $response = new Response(file_get_contents($backupPath));

        // Establecer cabeceras para la descarga
        $response->headers->set('Content-Type', 'application/zip');
        $response->headers->set('Content-Disposition', $response->headers->makeDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            $backupFilename
        ));

        // Eliminar el archivo de respaldo
        unlink($backupPath);


        return $response;
    }
    
}
