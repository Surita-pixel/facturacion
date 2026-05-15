<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\Transportador;
use FactelBundle\Form\TransportadorType;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;

require_once 'reader.php';

/**
 * Transportador controller.
 *
 * @Route("/transportador")
 */
class TransportadorController extends Controller {

    /**
     * Lists all Transportador entities.
     *
     * @Route("/", name="transportador")
     * @Secure(roles="ROLE_EMISOR, ROLE_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {
        $em = $this->getDoctrine()->getManager();
        if ($this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $entities = $em->getRepository('FactelBundle:Transportador')->findAll();
        } else {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            $entities = $em->getRepository('FactelBundle:Transportador')->findBy(array('emisor' => $emisorId));
        }
        $deleteForms = array();
        foreach ($entities as $entity) {
            $deleteForms[$entity->getId()] = $this->createDeleteForm($entity->getId())->createView();
        }

        return array(
            'entities' => $entities,
            'deleteForms' => $deleteForms,
        );
    }

    /**
     * Lists all Transportador entities.
     *
     * @Route("/transportadores", name="all_transport")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function transportadoresAction() {
        if (isset($_GET['sEcho'])) {
            $sEcho = $_GET['sEcho'];
        }
        if (isset($_GET['iDisplayStart'])) {
            $iDisplayStart = intval($_GET['iDisplayStart']);
        }
        if (isset($_GET['iDisplayLength'])) {
            $iDisplayLength = intval($_GET['iDisplayLength']);
        }
        if (isset($_GET['sSearch'])) {
            $sSearch = $_GET['sSearch'];
        }
        $em = $this->getDoctrine()->getManager();
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $count = $em->getRepository('FactelBundle:Transportador')->cantidadTransportadores($emisorId);
        $entities = $em->getRepository('FactelBundle:Transportador')->findTransportadores($sSearch, $iDisplayStart, $iDisplayLength, $emisorId);
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($entities);
        }
        $clienteArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $clienteArray[$i] = [$entity->getId(), $entity->getTipoIdentificacion(), $entity->getIdentificacion(), $entity->getNombre(), $entity->getCelular(), $entity->getCorreoElectronico(), $entity->getDireccion(), $entity->getPlaca()];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $clienteArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * Creates a new Transportador entity.
     *
     * @Route("/", name="transportador_create")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR, ROLE_ADMIN")
     * @Template("FactelBundle:Transportador:new.html.twig")
     */
    public function createAction(Request $request) {
        $entity = new Transportador();
        $form = $this->createCreateForm($entity);
        $form->handleRequest($request);
        $em = $this->getDoctrine()->getManager();
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();

            $emisor = $em->getRepository('FactelBundle:Emisor')->find($emisorId);
            $entity->setEmisor($emisor);
        }
        
        if ($form->isValid()) {
            $em->persist($entity);
            $em->flush();

            return $this->redirect($this->generateUrl('transportador'));
        }

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * Creates a form to create a Transportador entity.
     *
     * @param Transportador $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createCreateForm(Transportador $entity) {
        $form = $this->createForm(new TransportadorType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('transportador_create'),
            'method' => 'POST',
        ));

        return $form;
    }

    /**
     * Displays a form to create a new Transportador entity.
     *
     * @Route("/nuevo", name="transportador_new")
     * @Secure(roles="ROLE_EMISOR, ROLE_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function newAction() {
        $entity = new Transportador();
        $form = $this->createCreateForm($entity);

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * @Route("/cargar", name="transportador_load")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function cargarClienteAction() {
        $form = $this->createClienteForm();

        return array(
            'form' => $form->createView(),
        );
    }

    /**
     *
     * @Route("/cargar", name="cliente_create_masiva")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     */
    public function createClienteAction(Request $request) {
        $form = $this->createClienteForm();
        $form->handleRequest($request);
        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
            $emisor = $em->getRepository('FactelBundle:Emisor')->find($emisorId);

            $newFile = $form['Clientes']->getData();
            $newFile->move($this->getUploadRootDir(), $newFile->getClientOriginalName());
            $data = new Spreadsheet_Excel_Reader();
            $data->Spreadsheet_Excel_Reader();
            $data->setOutputEncoding('CP1251');
            $clienteCreado =0;
            $clienteActualizado =0;

            $data->read($this->getUploadRootDir() . '/' . $newFile->getClientOriginalName());
            for ($i = 2; $i <= $data->sheets[0]['numRows']; $i++) {
                if (isset($data->sheets[0]['cells'][$i][1]) && isset($data->sheets[0]['cells'][$i][2]) && isset($data->sheets[0]['cells'][$i][3])) {
                    $identificacion = $data->sheets[0]['cells'][$i][3];
                    $cliente = $em->getRepository('FactelBundle:Transportador')->findOneBy(array("identificacion" => $identificacion, "emisor" => $emisorId));
                    
                    if (!$cliente) {
                        $cliente = new \FactelBundle\Entity\Transportador();
                        $cliente->setEmisor($emisor);
                        $clienteCreado++;
                    }else{
                       $clienteActualizado++; 
                    }
                    $cliente->setNombre($data->sheets[0]['cells'][$i][1]);
                    $cliente->setTipoIdentificacion($data->sheets[0]['cells'][$i][2]);
                    $cliente->setIdentificacion($data->sheets[0]['cells'][$i][3]);
                    if (isset($data->sheets[0]['cells'][$i][4])) {
                        $cliente->setDireccion($data->sheets[0]['cells'][$i][4]);
                    }
                    if (isset($data->sheets[0]['cells'][$i][5])) {
                        $cliente->setCelular($data->sheets[0]['cells'][$i][5]);
                    }
                    if (isset($data->sheets[0]['cells'][$i][6])) {
                        $cliente->setCorreoElectronico($data->sheets[0]['cells'][$i][6]);
                    }
                    if (isset($data->sheets[0]['cells'][$i][7])) {
                        $cliente->setReferencia($data->sheets[0]['cells'][$i][7]);
                    }
                    $em->persist($cliente);
                }
            }

            $em->flush();
        }
         $this->get('session')->getFlashBag()->add(
                    'notice', "Transportadores Creados: " . $clienteCreado . ". Transportadores Actualizados: " . $clienteActualizado
            );
 
        return $this->redirect($this->generateUrl('transportador'));
    }

    /**
     * Finds and displays a Transportador entity.
     *
     * @Route("/{id}", name="transportador_show")
     * @Secure(roles="ROLE_EMISOR, ROLE_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Transportador')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Cliente entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede ver los clientes de su empresa"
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
     * Displays a form to edit an existing Transportador entity.
     *
     * @Route("/{id}/editar", name="transportador_edit")
     * @Secure(roles="ROLE_EMISOR, ROLE_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Transportador')->find($id);


        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Transportador entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede editar los clientes de su empresa"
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
     * Creates a form to edit a Transportador entity.
     *
     * @param Transportador $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createEditForm(Transportador $entity) {
        $form = $this->createForm(new TransportadorType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('transportador_update', array('id' => $entity->getId())),
            'method' => 'PUT',
        ));

        return $form;
    }

    /**
     * Edits an existing Transportador entity.
     *
     * @Route("/{id}", name="transportador_update")
     * @Method("PUT")
     * @Secure(roles="ROLE_EMISOR, ROLE_ADMIN")
     * @Template("FactelBundle:Transportador:edit.html.twig")
     */
    public function updateAction(Request $request, $id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Transportador')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Transportador entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede actualizar los Transportador de su empresa"
                );
                return $this->redirect($this->generateUrl('home', array()));
            }
        }
        $deleteForm = $this->createDeleteForm($id);
        $editForm = $this->createEditForm($entity);
        $editForm->handleRequest($request);

        if ($editForm->isValid()) {
            $em->flush();

            return $this->redirect($this->generateUrl('transportador_show', array('id' => $id)));
        }

        return array(
            'entity' => $entity,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
     * Deletes a Transportador entity.
     *
     * @Route("/{id}", name="transportador_delete")
     * @Secure(roles="ROLE_EMISOR, ROLE_ADMIN")
     * @Method("DELETE")
     */
    public function deleteAction(Request $request, $id) {
        $form = $this->createDeleteForm($id);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $entity = $em->getRepository('FactelBundle:Transportador')->find($id);

            if (!$entity) {
                throw $this->createNotFoundException('Unable to find Transportador entity.');
            }
            if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
                $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
                if ($emisorId != $entity->getEmisor()->getId()) {
                    $this->get('session')->getFlashBag()->add(
                            'notice', "Solo puede borrar los Transportador de su empresa"
                    );
                    return $this->redirect($this->generateUrl('home', array()));
                }
            }
            $en = $entity->getId();
            
            $entity2 = $em->getRepository('FactelBundle:Transportador')->transportyguia($en);
            //dump($entity2);die;
            if ($entity2) {
                $this->get('session')->getFlashBag()->add('error', "Error al eliminar un Transportador, se asocia con una o varias guias");
                return $this->redirect($this->generateUrl('transportador'));
            }

            $em->remove($entity);
            $em->flush();
        }

        return $this->redirect($this->generateUrl('transportador'));
    }

    /**
     * Creates a form to delete a Transportador entity by id.
     *
     * @param mixed $id The entity id
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm($id) {
        return $this->createFormBuilder(null, array('attr' => array('id' => 'delete')))
                        ->setAction($this->generateUrl('transportador_delete', array('id' => $id)))
                        ->setMethod('DELETE')
                        ->getForm()
        ;
    }

    public function getUploadRootDir() {
        // the absolute directory path where uploaded
        // documents should be saved
        return __DIR__ . '/../../../web/upload';
    }

    public function createClienteForm() {

        $builder = $this->createFormBuilder();
        $builder->setAction($this->generateUrl('cliente_create_masiva'));
        $builder->setMethod('POST');

        $builder->add('Clientes', 'file');

        $builder->add('import', 'submit', array(
            'label' => 'Cargar',
            'attr' => array('class' => 'import'),
        ));
        return $builder->getForm();
    }

}
