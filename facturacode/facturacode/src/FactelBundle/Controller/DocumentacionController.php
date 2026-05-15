<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\Documentacion;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;


/**
 * Documentacion controller.
 *
 * @Route("/documentacion")
 */
class DocumentacionController extends Controller {

    /**
     * Lists all Documentacion entities.
     *
     * @Route("/", name="documentacion")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {
       return array();
    }
    
    /**
     * Lists all Cliente entities.
     *
     * @Route("/documentaciones", name="all_documentacion")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     */
    public function documentacionesAction() {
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

        $count = $em->getRepository('FactelBundle:Documentacion')->cantidadDocumentaciones($emisorId);
        $entities = $em->getRepository('FactelBundle:Documentacion')->findDocumentaciones($sSearch, $iDisplayStart, $iDisplayLength, $emisorId);
        
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($entities);
        }
        $documentacionArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $documentacionArray[$i] = [$entity->getId(), $entity->getNombre(), $entity->getPrincipal(), $entity->getPersonales(),$entity->getContratacion(),
            $entity->getLaborales(), $entity->getAcademicos(),$entity->getParientes(), $entity->getObligatorio()];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $documentacionArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * Creates a new Documentacion entity.
     *
     * @Route("/", name="documentacion_create")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template("FactelBundle:Documentacion:new.html.twig")
     */
    public function createAction(Request $request) {
        $nombre = $request->request->get("nombre");
        $principal = $request->request->get("principal");
        $personales = $request->request->get("personales");
        $contratacion = $request->request->get("contratacion");
        $laborales = $request->request->get("laborales");
        $academico = $request->request->get("academico");
        $parientes = $request->request->get("parientes");
        $obligatorio = $request->request->get("obligatorio");
        
        $em = $this->getDoctrine()->getManager();
        $entity = new Documentacion();
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $emisor = $em->getRepository('FactelBundle:Emisor')->find($emisorId);
        $entity->setEmisor($emisor);
        $entity->setNombre($nombre);
        if($principal == 'on'){
            $entity->setPrincipal(1);
        }else{
            $entity->setPrincipal(0);
        }
        if($personales == 'on'){
            $entity->setPersonales(1);
        }else{
            $entity->setPersonales(0);
        }
        if($contratacion == 'on'){
            $entity->setContratacion(1);
        }else{
            $entity->setContratacion(0);
        }
        if($laborales == 'on'){
            $entity->setLaborales(1);
        }else{
            $entity->setLaborales(0);
        }
        if($academico == 'on'){
            $entity->setAcademicos(1);
        }else{
            $entity->setAcademicos(0);
        }
        if($parientes == 'on'){
            $entity->setParientes(1);
        }else{
            $entity->setParientes(0);
        }
        if($obligatorio == 'on'){
            $entity->setObligatorio(1);
        }else{
            $entity->setObligatorio(0);
        }
        $em->persist($entity);
        $em->flush();
        
        return $this->redirect($this->generateUrl('documentacion'));
    }


    /**
     * Displays a form to create a new Documentacion entity.
     *
     * @Route("/nuevo", name="documentacion_new")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function newAction() {
        return array(
        );
    }

    /**
     * Finds and displays a Documentacion entity.
     *
     * @Route("/{id}", name="documentacion_show")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Documentacion')->findOneById($id);
        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Documentacion entity.');
        }

        return array(
            'entity' => $entity,
        );
    }

    /**
     * Displays a form to edit an existing Documentacion entity.
     *
     * @Route("/{id}/editar", name="documentacion_edit")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Documentacion')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Documentacion entity.');
        }
        return array(
            'entity' => $entity,
        );
    }

    /**
     * Edits an existing Documentacion entity.
     *
     * @Route("/documentacion_editar", name="documentacion_editar")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     */
    public function documentacion_editar(Request $request) {
        $id = $request->request->get("iddocumentacion");
        $nombre = $request->request->get("nombre");
        $principal = $request->request->get("principal");
        $personales = $request->request->get("personales");
        $contratacion = $request->request->get("contratacion");
        $laborales = $request->request->get("laborales");
        $academico = $request->request->get("academico");
        $parientes = $request->request->get("parientes");
        $obligatorio = $request->request->get("obligatorio");

        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Documentacion')->find($id);
        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Documentacion entity.');
        }
        $entity->setNombre($nombre);
        if($principal == 'on'){
            $entity->setPrincipal(1);
        }else{
            $entity->setPrincipal(0);
        }
        if($personales == 'on'){
            $entity->setPersonales(1);
        }else{
            $entity->setPersonales(0);
        }
        if($contratacion == 'on'){
            $entity->setContratacion(1);
        }else{
            $entity->setContratacion(0);
        }
        if($laborales == 'on'){
            $entity->setLaborales(1);
        }else{
            $entity->setLaborales(0);
        }
        if($academico == 'on'){
            $entity->setAcademicos(1);
        }else{
            $entity->setAcademicos(0);
        }
        if($parientes == 'on'){
            $entity->setParientes(1);
        }else{
            $entity->setParientes(0);
        }
        if($obligatorio == 'on'){
            $entity->setObligatorio(1);
        }else{
            $entity->setObligatorio(0);
        }
        $em->persist($entity);
        $em->flush();
        
        return $this->redirect($this->generateUrl('documentacion'));
    }

    /**
     * Creates a new Documentacion entity.
     *
     * @Route("/eliminar/{id}", name="documentacion_eliminar")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function eliminarAccion($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Documentacion')->find($id);
        if (!$entity) {
            throw $this->createNotFoundException('No existe la Documentacion con ID = ' + $id);
        }
        $em->remove($entity);
        $em->flush();
        return $this->redirect($this->generateUrl('documentacion'));
    }
}
