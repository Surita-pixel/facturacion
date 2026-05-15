<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\IndiceRiesgo;
use FactelBundle\Form\IndiceRiesgoType;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;

require_once 'reader.php';

/**
 * IndiceRiesgo controller.
 *
 * @Route("/indiceriesgo")
 */
class IndiceRiesgoController extends Controller {

    /**
     * Lists all indiceriesgo entities.
     *
     * @Route("/", name="indiceriesgo")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {
       return array();
    }
    

    /**
     * Lists all IndiceRiesgo entities.
     *
     * @Route("/indiceriesgos", name="all_indiceriesgo")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     */
    public function indiceriesgosAction() {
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
        $count = $em->getRepository('FactelBundle:IndiceRiesgo')->cantidadindiceriesgo($emisorId);
        $entities = $em->getRepository('FactelBundle:IndiceRiesgo')->findIndiceriesgo($sSearch, $iDisplayStart, $iDisplayLength, $emisorId);
        
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($entities);
        }
        $bancoArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $bancoArray[$i] = [$entity->getId(), $entity->getNombre(), $entity->getDescripcion()];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $bancoArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * Creates a new IndiceRiesgo entity.
     *
     * @Route("/", name="indiceriesgo_create")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template("FactelBundle:IndiceRiesgo:new.html.twig")
     */
    public function createAction(Request $request) {
        $entity = new IndiceRiesgo();
        $form = $this->createCreateForm($entity);
        $form->handleRequest($request);
        $em = $this->getDoctrine()->getManager();
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            $emisor = $em->getRepository('FactelBundle:Emisor')->find($emisorId);
            
            $entity->setEmisor($emisor);
            //$entity->setCodigogrupo($grupoId);
        }
        
        if ($form->isValid()) {
            $em->persist($entity);
            $em->flush();

            return $this->redirect($this->generateUrl('indiceriesgo'));
        }

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * Creates a form to create a indiceriesgo entity.
     *
     * @param IndiceRiesgo $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createCreateForm(IndiceRiesgo $entity) {
        
        $form = $this->createForm(new IndiceRiesgoType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('indiceriesgo_create'),
            'method' => 'POST',
        ));

        return $form;
    }

    /**
     * Displays a form to create a new IndiceRiesgo entity.
     *
     * @Route("/nuevo", name="indiceriesgo_new")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function newAction() {
        
        $entity = new IndiceRiesgo();
        $form = $this->createCreateForm($entity);
        
        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * Finds and displays a indiceriesgo entity.
     *
     * @Route("/{id}", name="indiceriesgo_show")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:IndiceRiesgo')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find IndiceRiesgo entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede ver los IndiceRiesgo de su empresa"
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
     * Displays a form to edit an existing IndiceRiesgo entity.
     *
     * @Route("/{id}/editar", name="indiceriesgo_edit")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:IndiceRiesgo')->find($id);


        if (!$entity) {
            throw $this->createNotFoundException('Unable to find IndiceRiesgo entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede editar los IndiceRiesgo de su empresa"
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
     * Creates a form to edit a IndiceRiesgo entity.
     *
     * @param IndiceRiesgo $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createEditForm(IndiceRiesgo $entity) {
        $form = $this->createForm(new IndiceRiesgoType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('indiceriesgo_update', array('id' => $entity->getId())),
            'method' => 'PUT',
        ));

        return $form;
    }

    /**
     * Edits an existing IndiceRiesgo entity.
     *
     * @Route("/{id}", name="indiceriesgo_update")
     * @Method("PUT")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template("FactelBundle:IndiceRiesgo:edit.html.twig")
     */
    public function updateAction(Request $request, $id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:IndiceRiesgo')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find IndiceRiesgo entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede actualizar los IndiceRiesgo de su empresa"
                );
                return $this->redirect($this->generateUrl('home', array()));
            }
        }
        $deleteForm = $this->createDeleteForm($id);
        $editForm = $this->createEditForm($entity);
        $editForm->handleRequest($request);

        if ($editForm->isValid()) {
            $em->flush();

            return $this->redirect($this->generateUrl('indiceriesgo_show', array('id' => $id)));
        }

        return array(
            'entity' => $entity,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
     * Deletes a IndiceRiesgo entity.
     *
     * @Route("/{id}", name="indiceriesgo_delete")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("DELETE")
     */
    public function deleteAction(Request $request, $id) {
        $form = $this->createDeleteForm($id);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $entity = $em->getRepository('FactelBundle:IndiceRiesgo')->find($id);
            dump($entity);die;
            if (!$entity) {
                throw $this->createNotFoundException('Unable to find IndiceRiesgo entity.');
            }
            if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
                $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
                if ($emisorId != $entity->getEmisor()->getId()) {
                    $this->get('session')->getFlashBag()->add(
                            'notice', "Solo puede borrar los IndiceRiesgo de su empresa"
                    );
                    return $this->redirect($this->generateUrl('home', array()));
                }
            }
            $em->remove($entity);
            $em->flush();
        }

        return $this->redirect($this->generateUrl('indiceriesgo'));
    }

    /**
     * Displays a form to eliminar an existing IndiceRiesgo entity.
     *
     * @Route("/{id}/eliminar", name="indiceriesgo_eliminar")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function eliminarAction($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:IndiceRiesgo')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find IndiceRiesgo entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede editar los IndiceRiesgo de su empresa"
                );
                return $this->redirect($this->generateUrl('home', array()));
            }
        }
        $em->remove($entity);
        $em->flush();

        return $this->redirect($this->generateUrl('indiceriesgo'));
    }

    /**
     * Creates a form to delete a IndiceRiesgo entity by id.
     *
     * @param mixed $id The entity id
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm($id) {
        return $this->createFormBuilder(null, array('attr' => array('id' => 'delete')))
                        ->setAction($this->generateUrl('indiceriesgo_delete', array('id' => $id)))
                        ->setMethod('DELETE')
                        ->getForm()
        ;
    }

    public function getUploadRootDir() {
        // the absolute directory path where uploaded
        // documents should be saved
        return __DIR__ . '/../../../web/upload/';
    }
}
