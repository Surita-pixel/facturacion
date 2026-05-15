<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\MovimientoCaja;
use FactelBundle\Form\MovimientoCajaType;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

require_once 'reader.php';

/**
 * MovimientoCaja controller.
 *
 * @Route("/movimientocaja")
 */
class MovimientoCajaController extends Controller {

    /**
     * Lists all MovimientoCaja entities.
     *
     * @Route("/", name="movimientocaja")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {
       return array();
    }
    

    /**
     * Lists all MovimientoCaja entities.
     *
     * @Route("/movimientocajas", name="all_movimientocajas")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function movimientocajasAction(Request $request) {
        /*if (isset($_GET['sEcho'])) {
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
        }*/
        $sEcho = $request->query->getInt('draw', 1);
        $iDisplayStart = $request->query->getInt('start', 0);
        $iDisplayLength = $request->query->getInt('length', 10);
        $sSearch = $request->query->get('search')['value'] ?? '';

        $em = $this->getDoctrine()->getManager();
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();

        // Obtener el conteo total de registros
        $totalRecords = count($em->getRepository('FactelBundle:MovimientoCaja')->findMovimientocajacount($emisorId)); // Método que cuenta el total de registros sin filtros
        //$count = $em->getRepository('FactelBundle:MovimientoCaja')->cantidadMovimientoCaja($emisorId);

        //$entities = $em->getRepository('FactelBundle:MovimientoCaja')->findMovimientoCaja($sSearch, $iDisplayStart, $iDisplayLength, $emisorId);
        $entities = $em->getRepository('FactelBundle:MovimientoCaja')->findMovimientoCajafechas($sSearch, $iDisplayStart, $iDisplayLength,$emisorId);
        /*$totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($entities);
        }*/
        //$clienteArray = array();
        $i = 0;
        $a = 1;
        $movimientoArray = [];
        foreach ($entities as $entity) {
            $movimientoArray[] = [$a,$entity->getId(), $entity->getDescripcion(), $entity->getTipomovimiento(), $entity->getMontomovimiento(),
            $entity->getFechamovimiento()->format('d-m-Y H:i:s'),
            $entity->getFormapago(),$entity->getCajas()->getNombrearqueo(),
            'quemado132132654879',
            $entity->getCajas()->getUsuario()->getNombre()];
            /*$clienteArray[$i] = [$a,$entity->getId(), $entity->getDescripcion(), $entity->getTipomovimiento(), $entity->getMontomovimiento(),
            $entity->getFechamovimiento()->format('d-m-Y H:i:s'),$entity->getFormapago()->getDescripcion(),$entity->getCajas()->getNombrearqueo(),
            'quemado132132654879',
            $entity->getCajas()->getUsuario()->getNombre()];*/
            $i++;
            $a++;
        }
        // Contar los registros filtrados
        $totalDisplayRecords = count($movimientoArray);

        /*$arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $clienteArray
        );*/
        $arr = [
            "draw" => $sEcho,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalDisplayRecords,
            "data" => $movimientoArray
        ];

        /*$post_data = json_encode($arr);
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));*/
        return new JsonResponse($arr);
    }

    /**
     * Creates a new MovimientoCaja entity.
     *
     * @Route("/", name="movimientocaja_create")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:MovimientoCaja:new.html.twig")
     */
    public function createAction(Request $request) {
        $entity = new MovimientoCaja();
        $form = $this->createCreateForm($entity);
        $form->handleRequest($request);
        
        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
                $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();

                $emisor = $em->getRepository('FactelBundle:Emisor')->find($emisorId);
                $entity->setEmisor($emisor);
            }
            $horaApertura = $form->get('horaaperturaa')->getData();
            $entity->setFechamovimiento($horaApertura);
            $em->persist($entity);
            $em->flush();

            return $this->redirect($this->generateUrl('movimientocaja'));
        }

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }


    /**
     * Creates a form to create a MovimientoCaja entity.
     *
     * @param MovimientoCaja $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createCreateForm(MovimientoCaja $entity) {
        $form = $this->createForm(new MovimientoCajaType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('movimientocaja_create'),
            'method' => 'POST',
        ));

        return $form;
    }

    /**
     * Displays a form to create a new MovimientoCajas entity.
     *
     * @Route("/nuevo", name="movimientocaja_new")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function newAction() {
        $entity = new MovimientoCaja();
        $form = $this->createCreateForm($entity);

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    
    /**
     * Finds and displays a ArqueoCaja entity.
     *
     * @Route("/{id}", name="movimientocaja_show")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:MovimientoCaja')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find MovimientoCaja entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede ver los MovimientoCaja de su empresa"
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
     * @Route("/{id}/editar", name="movimientocaja_edit")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:MovimientoCaja')->find($id);


        if (!$entity) {
            throw $this->createNotFoundException('Unable to find MovimientoCaja entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede editar las MovimientoCaja de su empresa"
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
     * Creates a form to edit a MovimientoCaja entity.
     *
     * @param MovimientoCaja $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createEditForm(MovimientoCaja $entity) {
        $form = $this->createForm(new MovimientoCajaType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('movimientocaja_update', array('id' => $entity->getId())),
            'method' => 'PUT',
        ));

        return $form;
    }

    /**
     * Edits an existing MovimientoCaja entity.
     *
     * @Route("/{id}", name="movimientocaja_update")
     * @Method("PUT")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:MovimientoCaja:edit.html.twig")
     */
    public function updateAction(Request $request, $id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:MovimientoCaja')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find MovimientoCaja entity.');
        }
        if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            if ($emisorId != $entity->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo puede actualizar las MovimientoCaja de su empresa"
                );
                return $this->redirect($this->generateUrl('home', array()));
            }
        }
        $deleteForm = $this->createDeleteForm($id);
        $editForm = $this->createEditForm($entity);
        $editForm->handleRequest($request);

        if ($editForm->isValid()) {
            $horaApertura = $editForm->get('horaaperturaa')->getData();
            $entity->setFechamovimiento($horaApertura);

            $em->flush();
            //return $this->redirect($this->generateUrl('movimientocaja_show', array('id' => $id)));
            return $this->redirect($this->generateUrl('movimientocaja'));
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
     * @Route("/{id}", name="movimientocaja_delete")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("DELETE")
     */
    public function deleteAction(Request $request, $id) {
        $form = $this->createDeleteForm($id);
        $form->handleRequest($request);
        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $entity = $em->getRepository('FactelBundle:MovimientoCaja')->find($id);

            if (!$entity) {
                throw $this->createNotFoundException('Unable to find MovimientoCaja entity.');
            }
            if (!$this->get("security.context")->isGranted("ROLE_ADMIN")) {
                $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
                if ($emisorId != $entity->getEmisor()->getId()) {
                    $this->get('session')->getFlashBag()->add(
                            'notice', "Solo puede borrar los MovimientoCaja de su empresa"
                    );
                    return $this->redirect($this->generateUrl('home', array()));
                }
            }
            $em->remove($entity);
            $em->flush();
        }

        return $this->redirect($this->generateUrl('movimientocaja'));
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
                        ->setAction($this->generateUrl('movimientocaja_delete', array('id' => $id)))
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
     * @Route("/eliminar", name="movimientocaja_eliminar")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:MovimientoCaja:new.html.twig")
     */
    public function caja_eliminarAction(Request $request) {
        $id = $request->request->get("idmovimientocaja");
        $em = $this->getDoctrine()->getManager();
        $caja = $em->getRepository('FactelBundle:MovimientoCaja')->findById($id);
        
        $em->remove($caja[0]);
        $em->flush();

        $this->get('session')->getFlashBag()->add(
            'success', "El Movimiento de Caja se ah Eliminado Correctamente"
        );
        return $this->redirect($this->generateUrl('movimientocaja', array()));
    }   
}
