<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\ArqueoCaja;
use FactelBundle\Form\ArqueoCajaType;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

require_once 'reader.php';

/**
 * ArqueoCaja controller.
 *
 * @Route("/arqueocajas")
 */
class ArqueoCajaController extends Controller {

    /**
     * Lists all Caja entities.
     *
     * @Route("/", name="arqueocaja")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {
       return array();
    }
    

    /**
     * Lists all ArqueoCajas entities.
     *
     * @Route("/arqueocajas", name="all_arqueocajas")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
public function cajasAction(Request $request) {
    $sEcho = $request->query->getInt('draw', 1);
    $iDisplayStart = $request->query->getInt('start', 0);
    $iDisplayLength = $request->query->getInt('length', 10);
    $sSearch = $request->query->get('search')['value'] ?? '';
    $fechaInicial = $request->query->get('fechaInicial');
    $fechaFinal   = $request->query->get('fechaFinal');

    $em = $this->getDoctrine()->getManager();
    $emisorId = $this->getUser()->getEmisor()->getId();

    $totalRecords = count($em->getRepository('FactelBundle:ArqueoCaja')->findArqueocajacount($emisorId));
    $entities = $em->getRepository('FactelBundle:ArqueoCaja')->findArqueoCajafechas($sSearch, $iDisplayStart, $iDisplayLength, $emisorId, $fechaInicial, $fechaFinal);
    
    $arqueoArray = [];
    $a = 1;

    foreach ($entities as $entity) {
        $montoInicial = floatval($entity->getMontoinicial());
        $totalFacturasIngreso = 0;
        $totalFacturasEgreso = 0;
        $summovcajaingresos = 0;
        $summovcajaegresos = 0;

        // --- BLOQUE 1: FACTURAS (CON FILTRO DE ID ÚNICO) ---
        $factarqueo = $em->getRepository('FactelBundle:ArqueoCaja')->findFacturaByArqueocaja($entity->getId(), $emisorId);
        $idsProcesados = []; // Para evitar duplicados de la consulta SQL

        foreach ($factarqueo as $facar) {    
            $idFactura = $facar->getId();
            
            // Si el ID ya se procesó, lo saltamos
            if (in_array($idFactura, $idsProcesados)) {
                continue;
            }

            $valor = floatval($facar->getValorTotal());
            
            if ($facar->getPago() == true) {
                $totalFacturasEgreso += $valor;
            } else {
                $totalFacturasIngreso += $valor;
            }

            $idsProcesados[] = $idFactura; // Marcamos como procesado
        }

        // --- BLOQUE 2: MOVIMIENTOS (EXTREMA LIMPIEZA) ---
        $movimientos = $em->getRepository('FactelBundle:MovimientoCaja')->findBy([
            'arqueo' => $entity->getId(),
            'emisor' => $emisorId
        ]);

        foreach ($movimientos as $mov) {
            if ($mov->getEstado() != 'CERRADO') {
                $desc = strtoupper($mov->getDescripcion());
                
                // Si la descripción tiene CUALQUIERA de estas palabras, NO SE SUMA
                // Esto elimina el "Generado por Factura" de raíz.
                if (strpos($desc, 'FACTURA') === false && strpos($desc, 'GENERADO') === false) {
                    $montoMov = floatval($mov->getMontomovimiento());
                    if ($mov->getTipomovimiento() == 'INGRESO') {
                        $summovcajaingresos += $montoMov;
                    } else {
                        $summovcajaegresos += $montoMov;
                    }
                }
            }
        }

        // --- TOTALES ---
        $totalFinalIngresos = $totalFacturasIngreso + $summovcajaingresos;
        $totalFinalEgresos = $totalFacturasEgreso + $summovcajaegresos;

        if ($entity->getEstado() == 'ABIERTO') {
            $estimado = $montoInicial + $totalFinalIngresos - $totalFinalEgresos;
            $dineroefectivo = 0;
            $diferencia = 0;
        } else {
            $estimado = $entity->getEstimadocaja();
            $dineroefectivo = $entity->getEfectivodisponible();
            $diferencia = $entity->getDiferencia();
        }

        $arqueoArray[] = [
            $a,                                             
            $entity->getId(),                               
            $entity->getCajas()->getNombre(),               
            $entity->getCajas()->getId(),                   
            $entity->getHoraapertura()->format('d-m-Y H:i:s'), 
            $entity->getHoracierre() ? $entity->getHoracierre()->format('d-m-Y H:i:s') : 'Sin Cerrar',                                
            number_format($estimado, 2, '.', ''),           
            '0.00',                                         
            number_format($diferencia, 2, '.', ''),         
            $entity->getEstado(),                           
            $entity->getCajas()->getNumero(),               
            number_format($montoInicial, 2, '.', ''),       
            number_format($totalFinalIngresos, 2, '.', ''), 
            number_format($totalFinalEgresos, 2, '.', ''),  
            number_format($dineroefectivo, 2, '.', ''),    
            number_format($diferencia, 2, '.', ''),        
            $entity->getComentario() ?? 'SIN COMENTARIO',   
            $entity->getHoracierre() ? $entity->getHoracierre()->format('d-m-Y H:i:s') : 'Sin Cerrar'
        ];
        $a++;
    }

    return new JsonResponse(["draw" => $sEcho, "recordsTotal" => $totalRecords, "recordsFiltered" => count($arqueoArray), "data" => $arqueoArray]);
}

    /**
     * Creates a new ArqueoCaja entity.
     *
     * @Route("/", name="arqueocaja_create")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:ArqueoCaja:new.html.twig")
     */
    public function createAction(Request $request) {
        
        $entity = new ArqueoCaja();
        $em = $this->getDoctrine()->getManager();
        $exists = $em->getRepository('FactelBundle:Cajas')->isUserExistsCajaobtenerid($this->get("security.context")->gettoken()->getuser()->getId());
        if ($exists) {
            $idcaja = $exists[0]->getId();
        } else {
            //return new Response('El usuario no está en la tabla Cajas.');
            $this->get('session')->getFlashBag()->add(
                    'notice', "DISCULPE, USTED NO TIENE ASIGNADA UNA CAJA PARA VENTA, DIRIJASE AL MODULO CAJA PARA QUE LE SEA ASIGNADA UNA CAJA"
            );
            return $this->redirect($this->generateUrl('arqueocaja'));
        }
        $form = $this->createCreateForm($entity,$idcaja);
        
        $form->handleRequest($request);
        
        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
                $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();

                $emisor = $em->getRepository('FactelBundle:Emisor')->find($emisorId);
                $entity->setEmisor($emisor);
            }
            $horaApertura = $form->get('horaaperturaa')->getData();
            $horaAperturas = \DateTime::createFromFormat('d/m/Y, H:i:s', $horaApertura);
            if ($horaAperturas === false) {
                throw new \Exception('El formato de fecha/hora es incorrecto.');
            }
            //$entity->setHoraapertura($horaApertura);
            $fechaactuializada = $horaAperturas;
            $entity->setHoraapertura($fechaactuializada);
            $entity->setEstado('ABIERTO');
            $em->persist($entity);
            $em->flush();

            return $this->redirect($this->generateUrl('arqueocaja'));
        }

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * Creates a new ArqueoCaja entity.
     *
     * @Route("/cierre_arqueo_caja", name="cierre_arqueo_caja")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:ArqueoCaja:gestioncierre.html.twig")
     */
    public function cierre_arqueo_cajaAction(Request $request) {

        if ($request->isXmlHttpRequest()) {
            $idcaja = $request->request->get("idcaja");
            $idarqueo = $request->request->get("idarqueo");
            $montoinicial = $request->request->get("montoinicial");
            $ingresos = $request->request->get("ingresos");
            $egresos = $request->request->get("egresos");
            $estimadocaja = $request->request->get("estimadocaja");
            $efectivodisponible = $request->request->get("efectivodisponible");
            $diferencia = $request->request->get("diferencia");
            $comentario = $request->request->get("comentario");

            $em = $this->getDoctrine()->getManager();
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            $emarqueo = $this->getDoctrine()->getManager();
            $arqueo = $emarqueo->getRepository('FactelBundle:ArqueoCaja')->findById($idarqueo);
            $arqueo[0]->setEstado('CERRADO');
            $arqueo[0]->setMontoinicial($montoinicial);
            $arqueo[0]->setIngresos($ingresos);
            $arqueo[0]->setEgresos($egresos);
            $arqueo[0]->setEstimadocaja($estimadocaja);
            $arqueo[0]->setEfectivodisponible($efectivodisponible);
            $arqueo[0]->setDiferencia($diferencia);
            $fechacierre = new \DateTime();
            $arqueo[0]->setHoracierre($fechacierre);
            $arqueo[0]->setComentario($comentario);
            $emarqueo->merge($arqueo[0]);
            $emarqueo->flush();
            $movimientocaja = $em->getRepository('FactelBundle:MovimientoCaja')->findMovimientoCajaByCaja($arqueo[0]->getCajas()->getId(),$emisorId);
            foreach ($movimientocaja as $movimientocaja) {
                if($movimientocaja->getEstado() != 'CERRADO'){
                    $movimientocaja->setEstado('CERRADO');
                    $movimientocaja->setArqueo($arqueo[0]);
                    $emarqueo->merge($movimientocaja);
                    $emarqueo->flush();
                }
            }
            return new JsonResponse([
                'success' => true,
                'message' => 'El ARQUEO DE LA CAJA FUE CERRADO EXITOSAMENTE!'
            ]);
        }
        return new JsonResponse([
            'success' => false,
            'message' => 'Solicitud no válida'
        ], Response::HTTP_BAD_REQUEST);
    }

    /**
     * Creates a form to create a ArqueoCaja entity.
     *
     * @param ArqueoCaja $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createCreateForm(ArqueoCaja $entity, $idcaja) {
        $form = $this->createForm(new ArqueoCajaType($this->get("security.context"),$idcaja), $entity, array(
            'action' => $this->generateUrl('arqueocaja_create'),
            'method' => 'POST',
        ));

        return $form;
    }

    /**
     * Displays a form to create a new Cajas entity.
     *
     * @Route("/nuevo", name="arqueocaja_new")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function newAction() {
        $em = $this->getDoctrine()->getManager();
        $exists = $em->getRepository('FactelBundle:Cajas')->isUserExistsCajaobtenerid($this->get("security.context")->gettoken()->getuser()->getId());
        if ($exists) {
            $idcaja = $exists[0]->getId();
        } else {
            //return new Response('El usuario no está en la tabla Cajas.');
            $this->get('session')->getFlashBag()->add(
                    'notice', "DISCULPE, USTED NO TIENE ASIGNADA UNA CAJA PARA VENTA, DIRIJASE AL MODULO CAJA PARA QUE LE SEA ASIGNADA UNA CAJA"
            );
            return $this->redirect($this->generateUrl('arqueocaja'));
        }
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $userId = $this->get("security.context")->gettoken()->getuser()->getId();
        
        $arqueoabierto = $em->getRepository('FactelBundle:ArqueoCaja')->findArqueoCajaByEmisorAbierto($emisorId, $userId);
        if($arqueoabierto){
            $this->get('session')->getFlashBag()->add(
                'notice', "DISCULPE, USTED TIENE UNA ARQUEO ABIERTO, CIERRELO PARA PODER CONTINUAR"
            );
            return $this->redirect($this->generateUrl('arqueocaja'));
        }
        $entity = new ArqueoCaja();
        $horaApertura = new \DateTime();
        $entity->setHoraapertura($horaApertura);
        $form = $this->createCreateForm($entity,$idcaja);

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    
    /**
     * Finds and displays a ArqueoCaja entity.
     *
     * @Route("/{id}", name="arqueocaja_show")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:ArqueoCaja')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find ArqueoCaja entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede ver los ArqueoCaja de su empresa"
                );
                return $this->redirect($this->generateUrl('home', array()));
            }
        }
        $deleteForm = $this->createDeleteForm($id);

        return array(
            'entity' => $entity,
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
     * Displays a form to edit an existing Cliente entity.
     *
     * @Route("/{id}/editar", name="caja_edit")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Cajas')->find($id);


        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Cajas entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede editar las Cajas de su empresa"
                );
                return $this->redirect($this->generateUrl('home', array()));
            }
        }
        $editForm = $this->createEditForm($entity);
        $deleteForm = $this->createDeleteForm($id);

        return array(
            'entity' => $entity,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
     * Creates a form to edit a Cajas entity.
     *
     * @param Cajas $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createEditForm(Cajas $entity) {
        $form = $this->createForm(new CajasType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('caja_update', array('id' => $entity->getId())),
            'method' => 'PUT',
        ));

        return $form;
    }

    /**
     * Edits an existing Cajas entity.
     *
     * @Route("/{id}", name="caja_update")
     * @Method("PUT")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:Caja:edit.html.twig")
     */
    public function updateAction(Request $request, $id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Cajas')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Cajas entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede actualizar las Cajas de su empresa"
                );
                return $this->redirect($this->generateUrl('home', array()));
            }
        }
        $deleteForm = $this->createDeleteForm($id);
        $editForm = $this->createEditForm($entity);
        $editForm->handleRequest($request);

        if ($editForm->isValid()) {
            $em->flush();

            return $this->redirect($this->generateUrl('caja_show', array('id' => $id)));
        }

        return array(
            'entity' => $entity,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
     * Deletes a Cajas entity.
     *
     * @Route("/{id}", name="caja_delete")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("DELETE")
     */
    public function deleteAction(Request $request, $id) {
        $form = $this->createDeleteForm($id);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $entity = $em->getRepository('FactelBundle:Cajas')->find($id);

            if (!$entity) {
                throw $this->createNotFoundException('Unable to find Cajas entity.');
            }
            if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
                $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
                if ($emisorId != $entity->getEmisor()->getId()) {
                    $this->get('session')->getFlashBag()->add(
                            'notice', "Solo puede borrar los Cajas de su empresa"
                    );
                    return $this->redirect($this->generateUrl('home', array()));
                }
            }
            $em->remove($entity);
            $em->flush();
        }

        return $this->redirect($this->generateUrl('caja'));
    }

    /**
     * Creates a form to delete a Cajas entity by id.
     *
     * @param mixed $id The entity id
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm($id) {
        return $this->createFormBuilder(null, array('attr' => array('id' => 'delete')))
                        ->setAction($this->generateUrl('caja_delete', array('id' => $id)))
                        ->setMethod('DELETE')
                        ->getForm()
        ;
    }

    public function getUploadRootDir() {
        // the absolute directory path where uploaded
        // documents should be saved
        return __DIR__ . '/../../../web/upload';
    }

    /**
     * eliminar a new Caja entity.
     *
     * @Route("/eliminar", name="caja_eliminar")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:Caja:new.html.twig")
     */
    public function caja_eliminarAction(Request $request) {
        $id = $request->request->get("idcaja");
        $em = $this->getDoctrine()->getManager();
        $caja = $em->getRepository('FactelBundle:Cajas')->findById($id);

        $em->remove($caja[0]);
        $em->flush();

        $this->get('session')->getFlashBag()->add(
            'success', "La Caja se ah Eliminado Correctamente"
        );
        return $this->redirect($this->generateUrl('caja', array()));
    }

    /**
     * eliminar a new Caja entity.
     *
     * @Route("/arqueocaja_gestion_cierre", name="arqueocaja_gestion_cierre")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:ArqueoCaja:gestioncierre.html.twig")
     */
    /**
 * @Route("/arqueocaja_gestion_cierre", name="arqueocaja_gestion_cierre")
 * @Method("POST")
 * @Secure(roles="ROLE_EMISOR")
 * @Template("FactelBundle:ArqueoCaja:gestioncierre.html.twig")
 */
    public function arqueocaja_gestion_cierreAction(Request $request) {
        $id = $request->request->get("idcaja");
        $idarqueo = $request->request->get("idarqueo");
        $em = $this->getDoctrine()->getManager();
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        
        $caja = $em->getRepository('FactelBundle:Cajas')->find($id);
        $arqueo = $em->getRepository('FactelBundle:ArqueoCaja')->find($idarqueo);
        
        // 1. OBTENER FACTURAS Y CLASIFICAR (Ingreso vs Egreso)
        $factarqueo = $em->getRepository('FactelBundle:ArqueoCaja')->findFacturaByArqueocaja($idarqueo, $emisorId);
        
        $totalFacturasIngreso = 0;
        $totalFacturasEgreso = 0;
        $idsProcesados = []; // Evitar duplicados por JOINs en la consulta SQL

        foreach ($factarqueo as $facar) {
            if (in_array($facar->getId(), $idsProcesados)) continue;

            $valor = floatval($facar->getValorTotal());
            
            // REGLA: pago true = Egreso, pago false = Ingreso
            if ($facar->getPago() == true) {
                $totalFacturasEgreso += $valor;
            } else {
                $totalFacturasIngreso += $valor;
            }
            $idsProcesados[] = $facar->getId();
        }

        // 2. OBTENER MOVIMIENTOS MANUALES (Filtrar automáticos)
        $movimientos = $em->getRepository('FactelBundle:MovimientoCaja')->findMovimientoCajaByCaja($id, $emisorId);
        
        $summovcajaingresos = 0;
        $summovcajaegresos = 0;

        foreach ($movimientos as $mov) {
            if ($mov->getEstado() != 'CERRADO') {
                $desc = strtoupper($mov->getDescripcion());
                
                // Ignorar movimientos generados automáticamente por facturas
                if (strpos($desc, 'FACTURA') === false && strpos($desc, 'GENERADO') === false) {
                    $monto = floatval($mov->getMontomovimiento());
                    if ($mov->getTipomovimiento() == 'INGRESO') {
                        $summovcajaingresos += $monto;
                    } else {
                        $summovcajaegresos += $monto;
                    }
                }
            }
        }

        // 3. CONSOLIDACIÓN FINAL
        $ingresosTotales = $totalFacturasIngreso + $summovcajaingresos;
        $egresosTotales = $totalFacturasEgreso + $summovcajaegresos;

        return array(
            'caja' => $caja,
            'arqueo' => $arqueo,
            'ingresos' => number_format($ingresosTotales, 2, '.', ''),
            'egresos' => number_format($egresosTotales, 2, '.', ''),
        );
    }

    /**
     * 
     * @Route("/obtenercajasreportemovimiento", name="obtenercajasreportemovimiento")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("POST")
     */

     public function obtenercajasreportemovimiento() {
        
        $em = $this->getDoctrine()->getManager();
        $user = $this->get("security.context")->getToken()->getUser();
        
       
        
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();

        // Obtener los datos filtrados y paginados
        $entities = $em->getRepository('FactelBundle:Cajas')->findObtenerArqueo($emisorId);
        
        $facturaArray = array();
        $i=0;

        foreach ($entities as $entity) {
            
            $facturaArray[$i] = [$entity->getId(),$entity->getNombre()];   
                $i++;
        }
        
        
        
        $post_data = json_encode($facturaArray);
        
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));        
    }
}
