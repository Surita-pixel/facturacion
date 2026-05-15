<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\SueldoMSectorial;
use FactelBundle\Form\SueldoMSectorialType;
use JMS\SecurityExtraBundle\Annotation\Secure;

/**
 * SueldoMSectorial controller.
 *
 * @Route("/sueldoMSectorial")
 */
class SueldoMSectorialController extends Controller
{

    /**
     * Lists all SueldoMSectorial entities.
     *
     * @Route("/", name="sueldoMSectorial")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function indexAction()
    {
        $em = $this->getDoctrine()->getManager();
        $deleteForms = array();
        $entities = $em->getRepository('FactelBundle:SueldoMSectorial')->findAll();
        
        foreach ($entities as $entity) {
            $deleteForms[$entity->getId()] = $this->createDeleteForm($entity->getId())->createView();
        }
        return array(
            'entities' => $entities,
            'deleteForms' => $deleteForms,
        );
    }

    /**
     * Creates a new SueldoMSectorial entity.
     *
     * @Route("/", name="sueldoMSectorial_create")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("POST")
     * @Template("FactelBundle:SueldoMSectorial:new.html.twig")
     */
    public function createAction(Request $request)
    {
        $entity = new SueldoMSectorial();
        $form = $this->createCreateForm($entity);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $em->persist($entity);

            
            $em->flush();

            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            $emisor = $em->getRepository('FactelBundle:Emisor')->findById($emisorId);
            $em->persist($emisor[0]);
            $emisor[0]->setSueldoMSectorial($entity);
            $em->flush();

            return $this->redirect($this->generateUrl('sueldoMSectorial'));
        }

        return array(
            'entity' => $entity,
            'form'   => $form->createView(),
        );
    }

    /**
     * Creates a form to SueldoMSectorial a SueldoMSectorial entity.
     *
     * @param SueldoMSectorial $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createCreateForm(SueldoMSectorial $entity)
    {
        $form = $this->createForm(new SueldoMSectorialType(), $entity, array(
            'action' => $this->generateUrl('sueldoMSectorial_create'),
            'method' => 'POST',
        ));

        return $form;
    }

    /**
     * Displays a form to create a new SueldoMSectorial entity.
     *
     * @Route("/new", name="sueldoMSectorial_new")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function newAction()
    {
        $entity = new SueldoMSectorial();
        $form   = $this->createCreateForm($entity);

        return array(
            'entity' => $entity,
            'form'   => $form->createView(),
        );
    }

    /**
     * Displays a form to edit an existing sueldoMSectorial entity.
     *
     * @Route("/{id}/edit", name="sueldoMSectorial_edit")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function editAction($id)
    {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:SueldoMSectorial')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find SueldoMSectorial entity.');
        }

        $editForm = $this->createEditForm($entity);
        $deleteForm = $this->createDeleteForm($id);

        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $emisor = $em->getRepository('FactelBundle:Emisor')->findById($emisorId);
        $em->persist($emisor[0]);
        $emisor[0]->setSbu($entity);
        
        $em->flush();

        return array(
            'entity'      => $entity,
            'edit_form'   => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
    * Creates a form to edit a SueldoMSectorial entity.
    *
    * @param SueldoMSectorial $entity The entity
    *
    * @return \Symfony\Component\Form\Form The form
    */
    private function createEditForm(SueldoMSectorial $entity)
    {
        $form = $this->createForm(new SueldoMSectorialType(), $entity, array(
            'action' => $this->generateUrl('sueldoMSectorial_update', array('id' => $entity->getId())),
            'method' => 'PUT',
        ));
        return $form;
    }
    /**
     * Edits an existing SueldoMSectorial entity.
     *
     * @Route("/{id}", name="sueldoMSectorial_update")
     * @Method("PUT")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template("FactelBundle:SueldoMSectorial:edit.html.twig")
     */
    public function updateAction(Request $request, $id)
    {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:SueldoMSectorial')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find SueldoMSectorial entity.');
        }

        $deleteForm = $this->createDeleteForm($id);
        $editForm = $this->createEditForm($entity);
        $editForm->handleRequest($request);

        if ($editForm->isValid()) {
            $em->flush();

            return $this->redirect($this->generateUrl('sueldoMSectorial'));
        }

        return array(
            'entity'      => $entity,
            'edit_form'   => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }
    /**
     * Deletes a SueldoMSectorial entity.
     *
     * @Route("/{id}", name="sueldoMSectorial_delete")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("DELETE")
     */
    public function deleteAction(Request $request, $id)
    {
        $form = $this->createDeleteForm($id);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $entity = $em->getRepository('FactelBundle:SueldoMSectorial')->find($id);

            if (!$entity) {
                throw $this->createNotFoundException('Unable to find SueldoMSectorial entity.');
            }

            $em->remove($entity);
            $em->flush();
        }

        return $this->redirect($this->generateUrl('sueldoMSectorial'));
    }

    /**
     * Creates a form to delete a SueldoMSectorial entity by id.
     *
     * @param mixed $id The entity id
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm($id)
    {
        return $this->createFormBuilder()
            ->setAction($this->generateUrl('sueldoMSectorial_delete', array('id' => $id)))
            ->setMethod('DELETE')
            ->getForm()
        ;
    }

    /**
     * Displays a form to eliminar an existing SueldoMSectorial entity.
     *
     * @Route("/{id}/eliminar", name="sueldoMSectorial_eliminar")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function eliminarAction($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:SueldoMSectorial')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find SueldoMSectorial entity.');
        }
        $em->remove($entity);
        $em->flush();

        return $this->redirect($this->generateUrl('sueldoMSectorial'));
    }
}
