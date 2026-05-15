<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\JornadaLaboral;
use FactelBundle\Form\JornadaLaboralType;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;

require_once 'reader.php';

/**
 * JornadaLaboral controller.
 *
 * @Route("/jornadalaboral")
 */
class JornadaLaboralController extends Controller {

    /**
     * Lists all JornadaLaboral entities.
     *
     * @Route("/", name="jornadalaboral")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {
       return array();
    }
    

    /**
     * Lists all jornadalaboral entities.
     *
     * @Route("/jornadalaboral", name="all_jornadalaboral")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     */
    public function jornadalaboralAction() {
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
        $count = $em->getRepository('FactelBundle:JornadaLaboral')->cantidadjornadas($emisorId);
        $entities = $em->getRepository('FactelBundle:JornadaLaboral')->findJornadaLaboral($sSearch, $iDisplayStart, $iDisplayLength, $emisorId);
        
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($entities);
        }
        $bancoArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $bancoArray[$i] = [$entity->getId(), $entity->getNombre(), $entity->getHorarioentrada()->format('H:i:s'), $entity->getHorariosalida()->format('H:i:s'),$entity->getDiastrabajados()];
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
     * Creates a new JornadaLaboral entity.
     *
     * @Route("/", name="jornadalaboral_create")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template("FactelBundle:JornadaLaboral:new.html.twig")
     */
    public function createAction(Request $request) {
        $entity = new JornadaLaboral();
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

            return $this->redirect($this->generateUrl('jornadalaboral'));
        }

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * Creates a form to create a JornadaLaboral entity.
     *
     * @param JornadaLaboral $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createCreateForm(JornadaLaboral $entity) {
        
        $form = $this->createForm(new JornadaLaboralType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('jornadalaboral_create'),
            'method' => 'POST',
        ));

        return $form;
    }

    /**
     * Displays a form to create a new JornadaLaboral entity.
     *
     * @Route("/nuevo", name="jornadalaboral_new")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function newAction() {
        
        $entity = new JornadaLaboral();
        $form = $this->createCreateForm($entity);
        
        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * Finds and displays a jornadalaboral entity.
     *
     * @Route("/{id}", name="jornadalaboral_show")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:JornadaLaboral')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find JornadaLaboral entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede ver las JornadaLaboral de su empresa"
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
     * Displays a form to edit an existing JornadaLaboral entity.
     *
     * @Route("/{id}/editar", name="jornadalaboral_edit")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:JornadaLaboral')->find($id);


        if (!$entity) {
            throw $this->createNotFoundException('Unable to find JornadaLaboral entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede editar los JornadaLaboral de su empresa"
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
     * Creates a form to edit a JornadaLaboral entity.
     *
     * @param JornadaLaboral $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createEditForm(JornadaLaboral $entity) {
        $form = $this->createForm(new JornadaLaboralType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('jornadalaboral_update', array('id' => $entity->getId())),
            'method' => 'PUT',
        ));

        return $form;
    }

    /**
     * Edits an existing JornadaLaboral entity.
     *
     * @Route("/{id}", name="jornadalaboral_update")
     * @Method("PUT")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template("FactelBundle:JornadaLaboral:edit.html.twig")
     */
    public function updateAction(Request $request, $id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:JornadaLaboral')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find JornadaLaboral entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede actualizar los JornadaLaboral de su empresa"
                );
                return $this->redirect($this->generateUrl('home', array()));
            }
        }
        $deleteForm = $this->createDeleteForm($id);
        $editForm = $this->createEditForm($entity);
        $editForm->handleRequest($request);

        if ($editForm->isValid()) {
            $em->flush();

            return $this->redirect($this->generateUrl('jornadalaboral_show', array('id' => $id)));
        }

        return array(
            'entity' => $entity,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
     * Deletes a JornadaLaboral entity.
     *
     * @Route("/{id}", name="jornadalaboral_delete")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("DELETE")
     */
    public function deleteAction(Request $request, $id) {
        $form = $this->createDeleteForm($id);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $entity = $em->getRepository('FactelBundle:JornadaLaboral')->find($id);
            dump($entity);die;
            if (!$entity) {
                throw $this->createNotFoundException('Unable to find JornadaLaboral entity.');
            }
            if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
                $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
                if ($emisorId != $entity->getEmisor()->getId()) {
                    $this->get('session')->getFlashBag()->add(
                            'notice', "Solo puede borrar los JornadaLaboral de su empresa"
                    );
                    return $this->redirect($this->generateUrl('home', array()));
                }
            }
            $em->remove($entity);
            $em->flush();
        }

        return $this->redirect($this->generateUrl('jornadalaboral'));
    }

    /**
     * Displays a form to eliminar an existing JornadaLaboral entity.
     *
     * @Route("/{id}/eliminar", name="jornadalaboral_eliminar")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function eliminarAction($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:JornadaLaboral')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find JornadaLaboral entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede editar los JornadaLaboral de su empresa"
                );
                return $this->redirect($this->generateUrl('home', array()));
            }
        }
        $em->remove($entity);
        $em->flush();

        return $this->redirect($this->generateUrl('jornadalaboral'));
    }

    /**
     * Creates a form to delete a JornadaLaboral entity by id.
     *
     * @param mixed $id The entity id
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm($id) {
        return $this->createFormBuilder(null, array('attr' => array('id' => 'delete')))
                        ->setAction($this->generateUrl('jornadalaboral_delete', array('id' => $id)))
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
