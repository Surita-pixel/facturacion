<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\Sbu;
use FactelBundle\Form\SbuType;
use JMS\SecurityExtraBundle\Annotation\Secure;

/**
 * sbu controller.
 *
 * @Route("/sbu")
 */
class SbuController extends Controller
{

    /**
     * Lists all Sbu entities.
     *
     * @Route("/", name="sbu")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function indexAction()
    {
        $em = $this->getDoctrine()->getManager();
        $deleteForms = array();
        $entities = $em->getRepository('FactelBundle:Sbu')->findAll();
        
        foreach ($entities as $entity) {
            $deleteForms[$entity->getId()] = $this->createDeleteForm($entity->getId())->createView();
        }
        return array(
            'entities' => $entities,
            'deleteForms' => $deleteForms,
        );
    }

    /**
     * Creates a new Sbu entity.
     *
     * @Route("/", name="sbu_create")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("POST")
     * @Template("FactelBundle:Sbu:new.html.twig")
     */
    public function createAction(Request $request)
    {
        $entity = new Sbu();
        $form = $this->createCreateForm($entity);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $em->persist($entity);
            
            
            
            $em->flush();

            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            $emisor = $em->getRepository('FactelBundle:Emisor')->findById($emisorId);
            $em->persist($emisor[0]);
            $emisor[0]->setSbu($entity);
            
            $em->flush();

            return $this->redirect($this->generateUrl('sbu'));
        }

        return array(
            'entity' => $entity,
            'form'   => $form->createView(),
        );
    }

    /**
     * Creates a form to Sbu a Sbu entity.
     *
     * @param Sbu $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createCreateForm(Sbu $entity)
    {
        $form = $this->createForm(new SbuType(), $entity, array(
            'action' => $this->generateUrl('sbu_create'),
            'method' => 'POST',
        ));

        return $form;
    }

    /**
     * Displays a form to create a new Sbu entity.
     *
     * @Route("/new", name="sbu_new")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function newAction()
    {
        $entity = new Sbu();
        $form   = $this->createCreateForm($entity);

        return array(
            'entity' => $entity,
            'form'   => $form->createView(),
        );
    }

    /**
     * Displays a form to edit an existing sbu entity.
     *
     * @Route("/{id}/edit", name="sbu_edit")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function editAction($id)
    {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Sbu')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Sbu entity.');
        }

        $editForm = $this->createEditForm($entity);
        $deleteForm = $this->createDeleteForm($id);

        return array(
            'entity'      => $entity,
            'edit_form'   => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
    * Creates a form to edit a Sbu entity.
    *
    * @param Sbu $entity The entity
    *
    * @return \Symfony\Component\Form\Form The form
    */
    private function createEditForm(Sbu $entity)
    {
        $form = $this->createForm(new SbuType(), $entity, array(
            'action' => $this->generateUrl('sbu_update', array('id' => $entity->getId())),
            'method' => 'PUT',
        ));
        return $form;
    }
    /**
     * Edits an existing Sbu entity.
     *
     * @Route("/{id}", name="sbu_update")
     * @Method("PUT")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template("FactelBundle:Sbu:edit.html.twig")
     */
    public function updateAction(Request $request, $id)
    {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Sbu')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Sbu entity.');
        }

        $deleteForm = $this->createDeleteForm($id);
        $editForm = $this->createEditForm($entity);
        $editForm->handleRequest($request);

        if ($editForm->isValid()) {
            $em->flush();

            return $this->redirect($this->generateUrl('sbu'));
        }

        return array(
            'entity'      => $entity,
            'edit_form'   => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }
    /**
     * Deletes a Sbu entity.
     *
     * @Route("/{id}", name="sbu_delete")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("DELETE")
     */
    public function deleteAction(Request $request, $id)
    {
        $form = $this->createDeleteForm($id);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $entity = $em->getRepository('FactelBundle:Sbu')->find($id);

            if (!$entity) {
                throw $this->createNotFoundException('Unable to find Sbu entity.');
            }

            $em->remove($entity);
            $em->flush();
        }

        return $this->redirect($this->generateUrl('sbu'));
    }

    /**
     * Creates a form to delete a Sbu entity by id.
     *
     * @param mixed $id The entity id
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm($id)
    {
        return $this->createFormBuilder()
            ->setAction($this->generateUrl('sbu_delete', array('id' => $id)))
            ->setMethod('DELETE')
            ->getForm()
        ;
    }

    /**
     * Displays a form to eliminar an existing Sbu entity.
     *
     * @Route("/{id}/eliminar", name="sbu_eliminar")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function eliminarAction($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Sbu')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Sbu entity.');
        }
        $em->remove($entity);
        $em->flush();

        return $this->redirect($this->generateUrl('sbu'));
    }
}
