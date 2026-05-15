<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\Empleado;
use FactelBundle\Entity\DatosPersonales;
use FactelBundle\Entity\DatosContratacion;
use FactelBundle\Entity\DatosLaborales;
use FactelBundle\Entity\DatosAcademicos;
use FactelBundle\Entity\DatosParientes;
use FactelBundle\Entity\Documento;
use FactelBundle\Entity\Emisor;
use FactelBundle\Form\FacturaType;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;
use FactelBundle\Util;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

use Dompdf\Dompdf;
use Dompdf\Options;
use Mpdf\Mpdf;

/**
 * Empleado controller.
 *
 * @Route("/empleado")
 */
class EmpleadoController extends Controller {

    /**
     * Lists all Emisor entities.
     *
     * @Route("/", name="empleado")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {

        return array();
    }

    /**
     * Lists all Empleados entities.
     *
     * @Route("/empleados", name="all_empleados")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function empleadosAction() {

        if (isset($_GET['sEcho'])) {
            $sEcho = $_GET['sEcho'];
        }
        if (isset($_GET['iDisplayStart'])) {
            $iDisplayStart = intval($_GET['iDisplayStart']);
        }
        if (isset($_GET['iDisplayLength'])) {
            $iDisplayLength = intval($_GET['iDisplayLength']);
        }
        $sSearch = "";
        if (isset($_GET['sSearch'])) {
            $sSearch = $_GET['sSearch'];
        }

        $em = $this->getDoctrine()->getManager();
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $count = $em->getRepository('FactelBundle:Empleado')->cantidadEmpleados($emisorId);
        $entities = $em->getRepository('FactelBundle:Empleado')->findEmpleados($sSearch, $iDisplayStart, $iDisplayLength,$emisorId);
        //dump($entities);die;
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($entities);
        }
        $empleadoArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $salario = 0;
            foreach ($entity->getDatosContratacion() as $contratacion) {
                $salario = $contratacion->getSalario();
                $funcionesconfianza = $contratacion->getFuncionesconfianza();
                $acumuladecimos = $contratacion->getAcumuladecimos();
                $tipocontrato = $contratacion->getTipocontrato();
            }
            if($funcionesconfianza){
                $funcionesconfianza = true;
            }else{
                $funcionesconfianza = false;
            }
            $empleadoArray[$i] = [$entity->getId(), $entity->getCodigoEmpleado(), $entity->getTipoDocumento(), $entity->getIdentificacion(),
                                $entity->getPrimerNombre() . ' ' . $entity->getSegundoNombre(), $entity->getPrimerApellido() . ' ' . $entity->getSegundoApellido(),
                                $salario,$funcionesconfianza,$acumuladecimos,$tipocontrato];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $empleadoArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * Lists all Empleados entities.
     *
     * @Route("/empleados_nomina", name="all_empleados_nomina")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function empleadosnominaAction() {

        if (isset($_GET['sEcho'])) {
            $sEcho = $_GET['sEcho'];
        }
        if (isset($_GET['iDisplayStart'])) {
            $iDisplayStart = intval($_GET['iDisplayStart']);
        }
        if (isset($_GET['iDisplayLength'])) {
            $iDisplayLength = intval($_GET['iDisplayLength']);
        }
        $sSearch = "";
        if (isset($_GET['sSearch'])) {
            $sSearch = $_GET['sSearch'];
        }

        $em = $this->getDoctrine()->getManager();
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $count = $em->getRepository('FactelBundle:Empleado')->cantidadEmpleadosnomina($emisorId);
        $entities = $em->getRepository('FactelBundle:Empleado')->findEmpleadosnomina($sSearch, $iDisplayStart, $iDisplayLength,$emisorId);
        //dump($entities);die;
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($entities);
        }
        $empleadoArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $salario = 0;
            foreach ($entity->getDatosContratacion() as $contratacion) {
                $salario = $contratacion->getSalario();
                $funcionesconfianza = $contratacion->getFuncionesconfianza();
                $acumuladecimos = $contratacion->getAcumuladecimos();
                $tipocontrato = $contratacion->getTipocontrato();
                $fondoreserva = $contratacion->getFondoreserva();
                $fechaingreso = $contratacion->getFechainicio()->format('Y-m-d');
            }
            if($funcionesconfianza){
                $funcionesconfianza = true;
            }else{
                $funcionesconfianza = false;
            }
            $empleadoArray[$i] = [$entity->getId(), $entity->getCodigoEmpleado(), $entity->getTipoDocumento(), $entity->getIdentificacion(),
                                $entity->getPrimerNombre() . ' ' . $entity->getSegundoNombre(), $entity->getPrimerApellido() . ' ' . $entity->getSegundoApellido(),
                                $salario,$funcionesconfianza,$acumuladecimos,$tipocontrato,$fondoreserva,$fechaingreso];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $empleadoArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * 
     * @Route("/descargar_documentos_zip", name="descargar_documentos_zip")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("GET")
     */
    public function descargar_documentos_zip() {
        $arrayimg = $_GET['descargarimgarray'];
        $id = $_GET['idempleado'];
        $em = $this->getDoctrine()->getManager();
        $entities2 = $em->getRepository('FactelBundle:Empleado')->findById($id);
        $arrayimg = json_decode($arrayimg, true);
        $zip = new \ZipArchive();
        $zipDir = 'C:/xampp/htdocs/proeycto_facturacion_v1/proyecto_facturacion_v1/web/zip/' . $entities2[0]->getCodigoEmpleado() . '.zip';

        if ($zip->open($zipDir, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            // Manejar el error al abrir el archivo ZIP
            throw new \RuntimeException('No se pudo abrir el archivo ZIP para escritura.');
        }

        foreach ($arrayimg as $img) {
            $em = $this->getDoctrine()->getManager();
            $entities = $em->getRepository('FactelBundle:Empleado')->findById($img['idempleado']);
            $rutadocumentos = 'C:/xampp/htdocs/proeycto_facturacion_v1/proyecto_facturacion_v1/web' . '/Documento' . '/' . $entities[0]->getCodigoEmpleado() . '/' . $img['logo_empleado'];

            if (file_exists($rutadocumentos)) {
                //$zip->addFile($rutadocumentos, basename($rutadocumentos));
                $zip->addFromString(basename($rutadocumentos), file_get_contents($rutadocumentos));
            }
        }

        $zip->close();
        $response = new Response();
        //then send the headers to foce download the zip file
        $response->headers->set('Content-Type', 'application/zip');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . basename($zipDir) . '"');
        $response->headers->set('Pragma', "no-cache");
        $response->headers->set('Expires', "0");
        $response->headers->set('Content-Transfer-Encoding', "binary");
        $response->sendHeaders();
        $response->setContent(readfile($zipDir));
        return $response;
    }

    /**
     * Creates a new Empleado entity.
     *
     * @Route("/", name="empleado_create")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:Empleado:new.html.twig")
     */
    public function createAction(Request $request) {
        $serial = $request->request->get("serialempleado");
        $tipodocumento = $request->request->get("tipodocumento");
        $identificacion = $request->request->get("identificacion");
        $primernombre = $request->request->get("primernombre");
        $segundoNombre = $request->request->get("segundonombre");
        $primerape = $request->request->get("primerape");
        $segundoape = $request->request->get("segundoape");
        $correo = $request->request->get("correo");
        $foto = $request->files->get("inputImage");
        $imgprincipalarray = $request->request->get("idimagenprincipal");
        $imgpersonalesarray = $request->request->get("idimagenpersonales");
        $imgcontratacionarray = $request->request->get("idimagencontratacion");
        $imglaboralesarray = $request->request->get("idimagenlaborales");
        $imgacademicosarray = $request->request->get("idimagenacademicos");
        $imgparientesarray = $request->request->get("idimagenparientes");
        $valorestado = $request->request->get("valorestado");
        
        $texto = "";
        $campos = "";
        $cantidadErrores = 0;
        if ($serial == '') {
            $campos .= "Serial, ";
            $cantidadErrores++;
        }
        /*if ($tipodocumento == '') {
            $campos .= "Fecha Emision, ";
            $cantidadErrores++;
        }*/
        if ($cantidadErrores > 0) {
            if ($cantidadErrores == 1) {
                $texto = "El campo <strong>" . $campos . "</strong> no puede estar vacios";
            } else {
                $texto = "Los campos " . $campos . " no pueden estar vacios";
            }
            $this->get('session')->getFlashBag()->add(
                    'notice', $texto
            );
            
            return $this->redirect($this->generateUrl('empleado_new', array()));
        }
        $em = $this->getDoctrine()->getManager();
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        //$existeempleado = $em->getRepository('FactelBundle:Empleado')->findOneBy(array('emisor' => $emisorId, 'codigoEmpleado' => $serial, 'identificacion' => $identificacion));
        $existeempleado = $em->getRepository('FactelBundle:Empleado')->findOneBy(array('emisor' => $emisorId, 'codigoEmpleado' => $serial));
        if($existeempleado){
            $this->get('session')->getFlashBag()->add(
                'notice', 'El Empleado ya existe en la empresa'
            );
            return $this->redirect($this->generateUrl('empleado_new'));
        }else{
            
            $entity = new Empleado();
            $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
            $emisor = $em->getRepository('FactelBundle:Emisor')->find($emisorId);
            $entity->setEmisor($emisor);
            $entity->setCodigoEmpleado($serial);
            $entity->setTipoDocumento($tipodocumento);
            $entity->setIdentificacion($identificacion);
            $entity->setPrimerNombre($primernombre);
            $entity->setSegundoNombre($segundoNombre);
            $entity->setPrimerApellido($primerape);
            $entity->setSegundoApellido($segundoape);
            $entity->setCorreo($correo);
            $entity->setEstado($valorestado);
            if($foto != null){
                $extension = $foto->getClientOriginalExtension();
                $fileName = "Img" . $serial . "." . $extension;
                $foto->move($this->getUploadRootDir(), $fileName);
                $entity->setFoto($fileName);
            }
            $em->persist($entity);
            $em->flush();
            //------------------------------------------------------------Documentacion principales
            if($imgprincipalarray != null ){
                foreach ($imgprincipalarray as $clave => $valor) {
                    $entitydocumento = $this->getDoctrine()->getManager();
                    $docume = $entitydocumento->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entity);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(1);
                    $documento->setPersonales(0);
                    $documento->setContratacion(0);
                    $documento->setLaborales(0);
                    $documento->setAcademicos(0);
                    $documento->setParientes(0);
                    $fotoprincipal = $request->files->get("principal$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$serial;
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotoprincipal != null){
                        $extension = $fotoprincipal->getClientOriginalExtension();
                        $fileNameprincipal = "Principal" . $valor . "." . $extension;
                        $fotoprincipal->move($directorio, $fileNameprincipal);
                        $rutaimagen = $directorio.'/'.$fileNameprincipal;
                        $documento->setImage($fileNameprincipal);
                    }
                    $entitydocumento->persist($documento);
                    $entitydocumento->flush();
                }
            }
            //------------------------------------------------------------DATOS PERSONALES
            $personalesgenero = $request->request->get("personalesgenero");
            $personalesdireccion = $request->request->get("personalesdireccion");
            $personalesnacimiento = $request->request->get("personalesnacimiento");
            $personalesfechanacimiento = $request->request->get("personalesfechanacimiento");
            $personalestelefono = $request->request->get("personalestelefono");
            // 1= soltero  ||  2= Casado/a || 3 =Unión libre o unión de hecho || 4 = Separado/a || 5 = Divorciado/a || 6 = Viudo/a 
            $personalesestadocivil = $request->request->get("personalesestadocivil");
            $personalessangre = $request->request->get("personalessangre");
            $personalesetnia = $request->request->get("personalesetnia");
            $numeropersonasacargo = $request->request->get("numeropersonasacargo");
            
            $entitypersonales = $this->getDoctrine()->getManager();
            $datospersonales = new DatosPersonales();
            $datospersonales->setEmpleado($entity);
            $datospersonales->setGenero($personalesgenero);
            $datospersonales->setDireccion($personalesdireccion);
            $datospersonales->setLugarnacimiento($personalesnacimiento);
            $fechaModificada = str_replace("/", "-", $personalesfechanacimiento);
            $fecha = new \DateTime($fechaModificada);
            $datospersonales->setFechanacimiento($fecha);
            $datospersonales->setTelefono($personalestelefono);
            $datospersonales->setEstadocivil($personalesestadocivil);
            $datospersonales->setTiposangre($personalessangre);
            $datospersonales->setEtnia($personalesetnia);
            $datospersonales->setPersonasacargo($numeropersonasacargo);
            $entitypersonales->merge($datospersonales);
            $entitypersonales->flush();
            //------------------------------------------------------------Documentacion personales
            if($imgpersonalesarray != null ){
                foreach ($imgpersonalesarray as $clave => $valor) {
                    $entitydocumento = $this->getDoctrine()->getManager();
                    $docume = $entitydocumento->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entity);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(0);
                    $documento->setPersonales(1);
                    $documento->setContratacion(0);
                    $documento->setLaborales(0);
                    $documento->setAcademicos(0);
                    $documento->setParientes(0);
                    $fotopersonales = $request->files->get("personales$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$serial;
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotopersonales != null){
                        $extension = $fotopersonales->getClientOriginalExtension();
                        $fileNameprincipal = "Personales" . $valor . "." . $extension;
                        $fotopersonales->move($directorio, $fileNameprincipal);
                        $rutaimagen = $directorio.'/'.$fileNameprincipal;
                        $documento->setImage($fileNameprincipal);
                    }
                    $entitydocumento->persist($documento);
                    $entitydocumento->flush();
                }
            }

            //------------------------------------------------------------DATOS CONTRATACION
            $contrataciontipocontrato = $request->request->get("contrataciontipocontrato");
            $contratacionfechaini = $request->request->get("contratacionfechaini");
            $contratacionfechafin = $request->request->get("contratacionfechafin");
            $contratacioncargo = $request->request->get("contratacioncargo");
            $contratacionsalario = $request->request->get("contratacionsalario");
            $contratacionjornadalaboral = $request->request->get("contratacionjornadalaboral");
            $contratacionindiceriesgo = $request->request->get("contratacionindiceriesgo");
            $contratacionfuncionesconfianza = $request->request->get("contratacionfuncionesconfianza");
            $contratacionperiodopago = $request->request->get("contratacionperiodopago");
            $contratacionacumuladecimos = $request->request->get("contratacionacumuladecimos");
            $contratacionfondosreserva = $request->request->get("contratacionfondosreserva");
            
            $entitycontratacion = $this->getDoctrine()->getManager();
            $datoscontratacion = new DatosContratacion();
            $datoscontratacion->setEmpleado($entity);
            if($contratacionfuncionesconfianza == 'on'){
                $datoscontratacion->setFuncionesconfianza(1);
            }else{
                $datoscontratacion->setFuncionesconfianza(0);
            }
            $datoscontratacion->setFondoreserva($contratacionfondosreserva);
            $datoscontratacion->setAcumuladecimos($contratacionacumuladecimos);
            $datoscontratacion->setPeriodopago($contratacionperiodopago);
            $datoscontratacion->setTipocontrato($contrataciontipocontrato);
            $fechaModificadainicio = str_replace("/", "-", $contratacionfechaini);
            $fechainicio = new \DateTime($fechaModificadainicio);
            $datoscontratacion->setFechainicio($fechainicio);
            $fechaModificadafin = str_replace("/", "-", $contratacionfechafin);
            $fechafin = new \DateTime($fechaModificadafin);
            $datoscontratacion->setFechafin($fechafin);
            $datoscontratacion->setCargo($contratacioncargo);
            $numero = (float) $contratacionsalario;
            // Formatear el número con 5 decimales
            $numeroFormateado = number_format($numero, 5, '.', '');
            $datoscontratacion->setSalario($numeroFormateado);
            $jlaboral = $entitycontratacion->getRepository('FactelBundle:JornadaLaboral')->findOneById($contratacionjornadalaboral);
            $iriesgo = $entitycontratacion->getRepository('FactelBundle:IndiceRiesgo')->findOneById($contratacionindiceriesgo);
            $datoscontratacion->setJornadalaboral($jlaboral);
            $datoscontratacion->setIndiceriesgo($iriesgo);
            $entitycontratacion->merge($datoscontratacion);
            $entitycontratacion->flush();

            //------------------------------------------------------------Documentacion contratacion
            if($imgcontratacionarray != null ){
                foreach ($imgcontratacionarray as $clave => $valor) {
                    $entitydocumento = $this->getDoctrine()->getManager();
                    $docume = $entitydocumento->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entity);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(0);
                    $documento->setPersonales(0);
                    $documento->setContratacion(1);
                    $documento->setLaborales(0);
                    $documento->setAcademicos(0);
                    $documento->setParientes(0);
                    $fotocontratacion = $request->files->get("contratacion$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$serial;
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotocontratacion != null){
                        $extension = $fotocontratacion->getClientOriginalExtension();
                        $fileNamecontratacion = "Contratacion" . $valor . "." . $extension;
                        $fotocontratacion->move($directorio, $fileNamecontratacion);
                        $rutaimagen = $directorio.'/'.$fileNamecontratacion;
                        $documento->setImage($fileNamecontratacion);
                    }
                    $entitydocumento->persist($documento);
                    $entitydocumento->flush();
                }
            }

            //------------------------------------------------------------DATOS LABORALES
            $valorLaborales = $request->request->get("valorLaborales");
            $datosExperienciaArray = json_decode($valorLaborales, true);
            if($datosExperienciaArray != null){
                foreach ($datosExperienciaArray as $laboral) {
                    $entitylaboral = $this->getDoctrine()->getManager();
                    $datoslaboral = new DatosLaborales();
                    $datoslaboral->setEmpleado($entity);
                    $datoslaboral->setNombreempresa($laboral['nombre']);
                    $anoInicio = str_replace("/", "-", $laboral['anioinicio']);
                    $anoInicio = new \DateTime($anoInicio);
                    $datoslaboral->setAnioinicio($anoInicio);
                    $anoFin = str_replace("/", "-", $laboral['aniofin']);
                    $anoFin = new \DateTime($anoFin);
                    $datoslaboral->setAniofin($anoFin);
                    $datoslaboral->setCargo($laboral['cargo']);
                    $entitylaboral->merge($datoslaboral);
                    $entitylaboral->flush();
                }
            }
            //------------------------------------------------------------Documentacion laborales
            if($imglaboralesarray != null ){
                foreach ($imglaboralesarray as $clave => $valor) {
                    $entitydocumento = $this->getDoctrine()->getManager();
                    $docume = $entitydocumento->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entity);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(0);
                    $documento->setPersonales(0);
                    $documento->setContratacion(0);
                    $documento->setLaborales(1);
                    $documento->setAcademicos(0);
                    $documento->setParientes(0);
                    $fotolaborales = $request->files->get("laborales$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$serial;
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotolaborales != null){
                        $extension = $fotolaborales->getClientOriginalExtension();
                        $fileNamelaborales = "Laborales" . $valor . "." . $extension;
                        $fotolaborales->move($directorio, $fileNamelaborales);
                        $rutaimagen = $directorio.'/'.$fileNamelaborales;
                        $documento->setImage($fileNamelaborales);
                    }
                    $entitydocumento->persist($documento);
                    $entitydocumento->flush();
                }
            }

            //------------------------------------------------------------DATOS ACADEMICOS
            $valorAcademico = $request->request->get("valorAcademico");
            $datosAcademicoArray = json_decode($valorAcademico, true);
            if($datosAcademicoArray != null){
                foreach ($datosAcademicoArray as $academico) {
                    $entityacademico = $this->getDoctrine()->getManager();
                    $datosacademicos= new DatosAcademicos();
                    $datosacademicos->setEmpleado($entity);
                    $datosacademicos->setNombreInstitucion($academico['nombreestudio']);
                    $datosacademicos->setNombreCarrera($academico['carreraestudio']);
                    $datosacademicos->setTipoEstudio($academico['tipoestudio']);

                    $anoInicioestudio = str_replace("/", "-", $academico['anoInicioestudio']);
                    $anoInicioest = new \DateTime($anoInicioestudio);
                    $datosacademicos->setAnioinicio($anoInicioest);

                    $anoFinestdio = str_replace("/", "-", $academico['anoFinestudio']);
                    $anoFinest = new \DateTime($anoFinestdio);
                    $datosacademicos->setAniofin($anoFinest);
                    $entityacademico->merge($datosacademicos);
                    $entityacademico->flush();
                }
            }
            //------------------------------------------------------------Documentacion ACADEMICOS
            if($imgacademicosarray != null ){
                foreach ($imgacademicosarray as $clave => $valor) {
                    $entitydocumento = $this->getDoctrine()->getManager();
                    $docume = $entitydocumento->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entity);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(0);
                    $documento->setPersonales(0);
                    $documento->setContratacion(0);
                    $documento->setLaborales(0);
                    $documento->setAcademicos(1);
                    $documento->setParientes(0);
                    $fotoacademicos = $request->files->get("academicos$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$serial;
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotoacademicos != null){
                        $extension = $fotoacademicos->getClientOriginalExtension();
                        $fileNameacademicos = "Academicos" . $valor . "." . $extension;
                        $fotoacademicos->move($directorio, $fileNameacademicos);
                        $rutaimagen = $directorio.'/'.$fileNameacademicos;
                        $documento->setImage($fileNameacademicos);
                    }
                    $entitydocumento->persist($documento);
                    $entitydocumento->flush();
                }
            }
            
            //------------------------------------------------------------DATOS PARIENTES
            $datosparientes = $request->request->get("datosparientes");
            $datosParientesArray = json_decode($datosparientes, true);
            if($datosParientesArray != null){
                foreach ($datosParientesArray as $parientes) {
                    $entityparientes = $this->getDoctrine()->getManager();
                    $datosparientes= new DatosParientes();
                    $datosparientes->setEmpleado($entity);
                    $datosparientes->setNombres($parientes['nombre']);
                    $datosparientes->setApellidos($parientes['apellido']);
                    $datosparientes->setTelefono($parientes['telefono']);
                    $datosparientes->setDireccion($parientes['direccion']);
                    $datosparientes->setTipoparentesco($parientes['parentesco']);
                    $entityparientes->merge($datosparientes);
                    $entityparientes->flush();
                }
            }
            //------------------------------------------------------------Documentacion Parientes
            if($imgparientesarray != null ){
                foreach ($imgparientesarray as $clave => $valor) {
                    $entitydocumento = $this->getDoctrine()->getManager();
                    $docume = $entitydocumento->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entity);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(0);
                    $documento->setPersonales(0);
                    $documento->setContratacion(0);
                    $documento->setLaborales(0);
                    $documento->setAcademicos(0);
                    $documento->setParientes(1);
                    $fotoparientes = $request->files->get("parientes$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$serial;
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotoparientes != null){
                        $extension = $fotoparientes->getClientOriginalExtension();
                        $fileNameparientes = "Parientes" . $valor . "." . $extension;
                        $fotoparientes->move($directorio, $fileNameparientes);
                        $rutaimagen = $directorio.'/'.$fileNameparientes;
                        $documento->setImage($fileNameparientes);
                    }
                    $entitydocumento->persist($documento);
                    $entitydocumento->flush();
                }
            }
            return $this->redirect($this->generateUrl('empleado'));
        }
        return $this->redirect($this->generateUrl('empleado'));
    }

    /**
     * Creates a new Empleado entity.
     *
     * @Route("/empleado_editar", name="empleado_editar")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:Empleado:edit.html.twig")
     */
    public function editempleadoAction(Request $request) {
        $id = $request->request->get("idempleado");
        $iddatospersonales = $request->request->get("iddatospersonales");
        $iddatoscontratacion = $request->request->get("iddatoscontratacion");
        
        $tipodocumento = $request->request->get("tipodocumento");
        $identificacion = $request->request->get("identificacion");
        $primernombre = $request->request->get("primernombre");
        $segundoNombre = $request->request->get("segundonombre");
        $primerape = $request->request->get("primerape");
        $segundoape = $request->request->get("segundoape");
        $correo = $request->request->get("correo");
        $foto = $request->files->get("inputImage");
        $imgprincipalarray = $request->request->get("idimagenprincipal");
        $imgpersonalesarray = $request->request->get("idimagenpersonales");
        $imgcontratacionarray = $request->request->get("idimagencontratacion");
        $imglaboralesarray = $request->request->get("idimagenlaborales");
        $imgacademicosarray = $request->request->get("idimagenacademicos");
        $imgparientesarray = $request->request->get("idimagenparientes");
        $valorestado = $request->request->get("valorestado");
        $texto = "";
        $campos = "";
        $cantidadErrores = 0;
        /*if ($serial == '') {
            $campos .= "Serial, ";
            $cantidadErrores++;
        }*/
        /*if ($tipodocumento == '') {
            $campos .= "Fecha Emision, ";
            $cantidadErrores++;
        }*/
        if ($cantidadErrores > 0) {
            if ($cantidadErrores == 1) {
                $texto = "El campo <strong>" . $campos . "</strong> no puede estar vacios";
            } else {
                $texto = "Los campos " . $campos . " no pueden estar vacios";
            }
            $this->get('session')->getFlashBag()->add(
                    'notice', $texto
            );
            
            return $this->redirect($this->generateUrl('empleado_edit', array('id' => $id)));
        }
        $entityempleado = new Empleado();
        $em = $this->getDoctrine()->getManager();
        $entityempleado = $em->getRepository('FactelBundle:Empleado')->findEmpleadoById($id);
        $fotoanterior = $entityempleado->getFoto();
        $entityempleado->setTipoDocumento($tipodocumento);
        $entityempleado->setIdentificacion($identificacion);
        $entityempleado->setPrimerNombre($primernombre);
        $entityempleado->setSegundoNombre($segundoNombre);
        $entityempleado->setPrimerApellido($primerape);
        $entityempleado->setSegundoApellido($segundoape);
        $entityempleado->setCorreo($correo);
        $entityempleado->setEstado($valorestado);
        if($foto != null){
            if($foto->getClientOriginalName() != $fotoanterior){
                $extension = $foto->getClientOriginalExtension();
                $fileName = "Img" . $entityempleado->getCodigoEmpleado() . "." . $extension;
                $foto->move($this->getUploadRootDir(), $fileName);
                $entityempleado->setFoto($fileName);
            }
        }
        $em->persist($entityempleado);
        $em->flush();
        //------------------------------------------------------------Documentacion
        if($imgprincipalarray != null){
            foreach ($imgprincipalarray as $clave => $valor) {
                $entitydocumento = $this->getDoctrine()->getManager();
                $documento = $entitydocumento->getRepository('FactelBundle:Documento')->findOneBy(array('empleado' => $entityempleado->getId(), 'documentacion' => $valor, 'principal' => 1));
                if($documento == null){
                    $docume = $entitydocumento->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entityempleado);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(1);
                    $documento->setPersonales(0);
                    $documento->setContratacion(0);
                    $documento->setLaborales(0);
                    $documento->setAcademicos(0);
                    $documento->setParientes(0);
                    $fotoprincipal = $request->files->get("principal$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotoprincipal != null){
                        $extension = $fotoprincipal->getClientOriginalExtension();
                        $fileNameprincipal = "Principal" . $valor . "." . $extension;
                        $fotoprincipal->move($directorio, $fileNameprincipal);
                        $rutaimagen = $directorio.'/'.$fileNameprincipal;
                        $documento->setImage($fileNameprincipal);
                    }
                    $entitydocumento->persist($documento);
                    $entitydocumento->flush();
                }else{
                    $fotoprincipal = $request->files->get("principal$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    $documento->setPrincipal(1);
                    $documento->setPersonales(0);
                    $documento->setContratacion(0);
                    $documento->setLaborales(0);
                    $documento->setAcademicos(0);
                    $documento->setParientes(0);
                    if($fotoprincipal != null){
                        $extension = $fotoprincipal->getClientOriginalExtension();
                        $fileNameprincipal = "Principal" . $valor . "." . $extension;
                        $fotoprincipal->move($directorio, $fileNameprincipal);
                        $rutaimagen = $directorio.'/'.$fileNameprincipal;
                        $documento->setImage($fileNameprincipal);
                    }
                    $entitydocumento->persist($documento);
                    $entitydocumento->flush();
                }
            }
        }
        //------------------------------------------------------------DATOS PERSONALES
        $personalesgenero = $request->request->get("personalesgenero");
        $personalesdireccion = $request->request->get("personalesdireccion");
        $personalesnacimiento = $request->request->get("personalesnacimiento");
        $personalesfechanacimiento = $request->request->get("personalesfechanacimiento");
        $personalestelefono = $request->request->get("personalestelefono");
        // 1= soltero  ||  2= Casado/a || 3 =Unión libre o unión de hecho || 4 = Separado/a || 5 = Divorciado/a || 6 = Viudo/a 
        $personalesestadocivil = $request->request->get("personalesestadocivil");
        $personalessangre = $request->request->get("personalessangre");
        $personalesetnia = $request->request->get("personalesetnia");
        $numeropersonasacargo = $request->request->get("numeropersonasacargo");
        
        $entitypersonales = $this->getDoctrine()->getManager();
        $datospersonales = $em->getRepository('FactelBundle:DatosPersonales')->findById($iddatospersonales);
        $datospersonales[0]->setGenero($personalesgenero);
        $datospersonales[0]->setDireccion($personalesdireccion);
        $datospersonales[0]->setLugarnacimiento($personalesnacimiento);
        $fechaModificada = str_replace("/", "-", $personalesfechanacimiento);
        $fecha = new \DateTime($fechaModificada);
        $datospersonales[0]->setFechanacimiento($fecha);
        $datospersonales[0]->setTelefono($personalestelefono);
        $datospersonales[0]->setEstadocivil($personalesestadocivil);
        $datospersonales[0]->setTiposangre($personalessangre);
        $datospersonales[0]->setEtnia($personalesetnia);
        $datospersonales[0]->setPersonasacargo($numeropersonasacargo);
        $entitypersonales->merge($datospersonales[0]);
        $entitypersonales->flush();
        //------------------------------------------------------------Documentacion Personales
        if($imgpersonalesarray != null){
            foreach ($imgpersonalesarray as $clave => $valor) {
                $entitydocumentopersonales = $this->getDoctrine()->getManager();
                $documentopersonales = $entitydocumentopersonales->getRepository('FactelBundle:Documento')->findOneBy(array('empleado' => $entityempleado->getId(), 'documentacion' => $valor, 'personales' => 1));
                if($documentopersonales == null){
                    $docume = $entitydocumentopersonales->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entityempleado);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(0);
                    $documento->setPersonales(1);
                    $documento->setContratacion(0);
                    $documento->setLaborales(0);
                    $documento->setAcademicos(0);
                    $documento->setParientes(0);
                    $fotopersonales = $request->files->get("personales$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotopersonales != null){
                        $extension = $fotopersonales->getClientOriginalExtension();
                        $fileNameprincipal = "Personales" . $valor . "." . $extension;
                        $fotopersonales->move($directorio, $fileNameprincipal);
                        $rutaimagen = $directorio.'/'.$fileNameprincipal;
                        $documento->setImage($fileNameprincipal);
                    }
                    $entitydocumentopersonales->persist($documento);
                    $entitydocumentopersonales->flush();
                }else{
                    $fotopersonales = $request->files->get("personales$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    $documentopersonales->setPrincipal(0);
                    $documentopersonales->setPersonales(1);
                    $documentopersonales->setContratacion(0);
                    $documentopersonales->setLaborales(0);
                    $documentopersonales->setAcademicos(0);
                    $documentopersonales->setParientes(0);
                    if($fotopersonales != null){
                        $extension = $fotopersonales->getClientOriginalExtension();
                        $fileNamepersonales = "Personales" . $valor . "." . $extension;
                        $fotopersonales->move($directorio, $fileNamepersonales);
                        $documentopersonales->setImage($fileNamepersonales);
                        
                    }
                    $entitydocumentopersonales->persist($documentopersonales);
                    $entitydocumentopersonales->flush();
                }
            }
        }
        //------------------------------------------------------------DATOS CONTRATACION
        $contrataciontipocontrato = $request->request->get("contrataciontipocontrato");
        $contratacionfechaini = $request->request->get("contratacionfechaini");
        $contratacionfechafin = $request->request->get("contratacionfechafin");
        $contratacioncargo = $request->request->get("contratacioncargo");
        $contratacionsalario = $request->request->get("contratacionsalario");
        $contratacionjornadalaboral = $request->request->get("contratacionjornadalaboral");
        $contratacionindiceriesgo = $request->request->get("contratacionindiceriesgo");
        $contratacionfuncionesconfianza = $request->request->get("contratacionfuncionesconfianza");
        $contratacionperiodopago = $request->request->get("contratacionperiodopago");
        $contratacionacumuladecimos = $request->request->get("contratacionacumuladecimos");
        $contratacionfondoreserva = $request->request->get("contratacionfondoreserva");
        
        $entitycontratacion = $this->getDoctrine()->getManager();
        $datoscontratacion = $em->getRepository('FactelBundle:DatosContratacion')->findById($iddatoscontratacion);
        $datoscontratacion[0]->setTipocontrato($contrataciontipocontrato);
        if($contratacionfuncionesconfianza == 'on'){
            $datoscontratacion[0]->setFuncionesconfianza(1);
        }else{
            $datoscontratacion[0]->setFuncionesconfianza(0);
        }
        $datoscontratacion[0]->setFondoreserva($contratacionfondoreserva);
        $datoscontratacion[0]->setAcumuladecimos($contratacionacumuladecimos);
        $datoscontratacion[0]->setPeriodopago($contratacionperiodopago);
        $fechaModificadainicio = str_replace("/", "-", $contratacionfechaini);
        $fechainicio = new \DateTime($fechaModificadainicio);
        $datoscontratacion[0]->setFechainicio($fechainicio);
        $fechaModificadafin = str_replace("/", "-", $contratacionfechafin);
        $fechafin = new \DateTime($fechaModificadafin);
        $datoscontratacion[0]->setFechafin($fechafin);
        $datoscontratacion[0]->setCargo($contratacioncargo);
        $numero = (float) $contratacionsalario;
        // Formatear el número con 5 decimales
        $numeroFormateado = number_format($numero, 5, '.', '');
        $datoscontratacion[0]->setSalario($numeroFormateado);
        $jlaboral = $entitycontratacion->getRepository('FactelBundle:JornadaLaboral')->findOneById($contratacionjornadalaboral);
        $iriesgo = $entitycontratacion->getRepository('FactelBundle:IndiceRiesgo')->findOneById($contratacionindiceriesgo);
        $datoscontratacion[0]->setJornadalaboral($jlaboral);
        $datoscontratacion[0]->setIndiceriesgo($iriesgo);
        $entitycontratacion->merge($datoscontratacion[0]);
        $entitycontratacion->flush();
        //------------------------------------------------------------Documentacion Contratacion
        if($imgcontratacionarray != null){
            foreach ($imgcontratacionarray as $clave => $valor) {
                $entitydocumentocontratacion = $this->getDoctrine()->getManager();
                $documentocontratacion = $entitydocumentocontratacion->getRepository('FactelBundle:Documento')->findOneBy(array('empleado' => $entityempleado->getId(), 'documentacion' => $valor, 'contratacion' => 1));
                if($documentocontratacion == null){
                    $docume = $entitydocumentocontratacion->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entityempleado);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(0);
                    $documento->setPersonales(0);
                    $documento->setContratacion(1);
                    $documento->setLaborales(0);
                    $documento->setAcademicos(0);
                    $documento->setParientes(0);
                    $fotocontratacion = $request->files->get("contratacion$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotocontratacion != null){
                        $extension = $fotocontratacion->getClientOriginalExtension();
                        $fileNamecontratacion = "Contratacion" . $valor . "." . $extension;
                        $fotocontratacion->move($directorio, $fileNamecontratacion);
                        $rutaimagen = $directorio.'/'.$fileNamecontratacion;
                        $documento->setImage($fileNamecontratacion);
                    }
                    $entitydocumentocontratacion->persist($documento);
                    $entitydocumentocontratacion->flush();
                }else{
                    $fotocontratacion = $request->files->get("contratacion$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    $documentocontratacion->setPrincipal(0);
                    $documentocontratacion->setPersonales(0);
                    $documentocontratacion->setContratacion(1);
                    $documentocontratacion->setLaborales(0);
                    $documentocontratacion->setAcademicos(0);
                    $documentocontratacion->setParientes(0);
                    if($fotocontratacion != null){
                        $extension = $fotocontratacion->getClientOriginalExtension();
                        $fileNamecontratacion = "Contratacion" . $valor . "." . $extension;
                        $fotocontratacion->move($directorio, $fileNamecontratacion);
                        $documentocontratacion->setImage($fileNamecontratacion);
                    }
                    $entitydocumentocontratacion->persist($documentocontratacion);
                    $entitydocumentocontratacion->flush();
                }
            }
        }
        //------------------------------------------------------------DATOS LABORALES
        foreach ($entityempleado->getDatoslaborales() as $experiencialaboral) {
            $em->remove($experiencialaboral);
        }
        $em->flush();
        $valorLaborales = $request->request->get("valorLaborales");
        $datosExperienciaArray = json_decode($valorLaborales, true);
        if($datosExperienciaArray != null){
            foreach ($datosExperienciaArray as $laboral) {
                $entitylaboral = $this->getDoctrine()->getManager();
                $datoslaboral = new DatosLaborales();
                $datoslaboral->setEmpleado($entityempleado);
                $datoslaboral->setNombreempresa($laboral['nombre']);
                $anoInicio = str_replace("/", "-", $laboral['anioinicio']);
                $anoInicio = new \DateTime($anoInicio);
                $datoslaboral->setAnioinicio($anoInicio);
                $anoFin = str_replace("/", "-", $laboral['aniofin']);
                $anoFin = new \DateTime($anoFin);
                $datoslaboral->setAniofin($anoFin);
                $datoslaboral->setCargo($laboral['cargo']);
                $entitylaboral->merge($datoslaboral);
                $entitylaboral->flush();
            }
        }
        //------------------------------------------------------------Documentacion Laborales
        if($imglaboralesarray != null){
            foreach ($imglaboralesarray as $clave => $valor) {
                $entitydocumentolaborales = $this->getDoctrine()->getManager();
                $documentolaborales = $entitydocumentolaborales->getRepository('FactelBundle:Documento')->findOneBy(array('empleado' => $entityempleado->getId(), 'documentacion' => $valor, 'laborales' => 1));
                if($documentolaborales == null){
                    $docume = $entitydocumentolaborales->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entityempleado);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(0);
                    $documento->setPersonales(0);
                    $documento->setContratacion(0);
                    $documento->setLaborales(1);
                    $documento->setAcademicos(0);
                    $documento->setParientes(0);
                    $fotolaborales = $request->files->get("laborales$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotolaborales != null){
                        $extension = $fotolaborales->getClientOriginalExtension();
                        $fileNamelaborales = "Laborales" . $valor . "." . $extension;
                        $fotolaborales->move($directorio, $fileNamelaborales);
                        $rutaimagen = $directorio.'/'.$fileNamelaborales;
                        $documento->setImage($fileNamelaborales);
                    }
                    $entitydocumentolaborales->persist($documento);
                    $entitydocumentolaborales->flush();
                }else{
                    $fotolaborales = $request->files->get("laborales$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    $documentolaborales->setPrincipal(0);
                    $documentolaborales->setPersonales(0);
                    $documentolaborales->setContratacion(0);
                    $documentolaborales->setLaborales(1);
                    $documentolaborales->setAcademicos(0);
                    $documentolaborales->setParientes(0);
                    if($fotolaborales != null){
                        $extension = $fotolaborales->getClientOriginalExtension();
                        $fileNamelaborales = "Laborales" . $valor . "." . $extension;
                        $fotolaborales->move($directorio, $fileNamelaborales);
                        $documentolaborales->setImage($fileNamelaborales);
                    }
                    $entitydocumentolaborales->persist($documentolaborales);
                    $entitydocumentolaborales->flush();
                }
            }
        }
        //------------------------------------------------------------DATOS ACADEMICOS
        foreach ($entityempleado->getDatosacademicos() as $academico) {
            $em->remove($academico);
        }
        $em->flush();
        $valorAcademico = $request->request->get("valorAcademico");
        $datosAcademicoArray = json_decode($valorAcademico, true);
        if($datosAcademicoArray != null){
            foreach ($datosAcademicoArray as $academico) {
                $entityacademico = $this->getDoctrine()->getManager();
                $datosacademicos= new DatosAcademicos();
                $datosacademicos->setEmpleado($entityempleado);
                $datosacademicos->setNombreInstitucion($academico['nombreestudio']);
                $datosacademicos->setNombreCarrera($academico['carreraestudio']);
                $datosacademicos->setTipoEstudio($academico['tipoestudio']);

                $anoInicioestudio = str_replace("/", "-", $academico['anoInicioestudio']);
                $anoInicioest = new \DateTime($anoInicioestudio);
                $datosacademicos->setAnioinicio($anoInicioest);

                $anoFinestdio = str_replace("/", "-", $academico['anoFinestudio']);
                $anoFinest = new \DateTime($anoFinestdio);
                $datosacademicos->setAniofin($anoFinest);
                $entityacademico->merge($datosacademicos);
                $entityacademico->flush();
            }
        }
        //------------------------------------------------------------Documentacion academicos
        if($imgacademicosarray != null){
            foreach ($imgacademicosarray as $clave => $valor) {
                $entitydocumentoacademicos = $this->getDoctrine()->getManager();
                $documentoacademicos = $entitydocumentoacademicos->getRepository('FactelBundle:Documento')->findOneBy(array('empleado' => $entityempleado->getId(), 'documentacion' => $valor, 'academicos' => 1));
                if($documentoacademicos == null){
                    $docume = $entitydocumentolaborales->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entityempleado);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(0);
                    $documento->setPersonales(0);
                    $documento->setContratacion(0);
                    $documento->setLaborales(0);
                    $documento->setAcademicos(1);
                    $documento->setParientes(0);
                    $fotoacademicos = $request->files->get("academicos$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotoacademicos != null){
                        $extension = $fotoacademicos->getClientOriginalExtension();
                        $fileNameacademicos = "Academicos" . $valor . "." . $extension;
                        $fotoacademicos->move($directorio, $fileNameacademicos);
                        $rutaimagen = $directorio.'/'.$fileNameacademicos;
                        $documento->setImage($fileNameacademicos);
                    }
                    $entitydocumentoacademicos->persist($documento);
                    $entitydocumentoacademicos->flush();
                }else{
                    $fotoacademicos = $request->files->get("academicos$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    $documentoacademicos->setPrincipal(0);
                    $documentoacademicos->setPersonales(0);
                    $documentoacademicos->setContratacion(0);
                    $documentoacademicos->setLaborales(0);
                    $documentoacademicos->setAcademicos(1);
                    $documentoacademicos->setParientes(0);
                    if($fotoacademicos != null){
                        $extension = $fotoacademicos->getClientOriginalExtension();
                        $fileNameacademicos = "Academicos" . $valor . "." . $extension;
                        $fotoacademicos->move($directorio, $fileNameacademicos);
                        $documentoacademicos->setImage($fileNameacademicos);
                    }
                    $entitydocumentoacademicos->persist($documentoacademicos);
                    $entitydocumentoacademicos->flush();
                }
                
            }
        }

        //------------------------------------------------------------DATOS PARIENTES
        foreach ($entityempleado->getDatosparientes() as $parientes) {
            $em->remove($parientes);
        }
        $em->flush();
        $datosparientes = $request->request->get("datosparientes");
        $datosParientesArray = json_decode($datosparientes, true);
        if($datosParientesArray != null){
            foreach ($datosParientesArray as $parientes) {
                $entityparientes = $this->getDoctrine()->getManager();
                $datosparientes= new DatosParientes();
                $datosparientes->setEmpleado($entityempleado);
                $datosparientes->setNombres($parientes['nombre']);
                $datosparientes->setApellidos($parientes['apellido']);
                $datosparientes->setTelefono($parientes['telefono']);
                $datosparientes->setDireccion($parientes['direccion']);
                $datosparientes->setTipoparentesco($parientes['parentesco']);
                $entityparientes->merge($datosparientes);
                $entityparientes->flush();
            }
        }
        //------------------------------------------------------------Documentacion PArientes
        if($imgparientesarray != null){
            foreach ($imgparientesarray as $clave => $valor) {
                $entitydocumentoparientes = $this->getDoctrine()->getManager();
                $documentoparientes = $entitydocumentoparientes->getRepository('FactelBundle:Documento')->findOneBy(array('empleado' => $entityempleado->getId(), 'documentacion' => $valor, 'parientes' => 1));
                if($documentoparientes == null){
                    $docume = $entitydocumentolaborales->getRepository('FactelBundle:Documentacion')->findOneById($valor);
                    $documento = new Documento();
                    $documento->setEmpleado($entityempleado);
                    $documento->setDocumentacion($docume);
                    $documento->setPrincipal(0);
                    $documento->setPersonales(0);
                    $documento->setContratacion(0);
                    $documento->setLaborales(0);
                    $documento->setAcademicos(0);
                    $documento->setParientes(1);
                    $fotoparientes = $request->files->get("parientes$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    // Verificar si el directorio ya existe
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    if($fotoparientes != null){
                        $extension = $fotoparientes->getClientOriginalExtension();
                        $fileNameparientes = "Parientes" . $valor . "." . $extension;
                        $fotoparientes->move($directorio, $fileNameparientes);
                        $rutaimagen = $directorio.'/'.$fileNameparientes;
                        $documento->setImage($fileNameparientes);
                    }
                    $entitydocumentoparientes->persist($documento);
                    $entitydocumentoparientes->flush();
                }else{
                    $fotoparientes = $request->files->get("parientes$valor");
                    $directorio = $this->getUploadRootDirDocumento().'/'.$entityempleado->getCodigoEmpleado();
                    if (!file_exists($directorio)) {
                        // Intentar crear el directorio
                        if (mkdir($directorio, 0777, true)) {
                            // 'Directorio creado con éxito.';
                        } else {
                            //echo 'Error al crear el directorio.';
                        }
                    }
                    $documentoparientes->setPrincipal(0);
                    $documentoparientes->setPersonales(0);
                    $documentoparientes->setContratacion(0);
                    $documentoparientes->setLaborales(0);
                    $documentoparientes->setAcademicos(0);
                    $documentoparientes->setParientes(1);
                    if($fotoparientes != null){
                        $extension = $fotoparientes->getClientOriginalExtension();
                        $fileNameparientes = "Parientes" . $valor . "." . $extension;
                        $fotoparientes->move($directorio, $fileNameparientes);
                        $documentoparientes->setImage($fileNameparientes);
                    }
                    $entitydocumentoparientes->persist($documentoparientes);
                    $entitydocumentoparientes->flush();
                }
            }
        }
        return $this->redirect($this->generateUrl('empleado'));
    }

    /**
     * Displays a form to create a new Empleado entity.
     *
     * @Route("/nueva", name="empleado_new")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     * @Template()
     */
    public function newAction() {
        $em = $this->getDoctrine()->getManager();
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $serial = strtoupper(substr(md5(uniqid(rand(), true)), 0, 9));
        // Construir el código de empleado
        $codigoEmpleado = 'EM-'. $emisorId . '-' . $serial;

        while ($em->getRepository('FactelBundle:Empleado')->findOneBy(['emisor' => $emisorId,'codigoEmpleado' => $codigoEmpleado])) {
            // Si ya existe, genera un nuevo serial y actualiza el código de empleado
            $serial = strtoupper(substr(md5(uniqid(rand(), true)), 0, 9));
            $codigoEmpleado = 'EM-'. $emisorId . '-' . $serial;
        }
        $documentaciones = $em->getRepository('FactelBundle:Documentacion')->findDocumentacionesEmisor($emisorId);
        $documentacionesArray = array();
        foreach ($documentaciones as $entity) {
            $nombresinespacio = str_replace(' ', '', $entity->getNombre());
            $documentacionesArray[] = ['id' => $entity->getId(),
                                        'nombre' => $entity->getNombre(),
                                        'nombresinespacio' => $nombresinespacio,
                                        'principal' => $entity->getPrincipal(),
                                        'personales' => $entity->getPersonales(),
                                        'contratacion' => $entity->getContratacion(),
                                        'laborales' => $entity->getLaborales(),
                                        'academicos' => $entity->getAcademicos(),
                                        'parientes' => $entity->getParientes(),
                                        'obligatorio' => $entity->getObligatorio()];
        }
        $jornadalaboral = $em->getRepository('FactelBundle:JornadaLaboral')->findBy(array('emisor' => $emisorId));
        $indiceriesgo = $em->getRepository('FactelBundle:IndiceRiesgo')->findBy(array('emisor' => $emisorId));
        //dump($documentacionesArray);die;
        //$codigoEmpleado = 'EM-1-70620D465';
        return array(
            'serial' => $codigoEmpleado,
            'documentacion' => $documentacionesArray,
            'jornadalaboral' => $jornadalaboral,
            'indiceriesgo' => $indiceriesgo,
        );
    }

    

    /**
     * Finds and displays a Empleado entity.
     *
     * @Route("/{id}", name="empleado_show")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Empleado')->findEmpleadoById($id);
        $person = array();
        $contra = array();
        if (!$entity) {
            throw $this->createNotFoundException('Unable to find empleado entity.');
        }
        $person = array();
        $contra = array();
        foreach ($entity->getDatosPersonales() as $personales) {
            $person = $personales;
            $formattedFechaNacimiento = $personales->getFechanacimiento()->format('d/m/Y');
        }
        foreach ($entity->getDatosContratacion() as $contratacion) {
            $contra = $contratacion;
        }
        //dump($entity);die;
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $documentaciones = $em->getRepository('FactelBundle:Documentacion')->findDocumentacionesEmisor($emisorId);
        $documentacionesArray = array();
        foreach ($documentaciones as $entitydocu) {
            $nombresinespacio = str_replace(' ', '', $entitydocu->getNombre());
            $documentacionesArray[] = ['id' => $entitydocu->getId(),
                                        'nombre' => $entitydocu->getNombre(),
                                        'nombresinespacio' => $nombresinespacio,
                                        'principal' => $entitydocu->getPrincipal(),
                                        'personales' => $entitydocu->getPersonales(),
                                        'contratacion' => $entitydocu->getContratacion(),
                                        'laborales' => $entitydocu->getLaborales(),
                                        'academicos' => $entitydocu->getAcademicos(),
                                        'parientes' => $entitydocu->getParientes(),
                                        'obligatorio' => $entitydocu->getObligatorio()];
        }
        return array(
            'entity' => $entity,
            'personales' => $person,
            'contratacion' => $contra,
            'documentacion' => $documentacionesArray,
        );
    }

    /**
     * Displays a form to edit an existing Empleado entity.
     *
     * @Route("/{id}/editar", name="empleado_edit")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Empleado')->findEmpleadoById($id);
        if (!$entity) {
            throw $this->createNotFoundException('Unable to find empleado entity.');
        }
        $person = array();
        $contra = array();
        foreach ($entity->getDatosPersonales() as $personales) {
            $person = $personales;
            $formattedFechaNacimiento = $personales->getFechanacimiento()->format('d/m/Y');
        }
        foreach ($entity->getDatosContratacion() as $contratacion) {
            $contra = $contratacion;
        }
        //dump($entity);die;
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $documentacion = $em->getRepository('FactelBundle:Documentacion')->findDocumentacionesEmisor($emisorId);
        $documentacionArray = array();
        foreach ($documentacion as $entitydocumentacion) {
            $nombresinespacio = str_replace(' ', '', $entitydocumentacion->getNombre());
            $documentacionArray[] = ['id' => $entitydocumentacion->getId(),
                                        'nombre' => $entitydocumentacion->getNombre(),
                                        'nombresinespacio' => $entitydocumentacion,
                                        'principal' => $entitydocumentacion->getPrincipal(),
                                        'personales' => $entitydocumentacion->getPersonales(),
                                        'contratacion' => $entitydocumentacion->getContratacion(),
                                        'laborales' => $entitydocumentacion->getLaborales(),
                                        'academicos' => $entitydocumentacion->getAcademicos(),
                                        'parientes' => $entitydocumentacion->getParientes(),
                                        'obligatorio' => $entitydocumentacion->getObligatorio()];
        }
        $jornadalaboral = $em->getRepository('FactelBundle:JornadaLaboral')->findBy(array('emisor' => $emisorId));
        $indiceriesgo = $em->getRepository('FactelBundle:IndiceRiesgo')->findBy(array('emisor' => $emisorId));
        return array(
            'entity' => $entity,
            'personales' => $person,
            'contratacion' => $contra,
            'documentacion' => $documentacionArray,
            'jornadalaboral' => $jornadalaboral,
            'indiceriesgo' => $indiceriesgo,
            //'formattedFechaNacimiento' => $formattedFechaNacimiento
        );
    }

    /**
     * Creates a form to edit a Factura entity.
     *
     * @param Factura $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createEditForm(Factura $entity) {
        $form = $this->createForm(new FacturaType(), $entity, array(
            'action' => $this->generateUrl('factura_update', array('id' => $entity->getId())),
            'method' => 'PUT',
        ));

        $form->add('submit', 'submit', array('label' => 'Update'));

        return $form;
    }

    /**
     * Deletes a Empleado entity.
     *
     * @Route("/{id}/eliminar", name="empleado_delete")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     * @Template()
     */
    public function deleteAction(Request $request, $id) {
        $emdelete = $this->getDoctrine()->getManager();
        $entityempleadodelete = $emdelete->getRepository('FactelBundle:Empleado')->find($id);

        if(!$entityempleadodelete) {
            throw $this->createNotFoundException('Unable to find Empleado entity.');
        }
            /*$mensajes = $entity->getMensajes();
            foreach ($mensajes as $mensaje) {
                $em->remove($mensaje);
            }
            $facturasHasProducto = $entity->getFacturasHasProducto();

            foreach ($facturasHasProducto as $facturaHasProducto) {
                foreach ($facturaHasProducto->getImpuestos() as $impuesto) {
                    $em->remove($impuesto);
                }
                foreach ($facturaHasProducto->getDetallesAdicionales() as $detalles) {
                    $em->remove($detalles);
                }
                $em->remove($facturaHasProducto);
            }*/

        //$em->flush();
        $emdelete->remove($entityempleadodelete);
        $emdelete->flush();
        
        return $this->redirect($this->generateUrl('empleado'));
    }

    /**
     * Creates a form to delete a Factura entity by id.
     *
     * @param mixed $id The entity id
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm($id) {
        return $this->createFormBuilder()
                        ->setAction($this->generateUrl('factura_delete', array('id' => $id)))
                        ->setMethod('DELETE')
                        ->add('submit', 'submit', array('label' => 'Delete'))
                        ->getForm()
        ;
    }

    private function claveAcceso($factura, $emisor, $establecimiento, $ptoEmision, $fechaEmision) {
        $claveAcceso = str_replace("/", "", $fechaEmision);
        $claveAcceso .= "01";
        $claveAcceso .= $emisor->getRuc();
        $claveAcceso .= $factura->getAmbiente();
        $serie = $establecimiento->getCodigo() . $ptoEmision->getCodigo();
        $claveAcceso .= $serie;
        $claveAcceso .= $factura->getSecuencial();
        $claveAcceso .= "12345678";
        $claveAcceso .= $factura->getTipoEmision();
        $claveAcceso .= $this->modulo11($claveAcceso);

        return $claveAcceso;
    }

    private function modulo11($claveAcceso) {
        $multiplos = [2, 3, 4, 5, 6, 7];
        $i = 0;
        $cantidad = strlen($claveAcceso);
        $total = 0;
        while ($cantidad > 0) {
            $total += intval(substr($claveAcceso, $cantidad - 1, 1)) * $multiplos[$i];
            $i++;
            $i = $i % 6;
            $cantidad--;
        }
        $modulo11 = 11 - $total % 11;
        if ($modulo11 == 11) {
            $modulo11 = 0;
        } else if ($modulo11 == 10) {
            $modulo11 = 1;
        }

        return strval($modulo11);
    }

    public function getUploadRootDir() {
        // the absolute directory path where uploaded
        // documents should be saved
        return __DIR__ . '/../../../web/imgEM';
    }

    public function getUploadRootDirDocumento() {
        // the absolute directory path where uploaded
        // documents should be saved
        return __DIR__ . '/../../../web/Documento';
    }
        
    public function createFacturaMasivaForm() {
        
        $builder = $this->createFormBuilder();
        $builder->setAction($this->generateUrl('factura_create_masivo'));
        $builder->setMethod('POST');
        
        $builder->add('Facturas', 'file');
        
        $builder->add('import', 'submit', array(
            'label' => 'Cargar',
            'attr' => array('class' => 'import'),
        ));
        return $builder->getForm();
    }

    /**
     * 
     * @Route("/actualizar_estado_empleado", name="actualizar_estado_empleado")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("POST")
     */
    public function actualizar_estado_empleado() {
        $idempleado = $_POST['idempleado']; 
        $estado = $_POST['estado'];
        $em = $this->getDoctrine()->getManager();
        $entities = $em->getRepository('FactelBundle:Empleado')->findById($idempleado);
        $respuestaArray = array();
        if($entities){
            $entities[0]->setEstado($estado);
            $em->persist($entities[0]);
            $em->flush();
            $respuestaArray = true;
        }else{
            $respuestaArray = false;
        }
        $post_data = json_encode($respuestaArray);
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    
}
