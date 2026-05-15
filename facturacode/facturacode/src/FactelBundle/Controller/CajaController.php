<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\Cajas;

use FactelBundle\Form\CajasType;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;

require_once 'reader.php';

/**
 * Caja controller.
 *
 * @Route("/cajas")
 */
class CajaController extends Controller {

    /**
     * Lists all Caja entities.
     *
     * @Route("/", name="caja")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {
       return array();
    }
    

    /**
     * Lists all Cajas entities.
     *
     * @Route("/cajas", name="all_cajas")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function cajasAction() {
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
        $count = $em->getRepository('FactelBundle:Cajas')->cantidadCajas($emisorId);
        
        $entities = $em->getRepository('FactelBundle:Cajas')->findCajas($sSearch, $iDisplayStart, $iDisplayLength, $emisorId);
        
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($entities);
        }
        $clienteArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $clienteArray[$i] = [$entity->getId(), $entity->getNumero(), $entity->getNombre(), $entity->getUsuario()->getNombre()];
            $i++;
        }

        $userId = $this->get("security.context")->gettoken()->getuser()->getId();
        $usuario = $em->getRepository('FactelBundle:User')->find($userId);
        //$permisoEliminarCaja = $usuario->getEliminarCajas();

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $clienteArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * Creates a new Cajas entity.
     *
     * @Route("/", name="caja_create")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:Caja:new.html.twig")
     */
    public function createAction(Request $request) {
        
        $entity = new Cajas();
        $em = $this->getDoctrine()->getManager();
        $lastEntity = $em->getRepository('FactelBundle:Cajas')->findOneBy([], ['id' => 'DESC']);
        if ($lastEntity) {
            $lastId = $lastEntity->getId();
        } else {
            $lastId = 1; // O asignar un valor predeterminado si no hay registros
        }
        $form = $this->createCreateForm($entity,$lastId);
        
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

            return $this->redirect($this->generateUrl('caja'));
        }

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * Creates a form to create a Cajas entity.
     *
     * @param Cajas $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createCreateForm(Cajas $entity, $id) {
        $form = $this->createForm(new CajasType($this->get("security.context"), $id), $entity, array(
            'action' => $this->generateUrl('caja_create'),
            'method' => 'POST',
        ));

        return $form;
    }

    /**
     * Displays a form to create a new Cajas entity.
     *
     * @Route("/nuevo", name="caja_new")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function newAction() {
        $em = $this->getDoctrine()->getManager();
        $lastEntity = $em->getRepository('FactelBundle:Cajas')->findOneBy([], ['id' => 'DESC']);
        if ($lastEntity) {
            $lastId = $lastEntity->getId() + 1;
        } else {
            $lastId = 1; // O asignar un valor predeterminado si no hay registros
        }
        $entity = new Cajas();
        $form = $this->createCreateForm($entity,$lastId);

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    
    /**
     * Finds and displays a Cajas entity.
     *
     * @Route("/{id}", name="caja_show")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Cajas')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Cajas entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede ver las Cajas de su empresa"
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
        /*foreach ($cliente[0]->getFacturas() as $facturas) {
            if($facturas){
                $this->get('session')->getFlashBag()->add(
                    'alert', "El cliente Cuenta con facturas asignadas, Si desea eliminar el cliente, asegurese de eliminar las facturas asociadas a este cliente"
                );
                return $this->redirect($this->generateUrl('cliente', array()));
            }
        }
        foreach ($cliente[0]->getProformas() as $proformas) {
            if($proformas){
                $this->get('session')->getFlashBag()->add(
                    'alert', "El cliente Cuenta con proformas asignadas, Si desea eliminar el cliente, asegurese de eliminar las proformas asociadas a este cliente"
                );
                return $this->redirect($this->generateUrl('cliente', array()));
            }
        }
        foreach ($cliente[0]->getLiquidacionescompra() as $liquidacionescompra) {
            if($liquidacionescompra){
                $this->get('session')->getFlashBag()->add(
                    'alert', "El cliente Cuenta con liquidaciones de compra asignadas, Si desea eliminar el cliente, asegurese de eliminar las liquidacionescompra asociadas a este cliente"
                );
                return $this->redirect($this->generateUrl('cliente', array()));
            }
        }
        foreach ($cliente[0]->getNotasCredito() as $notasCredito) {
            if($notasCredito){
                $this->get('session')->getFlashBag()->add(
                    'alert', "El cliente Cuenta con Notas de Credito asignadas, Si desea eliminar el cliente, asegurese de eliminar las Notas de Credito asociadas a este cliente"
                );
                return $this->redirect($this->generateUrl('cliente', array()));
            }
        }
        foreach ($cliente[0]->getNotasDebito() as $notasDebito) {
            if($notasDebito){
                $this->get('session')->getFlashBag()->add(
                    'alert', "El cliente Cuenta con Notas de Debito asignadas, Si desea eliminar el cliente, asegurese de eliminar las Notas de Debito asociadas a este cliente"
                );
                return $this->redirect($this->generateUrl('cliente', array()));
            }
        }
        foreach ($cliente[0]->getRetencion() as $retencion) {
            if($retencion){
                $this->get('session')->getFlashBag()->add(
                    'alert', "El cliente Cuenta con Retencion asignadas, Si desea eliminar el cliente, asegurese de eliminar las Retencion asociadas a este cliente"
                );
                return $this->redirect($this->generateUrl('cliente', array()));
            }
        }
        foreach ($cliente[0]->getGuias() as $guias) {
            if($guias){
                $this->get('session')->getFlashBag()->add(
                    'alert', "El cliente Cuenta con Guias asignadas, Si desea eliminar el cliente, asegurese de eliminar las guias asociadas a este cliente"
                );
                return $this->redirect($this->generateUrl('cliente', array()));
            }
        }*/
        $em->remove($caja[0]);
        $em->flush();

        $this->get('session')->getFlashBag()->add(
            'success', "La Caja se ah Eliminado Correctamente"
        );
        return $this->redirect($this->generateUrl('caja', array()));
    }
}
