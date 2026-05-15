<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\Factura;
use FactelBundle\Entity\Kardex;
use FactelBundle\Entity\TipoMovimiento;
use FactelBundle\Entity\FacturaHasProducto;
use FactelBundle\Entity\Impuesto;
use FactelBundle\Entity\Emisor;
use FactelBundle\Entity\CampoAdicional;
use FactelBundle\Entity\FacturaReembolso;
use FactelBundle\Entity\PagosFactura;
use FactelBundle\Entity\DetalleAdicional;
use FactelBundle\Entity\CargaArchivo;
use FactelBundle\Entity\CargaError;
use FactelBundle\Form\FacturaType;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use FactelBundle\Util;

use Dompdf\Dompdf;
use Dompdf\Options;

require_once 'ProcesarComprobanteElectronico.php';
require_once 'reader.php';

/**
 * Factura controller.
 *
 * @Route("/comprobantes/factura")
 */
class FacturaController extends Controller {

    /**
     * Lists all Emisor entities.
     *
     * @Route("/", name="factura")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {

        return array();
    }

     /**
     * Lists all Factura entities.
     *
     * @Route("/all_factura_retencionrecibida", name="all_factura_retencionrecibida")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     */
    public function all_factura_retencionrecibidaAction() {

        $proveedor_id = null;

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

        if (isset($_GET['proveedor_id'])) {
            $proveedor_id = $_GET['proveedor_id'] != ""?$_GET['proveedor_id']:null;
        }

        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idEstablecimiento = null;
        $userId = $this->get("security.context")->gettoken()->getuser()->getId();
        $user = $em->getRepository('FactelBundle:User')->find($userId);
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $user->getEmisor()->getId();
        } else {
            $idEstablecimiento = $user->getPtoEmision()->getEstablecimiento()->getId();
        }
        $count = $em->getRepository('FactelBundle:Factura')->cantidadFacturasRetencionesrecibidas($idEstablecimiento, $emisorId,$proveedor_id);
        $entities = $em->getRepository('FactelBundle:Factura')->findFacturasRecibidas($sSearch, $iDisplayStart, $iDisplayLength, $idEstablecimiento, $emisorId,$proveedor_id);
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Factura')->findFacturasRecibidas($sSearch, $iDisplayStart, 1000000, $idEstablecimiento, $emisorId,$proveedor_id));
        }
        $compraArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            
            if($entity->getCliente()->getNombre() != 'consumidor final' && $entity->getCliente()->getNombre() != 'CONSUMIDOR FINAL' &&
             $entity->getCliente()->getIdentificacion() != '999999999' &&  $entity->getCliente()->getIdentificacion() != '9999999999999'){
                $fechaEmision = $entity->getFechaEmision()->format("d/m/Y");
                //$proveedor = $entity->getCliente()->getNombre() != null ? $entity->getNombreComercialProveedor() : $entity->getRazonSocialProveedor();
                $compraArray[$i] = [$entity->getId(), $entity->getEstablecimiento()->getCodigo() . "-" . $entity->getPtoEmision()->getCodigo() . "-" . $entity->getSecuencial(),
                    $entity->getCliente()->getNombre(), $entity->getCliente()->getIdentificacion(),
                    $fechaEmision, $entity->getSubTotal12(),
                    $entity->getSubTotal0(),
                    $entity->getIva12(),
                    $entity->getValorICE(),
                    $entity->getValorTotal(),
                    //$entity->getFacturaFisica() ? "SI" : "NO"];
                    $entity->getObservacion(),
                    $entity->getCliente()->getDireccion(),
                    $entity->getCliente()->getCelular(),
                    $entity->getCliente()->getCorreoElectronico(),
                ];
                $i++;
            }
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $compraArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

     /**
     * Lists all Factura entities.
     *
     * @Route("/all_factura_retencion", name="all_factura_retencion")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("POST")
     */
    public function all_factura_retencionAction() {
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        $id = $_POST['id'];
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        }
        $count = $em->getRepository('FactelBundle:Factura')->cantidadFacturasretencion($idPtoEmision, $emisorId,$id);
        $entities = $em->getRepository('FactelBundle:Factura')->findFacturasretencion($idPtoEmision, $emisorId,$id);
        $facturaArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $impuestofactura = 0;
            foreach ($entity->getFacturasHasProducto() as $fachasprod) {
                foreach ($fachasprod->getImpuestos() as $impuesto) {
                    $impuestofactura = $impuesto->getTarifa();
                }
            }
            $facturaArray[] = [
                'id' => $entity->getId(),
                'numfac' => $entity->getEstablecimiento()->getCodigo() . $entity->getPtoEmision()->getCodigo() . $entity->getSecuencial(),
                'total' => $entity->getValorTotal(),
                'cliente' => $entity->getCliente()->getNombre(),
                'totalSinImpuestos' => $entity->getTotalSinImpuestos(),
                'iva12' => $entity->getIva12(),
                'impuestofactura' => $impuestofactura
                // Agrega más propiedades según tus necesidades
            ];
            //$entity->getCliente()->getNombre(), $entity->getFechaEmision()->format("d/m/Y"), $fechaAutorizacion, $entity->getValorTotal(), $entity->getEstado(), $entity->getCliente()->getCelular(),$entity->getCliente()->getCorreoElectronico(),$entity->getCliente()->getTipoIdentificacion(),$entity->getCliente()->getIdentificacion(),$entity->getCliente()->getDireccion(),$entity->getCliente()->getId(),$entity->getObservacion()];
        }
        $post_data = json_encode(['data' => $facturaArray]);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }
    
    /**
     * Lists all Factura entities.
     *
     * @Route("/facturas", name="all_factura")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function facturasAction() {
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
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        }
        $count = $em->getRepository('FactelBundle:Factura')->cantidadFacturas($idPtoEmision, $emisorId);
        
        $entities = $em->getRepository('FactelBundle:Factura')->findFacturas($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Factura')->findFacturas($sSearch, $iDisplayStart, 1000000, $idPtoEmision, $emisorId));
        }
        $facturaArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $fechaAutorizacion = "";
            $fechaAutorizacion = $entity->getFechaAutorizacion() != null ? $entity->getFechaAutorizacion()->format("d/m/Y H:i:s") : "";
            $facturaArray[$i] = [$entity->getId(), $entity->getEstablecimiento()->getCodigo() . "-" . $entity->getPtoEmision()->getCodigo() . "-" . $entity->getSecuencial(), $entity->getCliente()->getNombre(), $entity->getFechaEmision()->format("d/m/Y"), $fechaAutorizacion, $entity->getValorTotal(), $entity->getEstado(),$entity->getCliente()->getCelular(),
                $entity->getCliente()->getCorreoElectronico(),$entity->getCliente()->getTipoIdentificacion(),$entity->getCliente()->getIdentificacion(),$entity->getCliente()->getDireccion(),$entity->getCliente()->getId(),$entity->getObservacion()];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $facturaArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * @Route("/cargafacturaxmlmasiva", name="cargafacturaxmlmasiva")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function cargafacturaxmlmasivaAction() {
        
        $form = $this->createFacturaxmlmasivaForm();
        return array(
            'form' => $form->createView(),
        );
    }

    public function createFacturaxmlmasivaForm() {

        $builder = $this->createFormBuilder();
        $builder->setAction($this->generateUrl('factura-cargarxml-masiva'));
        $builder->setMethod('POST');

        $builder->add('xml_factura_masiva', 'file', [
            'label' => 'Subir XML MASIVO'
        ]);

        $builder->add('import', 'submit', array(
            'label' => 'Cargar',
            'attr' => array('class' => 'import'),
        ));
        return $builder->getForm();
    }

    /**
     *
     * @Route("/cargarxmlfacturamasiva", name="factura-cargarxml-masiva")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     */
    public function createFacturaxmlmasivaAction(Request $request) {
        $datosTabla = json_decode($request->request->get('datosTabla'), true);
        if($datosTabla == null){
            $form = $this->createFacturaxmlmasivaForm();
            //if ($request->isXmlHttpRequest()) {
                // Si es una solicitud AJAX, procesa el formulario y devuelve una respuesta JSON
                $form->handleRequest($request);
                if ($form->isSubmitted() && $form->isValid()) {
                    $zipfile = $form['xml_factura_masiva']->getData();
                    $xmlFiles = [];
                    if($zipfile != null){
                        $extension = $zipfile->getClientOriginalExtension();
                        if (strtolower($extension) != "zip") {
                            $mensaje = "Ha cargado un archivo con extension: " . $extension . ", debe cargar un archivo zip";
                            $tipo = 'error';
                        }else{
                            $filesystem = new Filesystem();
                            $zipPath = '/home/Facturacion/Empresas/zip/';
                            $zipPathfinal = $zipPath . $zipfile->getClientOriginalName();
                            if (!$filesystem->exists($zipPath)) {
                                $filesystem->mkdir($zipPath, 0777);
                                $zipFile->move($zipPath, $zipfile->getClientOriginalName());
                            }
                            $zipfile->move($zipPath, $zipfile->getClientOriginalName());
                            //leer archivo zip
                            $zip = new ZipArchive();
                            if ($zip->open($zipPathfinal) === true) {
                                //$zip->open($zipPath . 'archivo.zip');
                                $xmlFiles = [];
                                for ($i = 0; $i < $zip->numFiles; $i++) {
                                    $nombreArchivoXML = $zip->getNameIndex($i);
                                    if (pathinfo($nombreArchivoXML, PATHINFO_EXTENSION) === 'xml') {
                                        // Obtener el contenido del archivo XML
                                        $contenidoXML = $zip->getFromIndex($i);
                
                                        // Procesar el contenido del archivo XML (usando SimpleXMLElement, por ejemplo)
                                        $xml = new \SimpleXMLElement($contenidoXML);
                                        
                                        //dump($facturaBD,$xml,$datosTabla);die;
                                        $xmlFiles[] = ['estab' => strval($xml->infoTributaria->estab),'pto' => strval($xml->infoTributaria->ptoEmi), 'secuencial' => strval($xml->infoTributaria->secuencial)];
                                    }
                                }
                                // Cierra el objeto ZipArchive
                                if ($zip->close() === true) {
                                    //echo 'Archivo ZIP cerrado correctamente.';
                                    //dump($xmlFiles);die;
                                    /*return $this->render('FactelBundle:Factura:mostrardatos.html.twig', [
                                        'xmlFiles' => $xmlFiles,
                                    ]);*/
                                } else {
                                    //echo 'Error al cerrar el archivo ZIP: ' . $zip->getStatusString();
                                }
                            } else {
                                //echo 'Error al abrir el archivo ZIP.';
                            }   
                            $mensaje = 'archivo con contenido';
                            $tipo = 'exito';
                        }

                    }else{
                        $mensaje = 'No ah seleccionado ningun archivo';
                        $tipo = 'error';
                    }
                    // Realiza el procesamiento del formulario y devuelve una respuesta JSON
                    $arr = array(
                        "mensaje" => $mensaje,
                        "tipo" => $tipo,
                        "xmlFiles" => $xmlFiles
                    );
                    $post_data = json_encode($arr);
                    return new Response($post_data, 200, array('Content-Type' => 'application/json'));
                } else {
                    $mensaje = 'error';
                    $arr = array(
                        "mensaje" => $mensaje
                    );
                    $post_data = json_encode($arr);
                    return new Response($post_data, 200, array('Content-Type' => 'application/json'));
                }
            //}
        }else{
            $mensaje = '';
            $tipo = '';
            $nocreadas = 0;
            $creadas = 0;
            if ($request->isMethod('POST') && $request->files->has('archivo')) {
                // Obtiene el archivo adjunto
                $archivo = $request->files->get('archivo');
                $filesystem = new Filesystem();
                $zipPath = '/home/Facturacion/Empresas/zip/';
                $zipPathfinal = $zipPath . $archivo->getClientOriginalName();
                if (!$filesystem->exists($zipPath)) {
                    $filesystem->mkdir($zipPath, 0777);
                    $archivo->move($zipPath, $archivo->getClientOriginalName());
                }
                $archivo->move($zipPath, $archivo->getClientOriginalName());
                $zip = new ZipArchive();
                if ($zip->open($zipPathfinal) === true) {
                    //$zip->open($zipPath . 'archivo.zip');
                    $xmlFiles = [];
                    
                    for ($i = 0; $i < $zip->numFiles; $i++) {
                        $nombreArchivoXML = $zip->getNameIndex($i);
                        if (pathinfo($nombreArchivoXML, PATHINFO_EXTENSION) === 'xml') {
                            // Obtener el contenido del archivo XML
                            $contenidoXML = $zip->getFromIndex($i);                
                            // Procesar el contenido del archivo XML (usando SimpleXMLElement, por ejemplo)
                            $xml = new \SimpleXMLElement($contenidoXML);
                            $em = $this->getDoctrine()->getManager();
                            $facturaBD = $em->getRepository('FactelBundle:Factura')->findOneBy(array(
                                'claveAcceso' => $xml->infoTributaria->claveAcceso
                            ));
                            if($facturaBD == null){
                                $banderacrear = false;
                                $factura = new Factura();
                                $infoTributaria = $xml->infoTributaria;
                                $estab = $infoTributaria->estab;
                                $pto = $infoTributaria->ptoEmi;
                                $secuencial = $infoTributaria->secuencial;
                                foreach ($datosTabla as $dato) {
                                    if (
                                        $dato["estab"] == $estab &&
                                        $dato["pto"] == $pto &&
                                        $dato["secuencial"] == $secuencial
                                    ){
                                        // Si se encuentran los valores, imprimir el resultado
                                        //echo "El valor de inputselect es: " . ($dato["inputselect"] ? "true" : "false");
                                        if($dato["inputselect"]){
                                            $factura->setEstado("ANULADA");
                                        }else{
                                            $factura->setEstado("AUTORIZADO");
                                        }
                                        break; // Terminar el bucle una vez que se encuentre la coincidencia
                                    }else{
                                        $factura->setEstado("AUTORIZADO");
                                    }
                                }
                                $factura->setNumeroAutorizacion($infoTributaria->claveAcceso);
                                //$factura->setFechaAutorizacion(new \DateTime($fechaAutorizacion));
                                $factura->setAmbiente($infoTributaria->ambiente);
                                $factura->setTipoEmision($infoTributaria->tipoEmision);
                                $factura->setSecuencial($infoTributaria->secuencial);
                                if ($infoTributaria->ambiente == "1" || $infoTributaria->codDoc != "01") {
                                    $banderacrear = true;
                                }
                                $userId = $this->get("security.context")->gettoken()->getuser()->getId();
                                $user = $em->getRepository('FactelBundle:User')->find($userId);
                                /*if($user->getEmisor()->getRuc() != $infoTributaria->ruc){
                                    $this->get('session')->getFlashBag()->add(
                                        'notice', "El Emisor del xml no coincide con el del usuario actual, por lo tanto este comprobante no es de este emisor"
                                    );
                                    return $this->redirect($this->generateUrl('cargafacturaxml'));
                                }*/
                                /*if($user->getPtoEmision()->getCodigo() != $infoTributaria->ptoEmi and $user->getPtoEmision()->getEstablecimiento()->getCodigo() != $infoTributaria->estab){
                                    $this->get('session')->getFlashBag()->add(
                                        'notice', "El establecimiento y/o punto de emision del xml no coincide con el el usuario actual!"
                                    );
                                    return $this->redirect($this->generateUrl('cargafacturaxml'));
                                }*/
                                $factura->setClaveAcceso($infoTributaria->claveAcceso);
                                $factura->setPtoEmision($user->getPtoEmision());
                                $infoFactura = $xml->infoFactura;
                                foreach ($infoFactura->pagos->pago as $pagoxml) {
                                    $formapago = $pagoxml->formaPago;
                                    $plazopago = $pagoxml->plazo;
                                }
                                $factura->setEmisor($user->getEmisor());
                                $factura->setEstablecimiento($user->getPtoEmision()->getEstablecimiento());
                                $factura->setTotalSinImpuestos(floatval($infoFactura->totalSinImpuestos));
                                $factura->setTotalDescuento(floatval($infoFactura->totalDescuento));
                                $clienteBD = $em->getRepository('FactelBundle:Cliente')->findOneBy(array(
                                    'identificacion' => $infoFactura->identificacionComprador
                                ));
                                if ($clienteBD == null) {
                                    $cliente = new \FactelBundle\Entity\Cliente();
                                    $emisor = $this->get("security.context")->gettoken()->getuser()->getEmisor();
                                    $cliente->setNombre($infoFactura->razonSocialComprador);
                                    $cliente->setTipoIdentificacion($infoFactura->tipoIdentificacionComprador);
                                    $cliente->setIdentificacion($infoFactura->identificacionComprador);
                                    $cliente->setDireccion('Subido por xml');
                                    $cliente->setCelular('Subido por xml');
                                    $cliente->setCorreoElectronico('Subido por xml');
                                    $cliente->setEmisor($emisor);
                                    $em->persist($cliente);
                                    $em->flush();
                                    $factura->setCliente($cliente);
                                    /*$this->get('session')->getFlashBag()->add(
                                        'notice', "El proveedor no existe en la Base de datos, creelo e intentelo de nuevo"
                                    );
                                    return $this->redirect($this->generateUrl('compra-nueva'));*/
                                }else{
                                    $factura->setCliente($clienteBD);
                                }
                                $fechaModificada = str_replace("/", "-", $infoFactura->fechaEmision);
                                $factura->setFechaEmision(new \DateTime($fechaModificada));
                                $totalesImpuesto = $infoFactura->totalConImpuestos;
                                foreach ($totalesImpuesto->totalImpuesto as $totalImpuesto) {
                                    if ($totalImpuesto->codigo == "2" && ($totalImpuesto->codigoPorcentaje == "2" || $totalImpuesto->codigoPorcentaje == "4")) {
                                        $factura->setSubTotal12(floatval($totalImpuesto->baseImponible));
                                        $factura->setIva12(floatval($totalImpuesto->valor));
                                    } else if ($totalImpuesto->codigo == "2" && $totalImpuesto->codigoPorcentaje == "0") {
                                        $factura->setSubTotal0(floatval($totalImpuesto->baseImponible));
                                    } else if ($totalImpuesto->codigo == "3") {
                                        $factura->setValorICE(floatval($totalImpuesto->valor));
                                    }
                                }
                                $factura->setPropina(floatval($infoFactura->propina));
                                $factura->setValorTotal(floatval($infoFactura->importeTotal));
                                $detalles = $xml->detalles;
                                $subTotal12 = 0;
                                $iva12 = 0;
                                $subTotalSinImpuesto = 0;
                                $subTotal0 = 0;
                                $descuento = 0;
                                foreach ($detalles->detalle as $detalle) {
                                    $productoBD = $em->getRepository('FactelBundle:Producto')->findOneBy(array(
                                        'codigoPrincipal' => $detalle->codigoPrincipal
                                    ));
                                    if ($productoBD == null) {
                                        $impiva = $em->getRepository("FactelBundle:ImpuestoIVA")->find(2);
                                        $producto = new \FactelBundle\Entity\Producto();
                                        $emisor = $this->get("security.context")->gettoken()->getuser()->getEmisor();
                                        $producto->setNombre($infoFactura->razonSocialComprador);
                                        $producto->setImpuestoIVA($impiva);
                                        $producto->setCodigoPrincipal($detalle->codigoPrincipal);
                                        $producto->setCodigoAuxiliar($detalle->codigoPrincipal);
                                        $producto->setPrecioUnitario($detalle->precioUnitario);
                                        $producto->setEmisor($emisor);
                                        $em->persist($producto);
                                        $em->flush();
                                        $producto = $producto;
                                        /*$this->get('session')->getFlashBag()->add(
                                            'notice', "El proveedor no existe en la Base de datos, creelo e intentelo de nuevo"
                                        );
                                        return $this->redirect($this->generateUrl('compra-nueva'));*/
                                    }else{
                                        $producto = $productoBD;
                                    }
                                    $facturahasproducto = new FacturaHasProducto();
                                    $facturahasproducto->setFactura($factura);
                                    $facturahasproducto->setProducto($producto);
                                    $impuestoIva = $producto->getImpuestoIVA();
                                    $impuestoICE = $producto->getImpuestoICE();
                                    $impuestoIRBPNR = $producto->getImpuestoIRBPNR();
                                    $facturahasproducto->setCantidad(floatval($detalle->cantidad));
                                    $facturahasproducto->setNombre($detalle->descripcion);
                                    $facturahasproducto->setCodigoProducto($detalle->codigoPrincipal);
                                    $facturahasproducto->setPrecioUnitario($detalle->precioUnitario);
                                    $facturahasproducto->setDescuento($detalle->descuento);
                                    $impuestos = $detalle->impuestos;
                                    foreach ($impuestos->impuesto as $impuesto) {
                                            $codigoporcentaje = $impuesto->codigoPorcentaje;
                                            $tarifa = $impuesto->tarifa;
                    
                                            $impuestoentity = new Impuesto();
                                            $impuestoentity->setCodigo("2");
                                            $impuestoentity->setCodigoPorcentaje($codigoporcentaje);
                                            $baseImponible = floatval($detalle->cantidad) * floatval($detalle->precioUnitario) - floatval($detalle->descuento);
                                            $impuestoentity->setBaseImponible($baseImponible);
                                            if($tarifa == "12.0"){
                                                $impuestoentity->setTarifa("12.0");
                                                $impuestotarifa = "12.0";
                                            }else{
                                                $impuestoentity->setTarifa("0.0");
                                                $impuestotarifa = 0.0;
                                            }
                                            $impuestoentity->setValor(0.00);
                    
                                            if ($tarifa == "0") {
                                                $subTotal0 += $baseImponible;
                                            } else {
                                                $impuestoentity->setTarifa($impuestotarifa);
                                                $impuestoentity->setValor(round($baseImponible * $impuestotarifa / 100, 2));
                    
                                                $subTotal12 += $baseImponible;
                                                $iva12 += round($baseImponible * $impuestotarifa / 100, 2);
                                            }
                                    }
                                    $impuestoentity->setFacturaHasProducto($facturahasproducto);
                    
                                    $facturahasproducto->addImpuesto($impuestoentity);
                                    $subTotalSinImpuesto += $baseImponible;
                    
                                    $descuento += floatval($detalle->descuento);
                                    $facturahasproducto->setValorTotal($baseImponible);
                    
                                    $factura->addFacturasHasProducto($facturahasproducto);
                                }
                                $campAdicionalesentity = new CampoAdicional();
                                $infoadicional = $xml->infoAdicional;
                                $count = 0;
                                foreach ($infoadicional->campoAdicional as $campAdicionales) {
                                    $campAdicionalesentity->setFactura($factura);
                                    $campAdicionalesentity->setNombre($count);
                                    $campAdicionalesentity->setValor($campAdicionales);
                                    $factura->addComposAdic($campAdicionalesentity);
                                    $campAdicionalesentity = new CampoAdicional();
                                    $count++;
                                }
                                $importeTotal = floatval($subTotalSinImpuesto) + $iva12;
                                $factura->setTotalSinImpuestos($subTotalSinImpuesto);
                                $factura->setValorTotal($importeTotal);
                                $factura->setFormaPago($formapago);
                                $factura->setPlazo($plazopago);
                                $factura->setSubtotal12($subTotal12);
                                $factura->setSubtotal0($subTotal0);
                                $factura->setIva12($iva12);
                                $factura->setTotalDescuento($descuento);
                                $factura->setPropina(0);
                                $factura->setSubtotalNoIVA(0);
                                $factura->setSubtotalExentoIVA(0);
                                $factura->setValorICE(0);
                                $factura->setValorIRBPNR(0);
                                //dump($factura);die;
                                if($banderacrear == false){
                                    $em->persist($factura);
                                    $em->flush();
                                    if($factura->getEstado() == 'AUTORIZADO'){
                                        //$this->procesarAccionPDFXML($factura->getId());
                                    }
                                    $creadas++;
                                }else{
                                    $nocreadas++;
                                }
                            }else{
                                $nocreadas++;
                            }
                        }
                    }
                                
                    // Cierra el objeto ZipArchive
                    if ($zip->close() === true) {
                        //$nocreadas++;
                    } else {
                        //$nocreadas++;
                    }
                } else {
                    $nocreadas++;
                }
            }else{
                $mensaje = 'no contiene ningun archivo';
                $tipo = 'error';
            }
            $arr = array(
                "mensaje" => $mensaje,
                'tipo' => $tipo,
                'nocreadas' => $nocreadas,
                'creadas' => $creadas
            );
            $post_data = json_encode($arr);
            return new Response($post_data, 200, array('Content-Type' => 'application/json'));
        }

    }

    /**
     * @Route("/cargafacturaxml", name="cargafacturaxml")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function cargafacturaxmlAction() {
        
        $form = $this->createFacturaxmlForm();
        return array(
            'form' => $form->createView(),
        );
    }

    public function createFacturaxmlForm() {

        $builder = $this->createFormBuilder();
        $builder->setAction($this->generateUrl('factura-cargarxml'));
        $builder->setMethod('POST');

        $builder->add('xml_factura', 'file', [
            'label' => 'Subir XML de Factura'
        ]);

        $builder->add('import', 'submit', array(
            'label' => 'Cargar',
            'attr' => array('class' => 'import'),
        ));
        return $builder->getForm();
    }

    /**
     *
     * @Route("/cargarxmlfactura", name="factura-cargarxml")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     */
    public function createFacturaxmlAction(Request $request) {
        
        $form = $this->createFacturaxmlForm();
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form['xml_factura']->getData();
            $extension = $file->getClientOriginalExtension();
            /*$extension = $file->getClientOriginalExtension(); para ubuntu */
            if (strtolower($extension) != "xml") {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Ha cargado un archivo con extension: " . $extension . ", debe cargar un archivo xml"
                );
                return $this->redirect($this->generateUrl('cargafacturaxml'));
            }
            $xml = simplexml_load_file($file->getPathname(), 'SimpleXMLElement', LIBXML_NOCDATA);
            $factura = new Factura();
            $xmlestadodfeinitivo = $xml->estado;
            if ($xml->estado) {
                if ($xml->estado != "AUTORIZADO") {
                    $this->get('session')->getFlashBag()->add(
                            'notice', "Solo se pueden cargar facturas con estado AUTORIZADO"
                    );
                    return $this->redirect($this->generateUrl('cargafacturaxml'));
                }

                $factura->setNumeroAutorizacion($xml->numeroAutorizacion);
                $factura->setFechaAutorizacion(new \DateTime($xml->fechaAutorizacion));
                $xml = simplexml_load_string($xml->comprobante);
            }
            $infoTributaria = $xml->infoTributaria;
            
            $factura->setAmbiente($infoTributaria->ambiente);
            $factura->setTipoEmision($infoTributaria->tipoEmision);
            $factura->setSecuencial($infoTributaria->secuencial);
            if ($infoTributaria->ambiente == "1") {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo se pueden cargar facturas emitidas en ambiente PRODUCCION"
                );
                return $this->redirect($this->generateUrl('cargafacturaxml'));
            }
            if ($infoTributaria->codDoc != "01") {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo se pueden cargar XML correspondientes a Factura(codDoc=01)"
                );
                return $this->redirect($this->generateUrl('cargafacturaxml'));
            }
            $em = $this->getDoctrine()->getManager();
            $facturaBD = $em->getRepository('FactelBundle:Factura')->findOneBy(array(
                'claveAcceso' => $infoTributaria->claveAcceso
            ));
            if ($facturaBD != null) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Ya se encuentra cargada una factura de venta con la misma clave de acceso"
                );
                return $this->redirect($this->generateUrl('cargafacturaxml'));
            }
            $userId = $this->get("security.context")->gettoken()->getuser()->getId();
            $user = $em->getRepository('FactelBundle:User')->find($userId);
            /*if($user->getEmisor()->getRuc() != $infoTributaria->ruc){
                $this->get('session')->getFlashBag()->add(
                    'notice', "El Emisor del xml no coincide con el del usuario actual, por lo tanto este comprobante no es de este emisor"
                );
                return $this->redirect($this->generateUrl('cargafacturaxml'));
            }*/
            /*if($user->getPtoEmision()->getCodigo() != $infoTributaria->ptoEmi and $user->getPtoEmision()->getEstablecimiento()->getCodigo() != $infoTributaria->estab){
                $this->get('session')->getFlashBag()->add(
                    'notice', "El establecimiento y/o punto de emision del xml no coincide con el el usuario actual!"
                );
                return $this->redirect($this->generateUrl('cargafacturaxml'));
            }*/
            $factura->setClaveAcceso($infoTributaria->claveAcceso);
            if ($factura->getNumeroAutorizacion() == null) {
                $factura->setNumeroAutorizacion($infoTributaria->claveAcceso);
            }
            $factura->setPtoEmision($user->getPtoEmision());
            //$factura->setNumeroFactura($infoTributaria->estab . "-" . $infoTributaria->ptoEmi . "-" . $infoTributaria->secuencial);
            //$factura->setIdentificacionProveedor($infoTributaria->ruc);
            //$factura->setRazonSocialProveedor($infoTributaria->razonSocial);
            //$factura->setNombreComercialProveedor($infoTributaria->nombreComercial);
            //$factura->setDireccionMatrizProveedor($infoTributaria->dirMatriz);
            
            $infoFactura = $xml->infoFactura;
            //$factura->setDireccionEstabProveedor($infoFactura->dirEstablecimiento);
            foreach ($infoFactura->pagos->pago as $pagoxml) {
                $formapago = $pagoxml->formaPago;
                $plazopago = $pagoxml->plazo;
            }
            $factura->setEmisor($user->getEmisor());
            $factura->setEstablecimiento($user->getPtoEmision()->getEstablecimiento());
            $factura->setTotalSinImpuestos(floatval($infoFactura->totalSinImpuestos));
            $factura->setTotalDescuento(floatval($infoFactura->totalDescuento));
            $factura->setEstado($xmlestadodfeinitivo);
            //validar que el usuario exista en la base de datos tabla proveedores
            //dump($xml);die;
            $em = $this->getDoctrine()->getManager();
            $clienteBD = $em->getRepository('FactelBundle:Cliente')->findOneBy(array(
                'identificacion' => $infoFactura->identificacionComprador
            ));
            
            //dump('hola pa saber el proveedor', $proveedorBD);die;
            if ($clienteBD == null) {
                $cliente = new \FactelBundle\Entity\Cliente();
                $emisor = $this->get("security.context")->gettoken()->getuser()->getEmisor();
                $cliente->setNombre($infoFactura->razonSocialComprador);
                $cliente->setTipoIdentificacion($infoFactura->tipoIdentificacionComprador);
                $cliente->setIdentificacion($infoFactura->identificacionComprador);
                $cliente->setDireccion('Subido por xml');
                $cliente->setCelular('Subido por xml');
                $cliente->setCorreoElectronico('Subido por xml');
                $cliente->setEmisor($emisor);
                $em->persist($cliente);
                $em->flush();
                $factura->setCliente($cliente);
                /*$this->get('session')->getFlashBag()->add(
                    'notice', "El proveedor no existe en la Base de datos, creelo e intentelo de nuevo"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));*/
            }else{
                $factura->setCliente($clienteBD);
            }
            //dump('no esta entrando',$cliente);die;
            
            $fechaModificada = str_replace("/", "-", $infoFactura->fechaEmision);

            $factura->setFechaEmision(new \DateTime($fechaModificada));
            $totalesImpuesto = $infoFactura->totalConImpuestos;
            foreach ($totalesImpuesto->totalImpuesto as $totalImpuesto) {
                if ($totalImpuesto->codigo == "2" && ($totalImpuesto->codigoPorcentaje == "2" || $totalImpuesto->codigoPorcentaje == "4")) {
                    $factura->setSubTotal12(floatval($totalImpuesto->baseImponible));
                    $factura->setIva12(floatval($totalImpuesto->valor));
                } else if ($totalImpuesto->codigo == "2" && $totalImpuesto->codigoPorcentaje == "0") {
                    $factura->setSubTotal0(floatval($totalImpuesto->baseImponible));
                } else if ($totalImpuesto->codigo == "3") {
                    $factura->setValorICE(floatval($totalImpuesto->valor));
                }
            }
            $factura->setPropina(floatval($infoFactura->propina));
            $factura->setValorTotal(floatval($infoFactura->importeTotal));
            $detalles = $xml->detalles;
            $subTotal12 = 0;
            $iva12 = 0;
            $subTotalSinImpuesto = 0;
            $subTotal0 = 0;
            $descuento = 0;
            foreach ($detalles->detalle as $detalle) {
                $productoBD = $em->getRepository('FactelBundle:Producto')->findOneBy(array(
                    'codigoPrincipal' => $detalle->codigoPrincipal
                ));
                if ($productoBD == null) {
                    $impiva = $em->getRepository("FactelBundle:ImpuestoIVA")->find(2);
                    $producto = new \FactelBundle\Entity\Producto();
                    $emisor = $this->get("security.context")->gettoken()->getuser()->getEmisor();
                    $producto->setNombre($infoFactura->razonSocialComprador);
                    $producto->setImpuestoIVA($impiva);
                    $producto->setCodigoPrincipal($detalle->codigoPrincipal);
                    $producto->setCodigoAuxiliar($detalle->codigoPrincipal);
                    $producto->setPrecioUnitario($detalle->precioUnitario);
                    $producto->setEmisor($emisor);
                    $producto->setStock(1000);
                    $em->persist($producto);
                    $em->flush();
                    $producto = $producto;
                    /*$this->get('session')->getFlashBag()->add(
                        'notice', "El proveedor no existe en la Base de datos, creelo e intentelo de nuevo"
                    );
                    return $this->redirect($this->generateUrl('compra-nueva'));*/
                }else{
                    $producto = $productoBD;
                }
                $facturahasproducto = new FacturaHasProducto();
                $facturahasproducto->setFactura($factura);
                $facturahasproducto->setProducto($producto);
                $impuestoIva = $producto->getImpuestoIVA();
                $impuestoICE = $producto->getImpuestoICE();
                $impuestoIRBPNR = $producto->getImpuestoIRBPNR();
                $facturahasproducto->setCantidad(floatval($detalle->cantidad));
                $facturahasproducto->setNombre($detalle->descripcion);
                $facturahasproducto->setCodigoProducto($detalle->codigoPrincipal);
                $facturahasproducto->setPrecioUnitario($detalle->precioUnitario);
                $facturahasproducto->setDescuento($detalle->descuento);
                $impuestos = $detalle->impuestos;
                foreach ($impuestos->impuesto as $impuesto) {
                        $codigoporcentaje = $impuesto->codigoPorcentaje;
                        $tarifa = $impuesto->tarifa;

                        $impuestoentity = new Impuesto();
                        $impuestoentity->setCodigo("2");
                        $impuestoentity->setCodigoPorcentaje($codigoporcentaje);
                        $baseImponible = floatval($detalle->cantidad) * floatval($detalle->precioUnitario) - floatval($detalle->descuento);
                        $impuestoentity->setBaseImponible($baseImponible);
                        if($tarifa == "12.0"){
                            $impuestoentity->setTarifa("12.0");
                            $impuestotarifa = "12.0";
                        }else{
                            $impuestoentity->setTarifa("0.0");
                            $impuestotarifa = 0.0;
                        }
                        $impuestoentity->setValor(0.00);

                        if ($tarifa == "0") {
                            $subTotal0 += $baseImponible;
                        } else {
                            $impuestoentity->setTarifa($impuestotarifa);
                            $impuestoentity->setValor(round($baseImponible * $impuestotarifa / 100, 2));

                            $subTotal12 += $baseImponible;
                            $iva12 += round($baseImponible * $impuestotarifa / 100, 2);
                        }
                }
                $impuestoentity->setFacturaHasProducto($facturahasproducto);

                $facturahasproducto->addImpuesto($impuestoentity);
                $subTotalSinImpuesto += $baseImponible;

                $descuento += floatval($detalle->descuento);
                $facturahasproducto->setValorTotal($baseImponible);

                $factura->addFacturasHasProducto($facturahasproducto);
            }
            $campAdicionalesentity = new CampoAdicional();
            
            $infoadicional = $xml->infoAdicional;
            $count = 0;
            foreach ($infoadicional->campoAdicional as $campAdicionales) {
                $campAdicionalesentity->setFactura($factura);
                $campAdicionalesentity->setNombre($count);
                $campAdicionalesentity->setValor($campAdicionales);
                $factura->addComposAdic($campAdicionalesentity);
                $campAdicionalesentity = new CampoAdicional();
                $count++;
            }
            $importeTotal = floatval($subTotalSinImpuesto) + $iva12;
            $factura->setTotalSinImpuestos($subTotalSinImpuesto);
            $factura->setValorTotal($importeTotal);
            $factura->setFormaPago($formapago);
            $factura->setPlazo($plazopago);
            $factura->setSubtotal12($subTotal12);
            $factura->setSubtotal0($subTotal0);
            $factura->setIva12($iva12);
            $factura->setTotalDescuento($descuento);
            $factura->setPropina(0);
            $factura->setSubtotalNoIVA(0);
            $factura->setSubtotalExentoIVA(0);
            $factura->setValorICE(0);
            $factura->setValorIRBPNR(0);
            $em->persist($factura);
            $em->flush();
            $this->procesarAccionPDFXML($factura->getId());
            return $this->redirect($this->generateUrl('factura_show', array('id' => $factura->getId())));
        }

        return $this->redirect($this->generateUrl('compra-nueva'));
    }

        /**
     * Creates a new Factura entity.
     *
     * @Route("/ticket/{id}", name="generar_ticket")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     */
   public function ticketAccion($id = null)
{
    $pdfOptions = new Options();
    $pdfOptions->set('defaultFont', 'Arial');

    $dompdf = new Dompdf($pdfOptions);

    $em = $this->getDoctrine()->getManager();

    $entity = $em->getRepository('FactelBundle:Factura')->findFacturaById($id);

    if (!$entity) {
        throw $this->createNotFoundException('Unable to find Factura entity.');
    }

    // ===============================
    // SUBTOTALS DESDE JSON (CLAVE)
    // ===============================
    $subtotals = json_decode($entity->getSubtotaljson(), true);
    $ivajson   = json_decode($entity->getIvajson(), true);

    if (!$subtotals) {
        $subtotals = ['15'=>0, '5'=>0, '0'=>0];
    }

    if (!$ivajson) {
        $ivajson = ['15'=>0, '5'=>0, '0'=>0];
    }

    $iva15 = $ivajson['15'] ?? 0;
    $iva5  = $ivajson['5'] ?? 0;

    // ===============================
    // RENDER
    // ===============================
    $html = $this->renderView('FactelBundle:Factura:ticket.html.twig', [
        'entity' => $entity,
        'subtotals' => $subtotals,
        'iva15' => $iva15,
        'iva5' => $iva5
    ]);

    $dompdf->loadHtml($html);

    $customPaper = array(0,0,267.00,450.80);
    $dompdf->setPaper($customPaper, 'portrait');

    $dompdf->render();

    $dompdf->stream("mypdf.pdf", [
        "Attachment" => false
    ]);
}

        /**
     * Creates a new Factura entity.
     *
     * @Route("/ticket_cuentasxpagar/{id}", name="generar_ticket_cuentasxpagar")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function ticketcuentasxpagarAccion($id = null) {
        //$em = $this->getDoctrine()->getManager();
        //$entity = $em->getRepository('FactelBundle:Factura')->find($id);
        // Configure Dompdf según sus necesidades
        
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');

        // Crea una instancia de Dompdf con nuestras opciones
        
        $dompdf = new Dompdf($pdfOptions);

        // Recupere el HTML generado en nuestro archivo twig
        
        $em = $this->getDoctrine()->getManager();
        
        $entity = $em->getRepository('FactelBundle:PagosFactura')->findPagosFacturaByIdcuentasxpagar($id);
        
        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Pagos Pagos Factura entity.');
        }
        $fechavence = $entity[0]->getFechavence();
        $banderaFechafinal = false;
        $diasFaltantes = 'sin asignar';
        if($fechavence != ''){
            // Fecha actual
            $fechaActual = new \DateTime();
            // Fecha final a la que quieres llegar (por ejemplo, 31 de diciembre de 2024)
            //$fechaFinal = new \DateTime($fechavence);
            $fechaFinal = $fechavence;
            // Calcular la diferencia entre las dos fechas
            //si fecha actual es menor que fecha final quiere decir que el plan esta vigente de lo contrario es vencido
            if($fechaActual < $fechaFinal){
                //dump('plan vigente');die;
                $banderaFechafinal = true;
            }else{
                //dump('plan vencido');die;
                $banderaFechafinal = false;
            }
            $diferencia = $fechaActual->diff($fechaFinal);
            // Obtener el número de días que faltan
            $diasFaltantes = $diferencia->days;
        }

        $html = $this->renderView('FactelBundle:Factura:ticketcuentasxpagar.html.twig', [
            'title' => "Welcome to our PDF Test",
            'entity' => $entity[0],
            'banderaFechafinal' => $banderaFechafinal,
            'diasfaltanes' => $diasFaltantes
        ]);

        // Cargar HTML en Dompdf
        $dompdf->loadHtml($html);
        $customPaper = array(0,0,267.00,383.80);
        // (Opcional) Configure el tamaño del papel y la orientación 'vertical' o 'vertical'
        $dompdf->setPaper($customPaper, 'portrait');

        // Renderiza el HTML como PDF
        $dompdf->render();

        // Envíe el PDF generado al navegador (vista en línea)
        $dompdf->stream("mypdf.pdf", [
            "Attachment" => false
        ]);
    }

    /**
     * Creates a new Factura entity.
     *
     * @Route("/ticket_cuentasxpagarpagostotales", name="generar_ticket_cuentasxpagarpagostotales")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function ticketcuentasxpagarpagostotalesAccion($id = null) {
        //$em = $this->getDoctrine()->getManager();
        //$entity = $em->getRepository('FactelBundle:Factura')->find($id);
        // Configure Dompdf según sus necesidades
        $selectedItems = $_GET['selectedItems'];
        $sumatotal = 0;
        
        $facturas = json_decode($selectedItems);
        foreach ($facturas as $fac) {
            $cliente = $fac->cliente;
            $fecha = $fac->fecha;
            $sumatotal = $sumatotal + $fac->saldo;
        }
        $em = $this->getDoctrine()->getManager();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        if ($ptoEmision != null && count($ptoEmision) > 0) {
            $establecimiento = $ptoEmision[0]->getEstablecimiento();
            $emisor = $establecimiento->getEmisor();
        }
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');

        // Crea una instancia de Dompdf con nuestras opciones
        
        $dompdf = new Dompdf($pdfOptions);

        // Recupere el HTML generado en nuestro archivo twig
        
        $em = $this->getDoctrine()->getManager();


        $html = $this->renderView('FactelBundle:Factura:ticketcuentasxpagartotales.html.twig', [
            'title' => "Welcome to our PDF Test",
            'selectedItems' => $facturas,
            "sumatotal" => $sumatotal,
            'emisor' => $cliente,
            'fecha' => $fecha,
        ]);

        // Cargar HTML en Dompdf
        $dompdf->loadHtml($html);
        $customPaper = array(0,0,267.00,383.80);
        // (Opcional) Configure el tamaño del papel y la orientación 'vertical' o 'vertical'
        $dompdf->setPaper($customPaper, 'portrait');

        // Renderiza el HTML como PDF
        $dompdf->render();

        // Envíe el PDF generado al navegador (vista en línea)
        $dompdf->stream("mypdf.pdf", [
            "Attachment" => false
        ]);
    }

    /**
     *
     * @Route("/cargar", name="factura_create_masivo")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     */
    public function createFacturaMasivaAction(Request $request) {
        $form = $this->createFacturaMasivaForm();
        $form->handleRequest($request);
        $em = $this->getDoctrine()->getManager();
        $user = $this->get("security.context")->gettoken()->getuser();
        $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($user->getId());
        if (!$idPtoEmision) {
            $this->get('session')->getFlashBag()->add(
                    'notice', "El usuario debe tener un Punto Emision asignado"
            );
            return $this->redirect($this->generateUrl('facturas_load'));
        }
        if ($form->isValid()) {

            $newFile = $form['Facturas']->getData();
            date_default_timezone_set("America/Guayaquil");
            $fecha = date("dmYHis");
            $fileName = "FacturaAutomatica-" . $fecha . ".xls";
            $newFile->move($this->getUploadRootDir(), $fileName);
            $carga = new CargaArchivo();
            $carga->setEstado("CARGADO");
            $carga->setType("FACTURA");
            $carga->setEmisor($user->getEmisor());
            $carga->setDirArchivo($fileName);
            $em->persist($carga);
            $em->flush();
        }

        return $this->redirect($this->generateUrl('facturas_load'));
    }

    /**
     *
     * @Route("/procesar-masivo-auto/{id}", name="factura_procesar_masivo_auto")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     */
    public function cambiarProcesarFacturaMasivaAutoAction($id) {
        $em = $this->getDoctrine()->getManager();
        $archivo = $em->getRepository('FactelBundle:CargaArchivo')->find($id);
        $archivo->setProcesoAutomatico(!$archivo->getProcesoAutomatico());
        if ($archivo->getEstado() == "CARGADO") {
            $em->persist($archivo);
            $em->flush();
        } else {
            $this->get('session')->getFlashBag()->add(
                    'notice', "Solo se puede cambiar el proceso automatico de los archivos con estado CARGADO"
            );
        }
        return $this->redirect($this->generateUrl('facturas_load'));
    }

    /**
     *
     * @Route("/procesar-masivo/{id}", name="factura_procesar_masivo")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     */
    public function procesarFacturaMasivaAction($id) {
        $em = $this->getDoctrine()->getManager();
        $emisor = new \FactelBundle\Entity\Emisor();
        $archivo = $em->getRepository('FactelBundle:CargaArchivo')->find($id);
        if ($archivo) {
            if ($archivo->getEstado() == "PROCESADO") {
                $this->get('session')->getFlashBag()->add(
                        'notice', "El archivo de carga de factura ya fue procesado anteriormente"
                );
                return $this->redirect($this->generateUrl('facturas_load'));
            }
            if ($archivo->getEstado() == "EN PROCESO") {
                $this->get('session')->getFlashBag()->add(
                        'notice', "El archivo se encuentra actualmente en proceso"
                );
                return $this->redirect($this->generateUrl('facturas_load'));
            }
        } else {
            $this->get('session')->getFlashBag()->add(
                    'notice', "No existe el archivo solicitado"
            );
            return $this->redirect($this->generateUrl('facturas_load'));
        }

        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($archivo->getCreatedBy()->getId());
        $establecimiento = $ptoEmision[0]->getEstablecimiento();
        $emisor = $establecimiento->getEmisor();

        if ($emisor != $archivo->getCreatedBy()->getEmisor()) {
            $this->get('session')->getFlashBag()->add(
                    'notice', "Solo puede procesar los archivos cargados por su emisor"
            );
            return $this->redirect($this->generateUrl('facturas_load'));
        }
        try {
            $data = new Spreadsheet_Excel_Reader();
            $data->setOutputEncoding('UTF-8');
            $data->Spreadsheet_Excel_Reader();

            $productoCreado = 0;
            $productoActualizado = 0;

            $data->read($this->getUploadRootDir() . '/' . $archivo->getDirArchivo());
            date_default_timezone_set("America/Guayaquil");
            $archivo->setInicioProcesamiento(new \DateTime());
            $archivo->setEstado("EN PROCESO");
            $em->persist($archivo);
            $em->flush();
            $existError = false;
            for ($i = 2; $i <= $data->sheets[0]['numRows']; $i++) {
                if (isset($data->sheets[0]['cells'][$i][1]) && isset($data->sheets[0]['cells'][$i][2]) && isset($data->sheets[0]['cells'][$i][3]) && isset($data->sheets[0]['cells'][$i][4]) && isset($data->sheets[0]['cells'][$i][5]) && isset($data->sheets[0]['cells'][$i][6]) && isset($data->sheets[0]['cells'][$i][7]) && isset($data->sheets[0]['cells'][$i][8])) {
                    $idFactura = "";
                    try {
                        $idFactura = $data->sheets[0]['cells'][$i][1];
                        $codigoPrincipal = $data->sheets[0]['cells'][$i][3];
                        $entity = new Factura();
                        date_default_timezone_set("America/Guayaquil");
                        $fechaEmision = date("d/m/Y");
                        $entity->setEstado("CREADA");
                        $entity->setAmbiente($emisor->getAmbiente());
                        $entity->setTipoEmision($emisor->getTipoEmision());
                        $secuencial = $ptoEmision[0]->getSecuencialFactura();
                        while (strlen($secuencial) < 9) {
                            $secuencial = "0" . $secuencial;
                        }
                        $entity->setSecuencial($secuencial);
                        $entity->setClaveAcceso($this->claveAcceso($entity, $emisor, $establecimiento, $ptoEmision[0], $fechaEmision));
                        $fechaModificada = str_replace("/", "-", $fechaEmision);
                        $fecha = new \DateTime($fechaModificada);
                        $entity->setFechaEmision($fecha);
                        $identificacion = utf8_encode($data->sheets[0]['cells'][$i][7]);
                        $cliente = $em->getRepository('FactelBundle:Cliente')->findOneBy(array("identificacion" => $identificacion, "emisor" => $emisor->getId()));
                        if ($cliente == null) {
                            $cliente = new \FactelBundle\Entity\Cliente();
                            $cliente->setEmisor($emisor);
                        }

                        $cliente->setNombre(utf8_encode($data->sheets[0]['cells'][$i][8]));
                        $cliente->setTipoIdentificacion(utf8_encode($data->sheets[0]['cells'][$i][6]));
                        $cliente->setIdentificacion($identificacion);
                        if (isset($data->sheets[0]['cells'][$i][9])) {
                            $cliente->setCorreoElectronico(utf8_encode($data->sheets[0]['cells'][$i][9]));
                        }
                        $em->persist($cliente);
                        $em->flush();

                        $entity->setCliente($cliente);
                        $entity->setEmisor($emisor);
                        $entity->setEstablecimiento($establecimiento);
                        $entity->setPtoEmision($ptoEmision[0]);

                        if (isset($data->sheets[0]['cells'][$i][11])) {
                            $entity->setObservacion(utf8_encode($data->sheets[0]['cells'][$i][11]));
                        }
                        $subTotalSinImpuesto = 0;
                        $subTotal12 = 0;
                        $subTotal0 = 0;
                        $subTotaNoObjeto = 0;
                        $subTotaExento = 0;
                        $descuento = 0;
                        $ice = 0;
                        $irbpnr = 0;
                        $iva12 = 0;
                        $propina = 0;
                        $valorTotal = 0;
                        $entity->setFormaPago($data->sheets[0]['cells'][$i][2]);
                        if (isset($data->sheets[0]['cells'][$i][10])) {
                            $entity->setPlazo($data->sheets[0]['cells'][$i][10]);
                        }

                        $pos = 0;
                        $productosId = array();
                        $cantidadArray = array();
                        $descuentoArray = array();
                        $error = false;
                        while (true && isset($data->sheets[0]['cells'][$i][1])) {
                            if (isset($data->sheets[0]['cells'][$i][3]) && isset($data->sheets[0]['cells'][$i][4]) && isset($data->sheets[0]['cells'][$i][5])) {
                                if ($idFactura == $data->sheets[0]['cells'][$i][1]) {
                                    $codPorducto = utf8_encode($data->sheets[0]['cells'][$i][3]);
                                    $productosId[$pos++] = $codPorducto;
                                    $cantidadArray[$codPorducto] = $data->sheets[0]['cells'][$i][4];
                                    $descuentoArray[$codPorducto] = $data->sheets[0]['cells'][$i][5];
                                    $i++;
                                } else {
                                    break;
                                }
                            } else {
                                $error = true;
                                break;
                            }
                        }
                        if ($error) {
                            break;
                        } else {
                            $i--;
                        }
                        $productos = array();
                        foreach ($productosId as $productoId) {
                            $producto = $em->getRepository('FactelBundle:Producto')->findBy(array("codigoPrincipal" => $productoId, "emisor" => $emisor));
                            if (count($producto) == 0) {
                                throw $this->createNotFoundException("El codigo principal " . $productoId . "  no se encuentra en el listado de productos, primeramente debe crear los productos en el sistema");
                            }
                            $productos[] = $producto[0];
                        }
                        $valorTotalSubsidio = 0.0;
                        $valorTotalSubsidioSinIva = 0.0;
                        foreach ($productos as $producto) {
                            
                        $stock = $producto->getStock();
                            if ($stock <= 0) {
                                $this->get('session')->getFlashBag()->add(
                                        'notice', "Los productos solicitados para esta factura no tienen stock"
                                );
                                return $this->redirect($this->generateUrl('factura_new', array()));
                            }
                            $subsidio = 0.0;
                            $facturaHasProducto = new FacturaHasProducto();
                            $idProducto = $producto->getCodigoPrincipal();
                            $facturaHasProducto->setProducto($producto);
                            $impuestoIva = $producto->getImpuestoIVA();
                            $baseImponible = 0;
                            if ($producto->getTieneSubsidio()) {
                                $subsidio = ($producto->getPrecioSinSubsidio() - floatval($producto->getPrecioUnitario())) * floatval($cantidadArray[$idProducto]);
                                $valorTotalSubsidioSinIva += $subsidio;
                            }
                            if ($impuestoIva != null) {
                                $impuesto = new Impuesto();
                                $impuesto->setCodigo("2");
                                $impuesto->setCodigoPorcentaje($impuestoIva->getCodigoPorcentaje());
                                $baseImponible = floatval($cantidadArray[$idProducto]) * floatval($producto->getPrecioUnitario()) - floatval($descuentoArray[$idProducto]);
                                $impuesto->setBaseImponible($baseImponible);

                                $impuesto->setTarifa("0");
                                $impuesto->setValor(0.00);

                                if ($impuestoIva->getCodigoPorcentaje() == "0") {
                                    $subTotal0 += $baseImponible;
                                } else if ($impuestoIva->getCodigoPorcentaje() == "6") {
                                    $subTotaNoObjeto += $baseImponible;
                                } else if ($impuestoIva->getCodigoPorcentaje() == "7") {
                                    $subTotaExento += $baseImponible;
                                } else {
                                    $impuesto->setTarifa($impuestoIva->getTarifa());
                                    $impuesto->setValor(round($baseImponible * $impuestoIva->getTarifa() / 100, 2));

                                    $subTotal12 += $baseImponible;
                                    $tarifaIva = $impuestoIva->getTarifa();
                                    if ($subsidio > 0) {
                                        $subsidio = ($subsidio * $impuestoIva->getTarifa() / 100) + $subsidio;
                                    }
                                }

                                $impuesto->setFacturaHasProducto($facturaHasProducto);

                                $facturaHasProducto->addImpuesto($impuesto);
                                $subTotalSinImpuesto += $baseImponible;
                                $valorTotalSubsidio += $subsidio;
                            }

                            $descuento += floatval($descuentoArray[$idProducto]);

                            $facturaHasProducto->setCantidad($cantidadArray[$idProducto]);
                            $facturaHasProducto->setPrecioUnitario($producto->getPrecioUnitario());
                            $facturaHasProducto->setDescuento($descuentoArray[$idProducto]);
                            $facturaHasProducto->setValorTotal($baseImponible);
                            $facturaHasProducto->setNombre($producto->getNombre());
                            $facturaHasProducto->setCodigoProducto($producto->getCodigoPrincipal());
                            $facturaHasProducto->setFactura($entity);
                            if ($subsidio > 0) {
                                $facturaHasProducto->setPrecioSinSubsidio($producto->getPrecioSinSubsidio());
                            }
                            $entity->addFacturasHasProducto($facturaHasProducto);
                        }
                        if (isset($tarifaIva)) {
                            $iva12 = round($subTotal12 * $tarifaIva / 100, 2);
                        }

                        $entity->setTotalSinImpuestos($subTotalSinImpuesto);
                        $entity->setSubtotal12($subTotal12);
                        $entity->setSubtotal0($subTotal0);
                        $entity->setSubtotalNoIVA($subTotaNoObjeto);
                        $entity->setSubtotalExentoIVA($subTotaExento);
                        $entity->setValorICE($ice);
                        $entity->setValorIRBPNR($irbpnr);
                        $entity->setIva12($iva12);
                        $entity->setTotalDescuento($descuento);
                        $entity->setPropina(0);
                        $importeTotal = floatval($subTotalSinImpuesto) + floatval($ice) + floatval($irbpnr) + $iva12;
                        $entity->setValorTotal($importeTotal);

                        if ($valorTotalSubsidio > 0) {
                            $valorTotalSubsidio = round($valorTotalSubsidio, 2);
                            $valorTotalSinSubsidio = round($importeTotal + $valorTotalSubsidio, 2);
                            $entity->setTotalSubsidio($valorTotalSubsidio);
                            $entity->setTotalSinSubsidio($valorTotalSinSubsidio);
                            $entity->setTotalSubsidioSinIva($valorTotalSubsidioSinIva);
                        } else {
                            $entity->setTotalSubsidio(0.00);
                            $entity->setTotalSinSubsidio(0.00);
                            $entity->setTotalSubsidioSinIva(0.00);
                        }


                        $entity->setCargaAutomatica(false);
                        $entity->setIdFacturaCarga($idFactura);
                        $em->persist($entity);
                        $em->flush();

                        $ptoEmision[0]->setSecuencialFactura($ptoEmision[0]->getSecuencialFactura() + 1);
                        $em->persist($ptoEmision[0]);
                        $em->flush();
                    } catch (\Exception $e) {
                        $error = new CargaError();
                        $error->setMessage("ID Factura: " . $idFactura . " Error: " . $e->getMessage());
                        $error->setCargaArchivo($archivo);
                        $em->persist($error);
                        $em->flush();
                        $existError = true;
                    }
//$this->funtionCrearXmlPDF($entity->getId());
                }
            }
            $archivo->setfinProcesamiento(new \DateTime());
            $archivo->setEstado("PROCESADO");
            $em->persist($archivo);
            $em->flush();
            if ($existError) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Archivo procesado con errores, favor dar click en el icono(ojo) color rojo para mas detalles"
                );
            } else {
                $this->get('session')->getFlashBag()->add(
                        'confirm', "Archivo procesado correctamente"
                );
            }
        } catch (\Exception $e) {
            $error = new CargaError();
            $error->setMessage("Ha ocurrido un error procesando el archivo. Error: " . $e->getMessage());
            $error->setCargaArchivo($archivo);
            $em->persist($error);

            $archivo->setEstado("ERROR PROCESANDO");
            $em->persist($archivo);
            $em->flush();

            $this->get('session')->getFlashBag()->add(
                    'notice', "Ha ocurrido un error procesando el archivo, favor dar click en el icono(ojo) color rojo para mas detalles"
            );
        }
        return $this->redirect($this->generateUrl('facturas_load'));
    }

      /**
     * Creates a new Factura entity.
     *
     * @Route("/colnar/{id}", name="factura_clonar")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function clonarAccion($id) {
        $em = $this->getDoctrine()->getManager();
        $factura = new Factura();
        $entity = new Factura();
        $factura = $em->getRepository('FactelBundle:Factura')->findFacturaById($id);
        if (!$factura) {
            throw $this->createNotFoundException('No existe la factura con ID = ' + $id);
        }
        $fechaEmision = date("d/m/Y");
        $entity->setEstado("CREADA");
        $entity->setAmbiente($factura->getAmbiente());
        $entity->setTipoEmision($factura->getTipoEmision());
        $secuencial = $factura->getPtoEmision()->getSecuencialFactura();
        while (strlen($secuencial) < 9) {
            $secuencial = "0" . $secuencial;
        }
        $entity->setSecuencial($secuencial);
        $entity->setClaveAcceso($this->claveAcceso($entity, $factura->getEmisor(), $factura->getEstablecimiento(), $factura->getPtoEmision(), $fechaEmision));
        $entity->setObservacion($factura->getObservacion());
        $fechaModificada = str_replace("/", "-", $fechaEmision);
        $fecha = new \DateTime($fechaModificada);
        $entity->setFechaEmision($fecha);

        $entity->setCliente($factura->getCliente());
        $entity->setEmisor($factura->getEmisor());
        $entity->setEstablecimiento($factura->getEstablecimiento());
        $entity->setPtoEmision($factura->getPtoEmision());
        $entity->setTotalSinSubsidio($factura->getTotalSinSubsidio());
        $entity->setTotalSubsidio($factura->getTotalSubsidio());
        $entity->setTotalSubsidioSinIva($factura->getTotalSubsidioSinIva());
        foreach ($factura->getFacturasHasProducto() as $factProducto) {
            $facturaHasProducto = new FacturaHasProducto();
            $producto = $factProducto->getProducto();
            $facturaHasProducto->setProducto($producto);
            $impuestoIva = $producto->getImpuestoIVA();
            $impuestoICE = $producto->getImpuestoICE();

            foreach ($factProducto->getImpuestos() as $factImpuesto) {
                $impuesto = new Impuesto();
                $impuesto->setCodigo($factImpuesto->getCodigo());
                $impuesto->setCodigoPorcentaje($factImpuesto->getCodigoPorcentaje());
                $impuesto->setBaseImponible($factImpuesto->getBaseImponible());
                $impuesto->setTarifa($factImpuesto->getTarifa());
                $impuesto->setValor($factImpuesto->getValor());
                $impuesto->setFacturaHasProducto($facturaHasProducto);
                $facturaHasProducto->addImpuesto($impuesto);
            }
            $facturaHasProducto->setCantidad($factProducto->getCantidad());
            $facturaHasProducto->setPrecioUnitario($factProducto->getPrecioUnitario());
            $facturaHasProducto->setDescuento($factProducto->getDescuento());
            $facturaHasProducto->setValorTotal($factProducto->getValorTotal());
            $facturaHasProducto->setNombre($factProducto->getNombre());
            $facturaHasProducto->setCodigoProducto($factProducto->getCodigoProducto());
            $facturaHasProducto->setPrecioSinSubsidio($factProducto->getPrecioSinSubsidio());
            $facturaHasProducto->setFactura($entity);
            $entity->addFacturasHasProducto($facturaHasProducto);
        }
        $entity->setIvaJson($factura->getIvajson());
        $entity->setSubtotalJson($factura->getSubtotalJson());
        $entity->setFormaPago($factura->getFormaPago());
        $entity->setPlazo($factura->getPlazo());
        $entity->setTotalSinImpuestos($factura->getTotalSinImpuestos());
        $entity->setSubtotal12($factura->getSubtotal12());
        $entity->setSubtotal0($factura->getSubtotal0());
        $entity->setSubtotalNoIVA($factura->getSubtotalNoIVA());
        $entity->setSubtotalExentoIVA($factura->getSubtotalExentoIVA());
        $entity->setValorICE($factura->getValorICE());
        $entity->setValorIRBPNR($factura->getValorIRBPNR());
        $entity->setIva12($factura->getIva12());
        $entity->setTotalDescuento($factura->getTotalDescuento());
        $entity->setPropina(0);
        $entity->setValorTotal($factura->getValorTotal());
        $em->persist($entity);
        $em->flush();

        $factura->getPtoEmision()->setSecuencialFactura($factura->getPtoEmision()->getSecuencialFactura() + 1);
        $em->persist($factura->getPtoEmision());
        $em->flush();

//$this->funtionCrearXmlPDF($entity->getId());

        return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
    }

    /**
     * Creates a new Factura entity.
     *
     * @Route("/anular/{id}", name="factura_anular")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function anularAccion($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Factura')->find($id);
        if (!$entity) {
            throw $this->createNotFoundException('No existe la factura con ID = ' + $id);
        }
        $entity->setEstado("ANULADA");
        $em->persist($entity);
        $em->flush();
        return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
    }

    /**
     * Creates a new Factura entity.
     *
     * @Route("/eliminar/{id}", name="factura_eliminar")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function eliminarAccion($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Factura')->find($id);
        if (!$entity) {
            throw $this->createNotFoundException('No existe la factura con ID = ' + $id);
        }
        if ($entity->getEstado() == "AUTORIZADO") {
            $this->get('session')->getFlashBag()->add(
                    'notice', "No se puede eliminar un documento autorizado"
            );
            return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
        }

        foreach ($entity->getMensajes() as $mensaje) {
            $em->remove($mensaje);
        }

        foreach ($entity->getFacturasHasProducto() as $facturaHasProducto) {
            foreach ($facturaHasProducto->getImpuestos() as $impuesto) {
                $em->remove($impuesto);
            }
            foreach ($facturaHasProducto->getDetallesAdicionales() as $detalle) {
                $em->remove($detalle);
            }
            $em->remove($facturaHasProducto);
        }
        $em->remove($entity);
        $em->flush();
        return $this->redirect($this->generateUrl('factura'));
    }

    public function funtionCrearXmlPDF($id) {
        $entity = new Factura();
        $procesarComprobanteElectronico = new \ProcesarComprobanteElectronico();
        $respuesta = null;
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Factura')->findFacturaById($id);
        $emisor = $entity->getEmisor();
        $configApp = new \configAplicacion();
        $configApp->dirFirma = $emisor->getDirFirma();
        $configApp->passFirma = $emisor->getPassFirma();
        $configApp->dirAutorizados = $emisor->getDirDocAutorizados();

        if ($entity->getEstablecimiento()->getDirLogo() != "") {
            $configApp->dirLogo = $entity->getEstablecimiento()->getDirLogo();
        } else {
            $configApp->dirLogo = $emisor->getDirLogo();
        }
        $configCorreo = new \configCorreo();
        $configCorreo->correoAsunto = "Nuevo Comprobante Electronico";
        $configCorreo->correoHost = $emisor->getServidorCorreo();
        $configCorreo->correoPass = $emisor->getPassCorreo();
        $configCorreo->correoPort = $emisor->getPuerto();
        $configCorreo->correoRemitente = $emisor->getCorreoRemitente();
        $configCorreo->sslHabilitado = $emisor->getSSL();


        $factura = new \factura();
        $factura->configAplicacion = $configApp;
        $factura->configCorreo = $configCorreo;

        $factura->ambiente = $entity->getAmbiente();
        $factura->tipoEmision = $entity->getTipoEmision();
        $factura->razonSocial = $emisor->getRazonSocial();
        if ($entity->getEstablecimiento()->getNombreComercial() != "") {
            $factura->nombreComercial = $entity->getEstablecimiento()->getNombreComercial();
        } else if ($emisor->getNombreComercial() != "") {
            $factura->nombreComercial = $emisor->getNombreComercial();
        }
        $factura->ruc = $emisor->getRuc(); //[Ruc]
        $factura->codDoc = "01";
        $factura->establecimiento = $entity->getEstablecimiento()->getCodigo();
        $factura->ptoEmision = $entity->getPtoEmision()->getCodigo();
        $factura->secuencial = $entity->getSecuencial();
        $factura->fechaEmision = $entity->getFechaEmision()->format("d/m/Y");
        $factura->dirMatriz = $emisor->getDireccionMatriz();
        $factura->dirEstablecimiento = $entity->getEstablecimiento()->getDireccion();
        if ($emisor->getContribuyenteEspecial() != "") {
            $factura->contribuyenteEspecial = $emisor->getContribuyenteEspecial();
        }
        
        if ($emisor->getTipoContribuyente()) {

            if ($emisor->getTipoContribuyente() == 2) {
                $factura->regimenMicroempresas = utf8_encode("CONTRIBUYENTE REGIMEN RIMPE");
            }
            if ($emisor->getTipoContribuyente() == 1) {
                $factura->regimenMicroempresas = "CONTRIBUYENTE NEGOCIO POPULAR – REGIMEN RIMPE";
            }
        }

        $factura->obligadoContabilidad = $emisor->getObligadoContabilidad();
        $factura->tipoIdentificacionComprador = $entity->getCliente()->getTipoIdentificacion();
        $factura->razonSocialComprador = $entity->getCliente()->getNombre();
        $factura->identificacionComprador = $entity->getCliente()->getIdentificacion();
        $factura->totalSinImpuestos = $entity->getTotalSinImpuestos();
        $factura->totalDescuento = $entity->getTotalDescuento();
        if ($entity->getTotalSubsidioSinIva() && $entity->getTotalSubsidioSinIva() > 0) {
            $factura->totalSubsidio = $entity->getTotalSubsidioSinIva();
        }


        $factura->propina = $entity->getPropina();
        $factura->importeTotal = $entity->getValorTotal();
        $factura->moneda = "DOLAR"; //DOLAR
        $pagos = array();

        $pago = new \pago();
        $pago->formaPago = $entity->getFormaPago();
        if ($entity->getPlazo()) {
            $pago->plazo = $entity->getPlazo();
            $pago->unidadTiempo = "Dias";
        }
        $pago->total = $entity->getValorTotal();
        $pagos [] = $pago;

        $factura->pagos = $pagos;

        $codigoPorcentajeIVA = "";
        $detalles = array();
        $facturasHasProducto = $entity->getFacturasHasProducto();
        $impuestosTotalICE = array();
        $baseImponibleICE = array();
        $impuestosTotalIRBPNR = array();
        $baseImponibleIRBPNR = array();
        foreach ($facturasHasProducto as $facturasHasProducto) {
            $producto = new \FactelBundle\Entity\Producto();
            $producto = $facturasHasProducto->getProducto();
            $detalleFactura = new \detalleFactura();
            $detalleFactura->codigoPrincipal = $facturasHasProducto->getCodigoProducto();
            if ($producto->getCodigoAuxiliar() != "") {
                $detalleFactura->codigoAuxiliar = $producto->getCodigoAuxiliar();
            }
            $detalleFactura->descripcion = $facturasHasProducto->getNombre();
            $detalleFactura->cantidad = $facturasHasProducto->getCantidad();
            $detalleFactura->precioUnitario = $facturasHasProducto->getPrecioUnitario();
            $detalleFactura->descuento = $facturasHasProducto->getDescuento();
            $detalleFactura->precioTotalSinImpuesto = $facturasHasProducto->getValorTotal();
            if ($facturasHasProducto->getPrecioSinSubsidio() && $facturasHasProducto->getPrecioSinSubsidio() > 0) {
                $detalleFactura->precioSinSubsidio = $facturasHasProducto->getPrecioSinSubsidio();
            }
            $impuestos = array();
            $impuestosProducto = $facturasHasProducto->getImpuestos();
            foreach ($impuestosProducto as $impuestoProducto) {

                $impuesto = new \impuesto(); // Impuesto del detalle
                $impuesto->codigo = $impuestoProducto->getCodigo();
                if ($impuestoProducto->getCodigo() == "2" && $impuestoProducto->getValor() > 0) {
                    $codigoPorcentajeIVA = $impuestoProducto->getCodigoPorcentaje();
                }
                $impuesto->codigoPorcentaje = $impuestoProducto->getCodigoPorcentaje();
                $impuesto->tarifa = $impuestoProducto->getTarifa();
                $impuesto->baseImponible = $impuestoProducto->getBaseImponible();
                $impuesto->valor = $impuestoProducto->getValor();
                $impuestos[] = $impuesto;

                if ($impuestoProducto->getCodigo() == "3") {
                    if (isset($impuestosTotalICE[$impuestoProducto->getCodigoPorcentaje()])) {
                        $impuestosTotalICE[$impuestoProducto->getCodigoPorcentaje()] += $impuestoProducto->getValor();
                        $baseImponibleICE[$impuestoProducto->getCodigoPorcentaje()] += $impuestoProducto->getBaseImponible();
                    } else {
                        $impuestosTotalICE[$impuestoProducto->getCodigoPorcentaje()] = $impuestoProducto->getValor();
                        $baseImponibleICE[$impuestoProducto->getCodigoPorcentaje()] = $impuestoProducto->getBaseImponible();
                    }
                }
                if ($impuestoProducto->getCodigo() == "5") {
                    if (isset($impuestosTotalIRBPNR[$impuestoProducto->getCodigoPorcentaje()])) {
                        $impuestosTotalIRBPNR[$impuestoProducto->getCodigoPorcentaje()] += $impuestoProducto->getValor();
                        $baseImponibleIRBPNR[$impuestoProducto->getCodigoPorcentaje()] += $impuestoProducto->getBaseImponible();
                    } else {
                        $impuestosTotalIRBPNR[$impuestoProducto->getCodigoPorcentaje()] = $impuestoProducto->getValor();
                        $baseImponibleIRBPNR[$impuestoProducto->getCodigoPorcentaje()] = $impuestoProducto->getBaseImponible();
                    }
                }
            }
            $detalleFactura->impuestos = $impuestos;
            $detalles[] = $detalleFactura;
        }
        $totalImpuestoArray = array();
        foreach ($impuestosTotalICE as $clave => $valor) {
            $totalImpuesto = new \totalImpuesto();
            $totalImpuesto->codigo = "3";
            $totalImpuesto->codigoPorcentaje = (string) $clave;
            $totalImpuesto->baseImponible = sprintf("%01.2f", $baseImponibleICE[$clave]);
            $totalImpuesto->valor = sprintf("%01.2f", $valor);

            $totalImpuestoArray[] = $totalImpuesto;
        }

        foreach ($impuestosTotalIRBPNR as $clave => $valor) {
            $totalImpuesto = new \totalImpuesto();
            $totalImpuesto->codigo = "5";
            $totalImpuesto->codigoPorcentaje = (string) $clave;
            $totalImpuesto->baseImponible = sprintf("%01.2f", $baseImponibleIRBPNR[$clave]);
            $totalImpuesto->valor = sprintf("%01.2f", $valor);

            $totalImpuestoArray[] = $totalImpuesto;
        }
        if ($entity->getSubtotal12() > 0) {
            $totalImpuesto = new \totalImpuesto();
            $totalImpuesto->codigo = "2";
            $totalImpuesto->codigoPorcentaje = $codigoPorcentajeIVA;
            $totalImpuesto->baseImponible = $entity->getSubtotal12();
            $totalImpuesto->valor = $entity->getIva12();

            $totalImpuestoArray[] = $totalImpuesto;
        }
        if ($entity->getSubtotal0() > 0) {
            $totalImpuesto = new \totalImpuesto();
            $totalImpuesto->codigo = "2";
            $totalImpuesto->codigoPorcentaje = "0";
            $totalImpuesto->baseImponible = $entity->getSubtotal0();
            $totalImpuesto->valor = "0.00";

            $totalImpuestoArray[] = $totalImpuesto;
        }
        if ($entity->getSubtotalExentoIVA() > 0) {
            $totalImpuesto = new \totalImpuesto();
            $totalImpuesto->codigo = "2";
            $totalImpuesto->codigoPorcentaje = "7";
            $totalImpuesto->baseImponible = $entity->getSubtotalExentoIVA();
            $totalImpuesto->valor = "0.00";

            $totalImpuestoArray[] = $totalImpuesto;
        }
        if ($entity->getSubtotalNoIVA() > 0) {
            $totalImpuesto = new \totalImpuesto();
            $totalImpuesto->codigo = "2";
            $totalImpuesto->codigoPorcentaje = "6";
            $totalImpuesto->baseImponible = $entity->getSubtotalNoIVA();
            $totalImpuesto->valor = "0.00";

            $totalImpuestoArray[] = $totalImpuesto;
        }

        $factura->detalles = $detalles;
        $factura->totalConImpuesto = $totalImpuestoArray;

        $camposAdicionales = array();

        if ($emisor->getRegimenMicroempresa()) {
            $factura->regimenMicroempresas = "CONTRIBUYENTE REGIMEN RIMPE";
        }

        if ($emisor->getResolucionAgenteRetencion()) {
            $factura->agenteRetencion = $emisor->getResolucionAgenteRetencion();
        }

        $cliente = $entity->getCliente();
    
        if ($cliente->getCelular() != "") {
            $campoAdic = new \campoAdicional();
            $campoAdic->nombre = "Telefono";
            $campoAdic->valor = $cliente->getCelular();

            $camposAdicionales [] = $campoAdic;
        }
        if ($entity->getObservacion() != "") {
            $campoAdic = new \campoAdicional();
            $campoAdic->nombre = "Observacion";
            $campoAdic->valor = $entity->getObservacion();

            $camposAdicionales [] = $campoAdic;
        }

        if ($entity->getEmisor()->getArtesanocalificado() == "SI") {
            $campoAdic = new \campoAdicional();
            $campoAdic->nombre = "Artesano Calificado";
            $campoAdic->valor = $entity->getEmisor()->getNumeroartesanocalificado();

            $camposAdicionales [] = $campoAdic;
        }

        if (count($camposAdicionales) > 0) {
            $factura->infoAdicional = $camposAdicionales;
        }

        $procesarComprobante = new \procesarComprobante();
        $procesarComprobante->comprobante = $factura;
        $procesarComprobante->envioSRI = false;
        $respuesta = $procesarComprobanteElectronico->procesarComprobante($procesarComprobante);
        if ($respuesta->return->estadoComprobante == "FIRMADO") {
            $entity->setNombreArchivo("FAC" . $entity->getEstablecimiento()->getCodigo() . "-" . $entity->getPtoEmision()->getCodigo() . "-" . $entity->getSecuencial());
        }
        $em->persist($entity);
        $em->flush();
    }

    /**
     * Creates a new Factura entity.
     *
     * @Route("/procesar/{id}", name="factura_procesar")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function procesarAccion($id) {

        
        $entity = new Factura();
        $procesarComprobanteElectronico = new \ProcesarComprobanteElectronico();
        $respuesta = null;
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Factura')->findFacturaById($id);

        if (!$entity) {
            throw $this->createNotFoundException('No existe la factura con ID = ' + $id);
        }
        if ($entity->getEstado() == "AUTORIZADO") {
            $this->get('session')->getFlashBag()->add(
                    'notice', "Este comprobante electronico ya fue autorizado"
            );
            return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
        }
        $emisor = $entity->getEmisor();
        $hoy = date("Y-m-d");
        if ($emisor->getPlan() != null && $emisor->getFechaFin()) {
            if ($hoy > $emisor->getFechaFin()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Su plan ha caducado por fovor contacte con nuestro equipo para su renovacion"
                );
                return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
            }
            if ($emisor->getCantComprobante() > $emisor->getPlan()->getCantComprobante()) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Ha superado el numero de comprobantes contratado en su plan, por fovor contacte con nuestro equipo para su renovacion"
                );
                return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
            }
        }
        if ($emisor->getPlan() == null) {
            $this->get('session')->getFlashBag()->add(
                'notice', "El emisor no cuenta con un plan, Contactese con el administrador para que pueda facturar"
            );
            return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
        }
        $configApp = new \configAplicacion();
        $configApp->dirFirma = $emisor->getDirFirma();
        $configApp->passFirma = $emisor->getPassFirma();
        $configApp->dirAutorizados = $emisor->getDirDocAutorizados();

        if ($entity->getEstablecimiento()->getDirLogo() != "") {
            $configApp->dirLogo = $entity->getEstablecimiento()->getDirLogo();
        } else {
            $configApp->dirLogo = $emisor->getDirLogo();
        }
        $configCorreo = new \configCorreo();
        $configCorreo->correoAsunto = "Nuevo Comprobante Electronico";
        $configCorreo->correoHost = $emisor->getServidorCorreo();
        $configCorreo->correoPass = $emisor->getPassCorreo();
        $configCorreo->correoPort = $emisor->getPuerto();
        $configCorreo->correoRemitente = $emisor->getCorreoRemitente();
        $configCorreo->sslHabilitado = $emisor->getSSL();
        $emailCopiaOculta = null;
        if ($this->get("security.context")->gettoken()->getuser()->getCopiarEmail()) {
            $emailCopiaOculta = $this->get("security.context")->gettoken()->getuser()->getEmail();
        }
        if ($entity->getEstablecimiento()->getEmailCopia() && $entity->getEstablecimiento()->getEmailCopia() != "") {
            if ($emailCopiaOculta != "") {
                $emailCopiaOculta = $emailCopiaOculta . "," . $entity->getEstablecimiento()->getEmailCopia();
            } else {
                $emailCopiaOculta = $entity->getEstablecimiento()->getEmailCopia();
            }
        }

        if ($emailCopiaOculta) {
            $configCorreo->BBC = $emailCopiaOculta;
        }
        if ($entity->getEstado() != "PROCESANDOSE") {
            $factura = new \factura();
            $factura->configAplicacion = $configApp;
            $factura->configCorreo = $configCorreo;

            $factura->ambiente = $entity->getAmbiente();
            $factura->tipoEmision = $entity->getTipoEmision();
            $factura->razonSocial = $emisor->getRazonSocial();
            if ($entity->getEstablecimiento()->getNombreComercial() != "") {
                $factura->nombreComercial = $entity->getEstablecimiento()->getNombreComercial();
            } else if ($emisor->getNombreComercial() != "") {
                $factura->nombreComercial = $emisor->getNombreComercial();
            }
            $factura->ruc = $emisor->getRuc(); //[Ruc]
            $factura->codDoc = "01";
            $factura->establecimiento = $entity->getEstablecimiento()->getCodigo();
            $factura->ptoEmision = $entity->getPtoEmision()->getCodigo();
            $factura->secuencial = $entity->getSecuencial();
            $factura->fechaEmision = $entity->getFechaEmision()->format("d/m/Y");
            $factura->dirMatriz = $emisor->getDireccionMatriz();
            $factura->dirEstablecimiento = $entity->getEstablecimiento()->getDireccion();

                
        if ($emisor->getTipoContribuyente()) {

            if ($emisor->getTipoContribuyente() == 2) {
                $factura->regimenMicroempresas = utf8_encode("CONTRIBUYENTE REGIMEN RIMPE");
            }
            if ($emisor->getTipoContribuyente() == 1) {
                $factura->regimenMicroempresas = "CONTRIBUYENTE NEGOCIO POPULAR – REGIMEN RIMPE";
            }
        }

            $factura->emailemisor = $emisor->getCorreoRemitente();
            if ($emisor->getContribuyenteEspecial() != "") {
                $factura->contribuyenteEspecial = $emisor->getContribuyenteEspecial();
            }
            $factura->obligadoContabilidad = $emisor->getObligadoContabilidad();
            $factura->tipoIdentificacionComprador = $entity->getCliente()->getTipoIdentificacion();
            $factura->razonSocialComprador = $entity->getCliente()->getNombre();
            $factura->direccionComprador = $entity->getCliente()->getDireccion();
            $factura->identificacionComprador = $entity->getCliente()->getIdentificacion();
            $factura->totalSinImpuestos = $entity->getTotalSinImpuestos();
            $factura->totalDescuento = $entity->getTotalDescuento();
            if ($entity->getTotalSubsidioSinIva() && $entity->getTotalSubsidioSinIva() > 0) {
                $factura->totalSubsidio = $entity->getTotalSubsidioSinIva();
            }
            $factura->propina = $entity->getPropina();
            $factura->importeTotal = $entity->getValorTotal();
            $factura->moneda = "DOLAR"; //DOLAR
            $pagos = array();

            $pago = new \pago();
            $pago->formaPago = $entity->getFormaPago();
            if ($entity->getPlazo()) {
                $pago->plazo = $entity->getPlazo();
                $pago->unidadTiempo = "Dias";
            }
            $pago->total = $entity->getValorTotal();
            $pagos [] = $pago;

            $factura->pagos = $pagos;

            $reembolsos = array();
            $facturaReembolsos = $entity->getReembolsos();
            if (count($facturaReembolsos) > 0) {
                $factura->codDocReemb = "41";
                $baseTotal = 0.00;
                $ivaTotal = 0.00;
                foreach ($facturaReembolsos as $facturaReembolso) {
                    $reembolso = new \reembolsoFactura();
                    $reembolso->tipoIdentificacionProveedorReembolso = $facturaReembolso->getTipoIdentificacionProveedorReembolso();
                    $reembolso->identificacionProveedorReembolso = $facturaReembolso->getIdentificacionProveedorReembolso();
                    $reembolso->codPaisPagoProveedorReembolso = "593";
                    $reembolso->tipoProveedorReembolso = $facturaReembolso->getTipoProveedorReembolso();
                    $reembolso->codDocReembolso = "01";
                    $reembolso->estabDocReembolso = $facturaReembolso->getEstabDocReembolso();
                    $reembolso->ptoEmiDocReembolso = $facturaReembolso->getPtoEmiDocReembolso();
                    $reembolso->secuencialDocReembolso = $facturaReembolso->getSecuencialDocReembolso();
                    $reembolso->fechaEmisionDocReembolso = $facturaReembolso->getFechaEmisionDocReembolso()->format("d/m/Y");
                    $reembolso->numeroautorizacionDocReemb = $facturaReembolso->getNumeroautorizacionDocReemb();

                    $impuestosReembolso = array();
                    if ($facturaReembolso->getBaseImponibleSinIvaReembolso() > 0) {
                        $impuesto = new \impuesto();
                        $impuesto->codigo = "2";
                        $impuesto->codigoPorcentaje = "0";
                        $impuesto->tarifa = "0";
                        $impuesto->valor = "0.00";
                        $impuesto->baseImponible = sprintf("%01.2f", $facturaReembolso->getBaseImponibleSinIvaReembolso());
                        $impuestosReembolso[] = $impuesto;
                    }
                    if ($facturaReembolso->getBaseImponibleReembolso() > 0) {
                        $impuesto = new \impuesto();
                        $impuesto->codigo = "2";
                        $impuesto->codigoPorcentaje = "2";
                        $impuesto->tarifa = "12";
                        $impuesto->baseImponible = sprintf("%01.2f", $facturaReembolso->getBaseImponibleReembolso());
                        $iva = $facturaReembolso->getBaseImponibleReembolso() * 0.15;
                        $impuesto->valor = sprintf("%01.2f", $iva);
                        $ivaTotal = $ivaTotal + $iva;
                        $impuestosReembolso[] = $impuesto;
                    }
                    $baseTotal = $baseTotal + $facturaReembolso->getBaseImponibleReembolso() + $facturaReembolso->getBaseImponibleSinIvaReembolso();
                    $reembolso->impuestos = $impuestosReembolso;
                    $reembolsos[] = $reembolso;
                }

                $total = $baseTotal + $ivaTotal;
                $factura->totalComprobantesReembolso = sprintf("%01.2f", $total);
                $factura->totalBaseImponibleReembolso = sprintf("%01.2f", $baseTotal);
                $factura->totalImpuestoReembolso = sprintf("%01.2f", $ivaTotal);
                $factura->reembolsos = $reembolsos;
            }

            $codigoPorcentajeIVA = "";
            $detalles = array();

            $facturasHasProducto = $entity->getFacturasHasProducto();

            $impuestosTotalICE = array();
            $baseImponibleICE = array();

            $impuestosTotalIRBPNR = array();
            $baseImponibleIRBPNR = array();

            $totalValorImpuesto = 0;
            $totalBaseImponible = 0;

            foreach ($facturasHasProducto as $facturasHasProducto) {

                $producto = $facturasHasProducto->getProducto();

                $detalleFactura = new \detalleFactura();

                $detalleFactura->codigoPrincipal = $facturasHasProducto->getCodigoProducto();

                if ($producto->getCodigoAuxiliar() != "") {
                    $detalleFactura->codigoAuxiliar = $producto->getCodigoAuxiliar();
                }

                $detalleFactura->descripcion = $facturasHasProducto->getNombre();
                $detalleFactura->cantidad = $facturasHasProducto->getCantidad();
                $detalleFactura->precioUnitario = $facturasHasProducto->getPrecioUnitario();
                $detalleFactura->descuento = $facturasHasProducto->getDescuento();
                $detalleFactura->precioTotalSinImpuesto = number_format($facturasHasProducto->getValorTotal(), 2, '.', '');

                $impuestosProducto = $facturasHasProducto->getImpuestos();

                $impuestos = [];
                $impuestosUnicos = [];

                $iva_0 = false;

                foreach ($impuestosProducto as $impuestoProducto) {

                    $key = $impuestoProducto->getCodigo() . '-' . $impuestoProducto->getCodigoPorcentaje();

                    if (!isset($impuestosUnicos[$key])) {

                        $impuesto = new \impuesto();

                        $impuesto->codigo = $impuestoProducto->getCodigo();
                        $impuesto->codigoPorcentaje = $impuestoProducto->getCodigoPorcentaje();
                        $impuesto->tarifa = $impuestoProducto->getTarifa();

                        if ($impuestoProducto->getCodigoPorcentaje() == 0) {
                            $iva_0 = true;
                        }

                        if ($impuestoProducto->getCodigo() == "2" && floatval($impuestoProducto->getValor()) > 0) {

                            $impuesto->baseImponible = number_format($facturasHasProducto->getValorTotal(), 2, '.', '');

                            $impuesto->valor = number_format(
                                floatval($impuesto->baseImponible) * ($impuestoProducto->getTarifa() / 100),
                                2,
                                '.',
                                ''
                            );

                            $totalBaseImponible += $impuesto->baseImponible;

                        } else {
                            $impuesto->baseImponible = number_format($facturasHasProducto->getValorTotal(), 2, '.', '');
                            $impuesto->valor = number_format(0, 2);
                        }

                        $totalValorImpuesto += $impuesto->valor;

                        $impuestosUnicos[$key] = $impuesto;
                    }
                }

                $impuestos = array_values($impuestosUnicos);
                $detalleFactura->impuestos = $impuestos;

                // Ajuste de precios
                if ($iva_0) {
                    $detalleFactura->precioUnitario = number_format($facturasHasProducto->getPrecioUnitario(), 4, '.', '');
                    $detalleFactura->precioTotalSinImpuesto = number_format($facturasHasProducto->getValorTotal(), 2, '.', '');
                }

                $detalles[] = $detalleFactura;
            }
            //var_dump('termina');die;
            $totalImpuestoArray = array();
            foreach ($impuestosTotalICE as $clave => $valor) {
                $totalImpuesto = new \totalImpuesto();
                $totalImpuesto->codigo = "3";
                $totalImpuesto->codigoPorcentaje = (string) $clave;
                $totalImpuesto->baseImponible = sprintf("%01.2f", $baseImponibleICE[$clave]);
                $totalImpuesto->valor = sprintf("%01.2f", $valor);

                $totalImpuestoArray[] = $totalImpuesto;
            }


            foreach ($impuestosTotalIRBPNR as $clave => $valor) {
                $totalImpuesto = new \totalImpuesto();
                $totalImpuesto->codigo = "5";
                $totalImpuesto->codigoPorcentaje = (string) $clave;
                $totalImpuesto->baseImponible = sprintf("%01.2f", $baseImponibleIRBPNR[$clave]);
                $totalImpuesto->valor = sprintf("%01.2f", $valor);

                $totalImpuestoArray[] = $totalImpuesto;
            }

            $subtotalmostrar = json_decode($entity->getSubtotaljson(), true);
            $ivamostrar = json_decode($entity->getIvajson(), true);
            foreach ($subtotalmostrar as $key => $value) {
                if($value  > 0){
                    $impuiva = $em->getRepository('FactelBundle:ImpuestoIVA')->findOneBy(array('tarifa' => $key));
                    $totalImpuesto = new \totalImpuesto();
                    $totalImpuesto->codigo = "2";
                    $totalImpuesto->codigoPorcentaje = $impuiva->getCodigoPorcentaje();
                    $totalImpuesto->tarifa = $impuiva->getTarifa();
                    $totalImpuesto->baseImponible = number_format($value,2, '.', '');   
                    //$totalImpuesto->baseImponible = $entity->getSubtotal12();
                    $totalImpuesto->valor = number_format($ivamostrar[$key],2, '.', '');   

                    $totalImpuestoArray[] = $totalImpuesto;
                }
            }
            /*if ($entity->getSubtotal12() > 0) {
                $totalImpuesto = new \totalImpuesto();
                $totalImpuesto->codigo = "2";
                $totalImpuesto->codigoPorcentaje = $codigoPorcentajeIVA;
                $totalImpuesto->baseImponible = number_format($totalBaseImponible,2);
                //$totalImpuesto->baseImponible = $entity->getSubtotal12();
                $totalImpuesto->valor = number_format($entity->getIva12(),2);

                $totalImpuestoArray[] = $totalImpuesto;
            }
            if ($entity->getSubtotal0() > 0) {
                $totalImpuesto = new \totalImpuesto();
                $totalImpuesto->codigo = "2";
                $totalImpuesto->codigoPorcentaje = "0";
                $totalImpuesto->baseImponible = $entity->getSubtotal0();
                $totalImpuesto->valor = "0.00";

                $totalImpuestoArray[] = $totalImpuesto;
            }*/
            if ($entity->getSubtotalExentoIVA() > 0) {
                $totalImpuesto = new \totalImpuesto();
                $totalImpuesto->codigo = "2";
                $totalImpuesto->codigoPorcentaje = "7";
                $totalImpuesto->baseImponible = $entity->getSubtotalExentoIVA();
                $totalImpuesto->valor = "0.00";

                $totalImpuestoArray[] = $totalImpuesto;
            }
            if ($entity->getSubtotalNoIVA() > 0) {
                $totalImpuesto = new \totalImpuesto();
                $totalImpuesto->codigo = "2";
                $totalImpuesto->codigoPorcentaje = "6";
                $totalImpuesto->baseImponible = $entity->getSubtotalNoIVA();
                $totalImpuesto->valor = "0.00";

                $totalImpuestoArray[] = $totalImpuesto;
            }

            $factura->detalles = $detalles;
            $factura->totalConImpuesto = $totalImpuestoArray;

            $camposAdicionales = array();

      

     

            

            if ($emisor->getResolucionAgenteRetencion()) {
                $factura->agenteRetencion = $emisor->getResolucionAgenteRetencion();
            }

            foreach ($entity->getComposAdic() as $composad) {
                $campoAdic = new \campoAdicional();
                if($composad->getNombre() != 'Tipo venta'){
                    $campoAdic->nombre = $composad->getNombre();
                    $campoAdic->valor = $composad->getValor();
    
                    $camposAdicionales [] = $campoAdic;
                }
            }

            $cliente = $entity->getCliente();
            if ($cliente->getDireccion() != "") {
                $factura->direccionComprador = $cliente->getDireccion();
            }
            if ($cliente->getCelular() != "") {
                $campoAdic = new \campoAdicional();
                $campoAdic->nombre = "Telefono";
                $campoAdic->valor = $cliente->getCelular();

                $camposAdicionales [] = $campoAdic;
            }
            if ($cliente->getTipoIdentificacion() != "07" && $cliente->getCorreoElectronico() != "") {
                $campoAdic = new \campoAdicional();
                $campoAdic->nombre = "Email";
                $campoAdic->valor = $cliente->getCorreoElectronico();

                $camposAdicionales [] = $campoAdic;
            }
            if ($entity->getObservacion() != "") {
                $campoAdic = new \campoAdicional();
                $campoAdic->nombre = "Observacion";
                $campoAdic->valor = $entity->getObservacion();

                $camposAdicionales [] = $campoAdic;
            }

            
         
           

            if (count($camposAdicionales) > 0) {
                $factura->infoAdicional = $camposAdicionales;
            }

            $procesarComprobante = new \procesarComprobante();
            $procesarComprobante->comprobante = $factura;

            if (!$entity->getFirmado() || $entity->getEstado() == "CREADA") {
                $procesarComprobante->envioSRI = false;
                $respuesta = $procesarComprobanteElectronico->procesarComprobante($procesarComprobante);
                $veri = true;
                if (!is_null($respuesta->return->mensajes)) {
                    if ($respuesta->return->mensajes->mensaje == "ERROR ENVIANDO EL CORREO AL CLIENTE") {
                        $veri = true;
                    }
                }
                if ($respuesta->return->estadoComprobante == "FIRMADO") {
                    $entity->setFirmado(true);
                    $procesarComprobante->envioSRI = true;
                    $respuesta = $procesarComprobanteElectronico->procesarComprobante($procesarComprobante);
                    if ($respuesta->return->estadoComprobante == "DEVUELTA" || $respuesta->return->estadoComprobante == "NO AUTORIZADO") {
                        $entity->setEnviarSiAutorizado(true);
                    }
                }
            } else if ($entity->getEstado() == "ERROR") {
                $procesarComprobante->envioSRI = true;
                $respuesta = $procesarComprobanteElectronico->procesarComprobante($procesarComprobante);
                if ($respuesta->return->estadoComprobante == "DEVUELTA" || $respuesta->return->estadoComprobante == "NO AUTORIZADO") {
                    $entity->setEnviarSiAutorizado(true);
                }
            } else if ($entity->getEnviarSiAutorizado()) {
                
                $procesarComprobante->envioSRI = true;
                $respuesta = $procesarComprobanteElectronico->procesarComprobante($procesarComprobante);
                if ($respuesta->return->estadoComprobante == "AUTORIZADO") {
                    $procesarComprobante->envioSRI = false;
                    $procesarComprobanteElectronico->procesarComprobante($procesarComprobante);
                }
            }
        } else {
            $comprobantePendiente = new \comprobantePendiente();

            $comprobantePendiente->configAplicacion = $configApp;
            $comprobantePendiente->configCorreo = $configCorreo;

            $comprobantePendiente->ambiente = $entity->getAmbiente();
            $comprobantePendiente->codDoc = "01";
            $comprobantePendiente->establecimiento = $entity->getEstablecimiento()->getCodigo();
            $comprobantePendiente->fechaEmision = $entity->getFechaEmision()->format("d/m/Y");
            $comprobantePendiente->ptoEmision = $entity->getPtoEmision()->getCodigo();
            $comprobantePendiente->ruc = $emisor->getRuc();
            $comprobantePendiente->secuencial = $entity->getSecuencial();
            $comprobantePendiente->tipoEmision = $entity->getTipoEmision();

            $procesarComprobantePendiente = new \procesarComprobantePendiente();
            $procesarComprobantePendiente->comprobantePendiente = $comprobantePendiente;

            $respuesta = $procesarComprobanteElectronico->procesarComprobantePendiente($procesarComprobantePendiente);
            if ($respuesta->return->estadoComprobante == "PROCESANDOSE") {
                $respuesta->return->estadoComprobante = "ERROR";
            }
        }

        
        if ($respuesta->return->mensajes != null || $respuesta->return->mensajes->mensaje != 'CLAVE ACCESO REGISTRADA') {
            $mensajesArray = array();
            if (is_array($respuesta->return->mensajes)) {
                $mensajesArray = $respuesta->return->mensajes;
            } else {
                $mensajesArray[] = $respuesta->return->mensajes;
            }
            foreach ($mensajesArray as $mensaje) {
                if ($mensaje->identificador == "43") {
                    $comprobantePendiente = new \comprobantePendiente();

                    $comprobantePendiente->configAplicacion = $configApp;
                    $comprobantePendiente->configCorreo = $configCorreo;

                    $comprobantePendiente->ambiente = $entity->getAmbiente();
                    $comprobantePendiente->codDoc = "01";
                    $comprobantePendiente->establecimiento = $entity->getEstablecimiento()->getCodigo();
                    $comprobantePendiente->fechaEmision = $entity->getFechaEmision()->format("d/m/Y");
                    $comprobantePendiente->ptoEmision = $entity->getPtoEmision()->getCodigo();
                    $comprobantePendiente->ruc = $emisor->getRuc();
                    $comprobantePendiente->secuencial = $entity->getSecuencial();
                    $comprobantePendiente->tipoEmision = $entity->getTipoEmision();

                    $procesarComprobantePendiente = new \procesarComprobantePendiente();
                    $procesarComprobantePendiente->comprobantePendiente = $comprobantePendiente;

                    $respuesta = $procesarComprobanteElectronico->procesarComprobantePendiente($procesarComprobantePendiente);

                    break;
                }
            }
        }
        $entity->setNumeroAutorizacion($respuesta->return->numeroAutorizacion);

        if ($respuesta->return->fechaAutorizacion != "") {
            $fechaAutorizacion = str_replace("/", "-", $respuesta->return->fechaAutorizacion);
            $entity->setFechaAutorizacion(new \DateTime($fechaAutorizacion));
        }

        $entitykardex = $this->getDoctrine()->getManager();
        //$tipo_movimiento = $entitykardex->getRepository('FactelBundle:TipoMovimiento')->findOneBy(array('tipo' => 'VENTA'));
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());

        $entity->setEstado($respuesta->return->estadoComprobante);
        if ($entity->getEstado() == "AUTORIZADO") {
            $entity->setNombreArchivo("FAC" . $entity->getEstablecimiento()->getCodigo() . "-" . $entity->getPtoEmision()->getCodigo() . "-" . $entity->getSecuencial());
            foreach ($entity->getFacturasHasProducto() as $productos) {
                $cantidad = intval($productos->getCantidad());
                $entitymanager = $this->getDoctrine()->getManager();
                $prod = $entitymanager->getRepository('FactelBundle:Producto')->findOneBy(array(
                    'id' => $productos->getProducto()->getId(),
                    'establecimiento' => $entity->getEstablecimiento()
                ));
                if($prod != null){
                    $stock = $prod->getStock();
                    
                    if($stock >= $cantidad || $prod->getBien() == false){
                        $nuevacantidad = $stock - $cantidad;
                        $prod->setStock($nuevacantidad);
                        $entitymanager->persist($prod);
                        $entitymanager->flush();
                        $fechaModificada = str_replace("/", "-", $entity->getFechaEmision()->format("d/m/Y"));
                        $fecha = new \DateTime($fechaModificada);
                        $this->registrarKardexVenta(
                            $entitymanager,
                            $prod,
                            $entity->getEstablecimiento(),
                            $entity->getEstablecimiento()->getCodigo() . '-' . $entity->getPtoEmision()->getCodigo() . '-' . $entity->getSecuencial(),
                            $entity->getObservacion(),
                            $fecha,
                            floatval($productos->getCantidad()),
                            floatval($productos->getPrecioUnitario()),
                            floatval($productos->getValorTotal()),
                            floatval($nuevacantidad),
                            $entity->getCliente()
                        );

                    }else{
                        $this->get('session')->getFlashBag()->add(
                            'notice', "la cantidad del producto: ".$prod->getNombre().', excede el stock que hay, aumente el stock de este producto o modifique la cantidad de la factura '
                        );
                        return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
                    }
                } else {
                    $this->get('session')->getFlashBag()->add(
                        'notice', "Uno de los productos de la factura no pertenece al establecimiento actual."
                    );
                    return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
                }
            }
            if ($veri) {
                try {
                    // require_once('../../../web/DTOS/1714520143');
                    //$dir = $entity->getEmisor()->getDirDocAutorizados();
                    //dump($dir);die;
                    // Create the Transport
                    $smtp = $emisor->getServidorCorreo();
                    $puerto = $emisor->getPuerto();
                    $ssl = $emisor->getSSL();
                    if($ssl) {
                        $segurity = 'ssl';
                        $puerto = $emisor->getPuerto();
                    }else{
                        $segurity = 'tls';
                        $puerto = 587;
                    }

                    $usercorreo = $emisor->getCorreoRemitente();
                    $passcorreo = $emisor->getPassCorreo();
                    $razonsoci = $emisor->getRazonSocial();

                    $user = $this->get("security.context")->gettoken()->getuser();
                    if($user->getCopiarEmail()){
                        $emailcopia = $user->getEmail();
                        $transport = (new \Swift_SmtpTransport($smtp, $puerto, $segurity))
                                ->setUsername($usercorreo)
                                ->setPassword($passcorreo)
                        ;
                        
                        //dump('hola', $smtp, $puerto, $ssl , $usercorreo, $passcorreo,$segurity,$razonsoci);die;
                        $mailer = new \Swift_Mailer($transport);
                        $message = (new \Swift_Message('Nuevo Comprobante Electrónico'))
                                ->setFrom([$usercorreo => $razonsoci])
                                ->setTo([$entity->getCliente()->getCorreoElectronico(),$emailcopia])
                                ->addPart('Estimado(a),<br>
                                    <h4><strong>' . $entity->getCliente()->getNombre() . '</strong></h4>
                                    <p>Esta es una notificación automatica de un documento tributario electronico emitido por <strong>' . $entity->getEmisor()->getRazonSocial() . '</strong></p>                            <p><strong>Tipo de Comprobante: </strong> FACTURA</p> 
                                    <p><strong>Nro de Comprobante: </strong> ' . $entity->getEstablecimiento()->getCodigo() . "-" . $entity->getPtoEmision()->getCodigo() . "-" . $entity->getSecuencial() . '</p>
                                    <p><strong>Valor Total </strong> ' . $entity->getValorTotal() . '</p>
                                    <p>Los detalles generales del comprobante pueden ser consultados en el archivo pdf adjunto en este correo.</p>
                                    <strong>Atentamente,</strong><br>
                                    <h4><strong>' . $entity->getEmisor()->getRazonSocial() . '</strong></h4>', 'text/html')
                                ->attach(\Swift_Attachment::fromPath($entity->getEmisor()->getDirDocAutorizados() . '/' . $entity->getCliente()->getIdentificacion() . '/' . $entity->getNombreArchivo() . '.pdf'))
                                ->attach(\Swift_Attachment::fromPath($entity->getEmisor()->getDirDocAutorizados() . '/' . $entity->getCliente()->getIdentificacion() . '/' . $entity->getNombreArchivo() . '.xml'))

                        ;
                    }else{
                        $transport = (new \Swift_SmtpTransport($smtp, $puerto, $segurity))
                                ->setUsername($usercorreo)
                                ->setPassword($passcorreo)
                        ;
                        
                        //dump('hola', $smtp, $puerto, $ssl , $usercorreo, $passcorreo,$segurity,$razonsoci);die;
                        $mailer = new \Swift_Mailer($transport);
                        $message = (new \Swift_Message('Nuevo Comprobante Electrónico'))
                                ->setFrom([$usercorreo => $razonsoci])
                                ->setTo([$entity->getCliente()->getCorreoElectronico()])
                                ->addPart('Estimado(a),<br>
                                    <h4><strong>' . $entity->getCliente()->getNombre() . '</strong></h4>
                                    <p>Esta es una notificación automatica de un documento tributario electronico emitido por <strong>' . $entity->getEmisor()->getRazonSocial() . '</strong></p>                            <p><strong>Tipo de Comprobante: </strong> FACTURA</p> 
                                    <p><strong>Nro de Comprobante: </strong> ' . $entity->getEstablecimiento()->getCodigo() . "-" . $entity->getPtoEmision()->getCodigo() . "-" . $entity->getSecuencial() . '</p>
                                    <p><strong>Valor Total </strong> ' . $entity->getValorTotal() . '</p>
                                    <p>Los detalles generales del comprobante pueden ser consultados en el archivo pdf adjunto en este correo.</p>
                                    <strong>Atentamente,</strong><br>
                                    <h4><strong>' . $entity->getEmisor()->getRazonSocial() . '</strong></h4>', 'text/html')
                                ->attach(\Swift_Attachment::fromPath($entity->getEmisor()->getDirDocAutorizados() . '/' . $entity->getCliente()->getIdentificacion() . '/' . $entity->getNombreArchivo() . '.pdf'))
                                ->attach(\Swift_Attachment::fromPath($entity->getEmisor()->getDirDocAutorizados() . '/' . $entity->getCliente()->getIdentificacion() . '/' . $entity->getNombreArchivo() . '.xml'))

                        ;
                    }
                
                    //dump('hola');die;
                    $mailer->send($message);
                } catch (\Throwable $th) {
                    $this->get('session')->getFlashBag()->add(
                        'notice', "El Correo del servidor o la contrase&ntilde;a  son incorrectos"
                    );
                    //return $this->redirect($this->generateUrl('factura', array()));
                }
                
            }
            
            if ($emisor->getAmbiente() == "2") {
                $emisor->setCantComprobante($emisor->getCantComprobante() + 1);
                $em->persist($emisor);
            }
            if ($emisor->getAmbiente() == "2") {
                $emisor->setCantidadFactura($emisor->getCantComprobante() - 1);
                $em->persist($emisor);
            }
            if ($emisor->getAmbiente() == "1") {
                $emisor->setCantidadFactura($emisor->getCantComprobante() - 1);
                $em->persist($emisor);
            }
        }
        $mensajes = $entity->getMensajes();
        foreach ($mensajes as $mensaje) {
            $em->remove($mensaje);
        }
        if ($respuesta->return->mensajes != null) {
            $mensajesArray = array();
            if (is_array($respuesta->return->mensajes)) {
                $mensajesArray = $respuesta->return->mensajes;
            } else {
                $mensajesArray[] = $respuesta->return->mensajes;
            }
            foreach ($mensajesArray as $mensaje) {
                $mensajeGenerado = new \FactelBundle\Entity\Mensaje();
                $mensajeGenerado->setIdentificador($mensaje->identificador);
                $mensajeGenerado->setMensaje($mensaje->mensaje);
                $mensajeGenerado->setInformacionAdicional($mensaje->informacionAdicional);
                $mensajeGenerado->setTipo($mensaje->tipo);
                $mensajeGenerado->setFactura($entity);
                $em->persist($mensajeGenerado);
            }
        }
        $em->persist($entity);
        $em->flush();

        return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
    }

    /**
     * Creates a new Factura entity.
     *
     * @Route("/enviarEmail/{id}", name="factura_enviar_email")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function sendEmail(Request $request, $id) {
        //en caso del servidor ubuntu
        //comentariar de aqui
        $destinatario = $request->request->get("email");
        $procesarComprobanteElectronico = new \ProcesarComprobanteElectronico();
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Factura')->findFacturaById($id);
        $emisor = $entity->getEmisor();

        $configCorreo = new \configCorreo();
        $configCorreo->correoAsunto = "Nuevo Comprobante Electronico";
        $configCorreo->correoHost = $emisor->getServidorCorreo();
        $configCorreo->correoPass = $emisor->getPassCorreo();
        $configCorreo->correoPort = $emisor->getPuerto();
        $configCorreo->correoRemitente = $emisor->getCorreoRemitente();
        $configCorreo->sslHabilitado = $emisor->getSSL();
        $reenvioEmailParam = new \reenvioEmailParam();

        $reenvioEmailParam->dirDocAutorizados = $emisor->getDirDocAutorizados();
        $reenvioEmailParam->configCorreo = $configCorreo;
        $reenvioEmailParam->identificacionComprador = $entity->getCliente()->getIdentificacion();
        $reenvioEmailParam->nombreArchivo = $entity->getNombreArchivo();
        if ($destinatario != null && $destinatario != '') {
            $reenvioEmailParam->otrosDestinatarios = $destinatario;
        }

        /*$reenviarEmail = new \reenviarEmail();
        $reenviarEmail->reenvioEmailParam = $reenvioEmailParam;
        $respuesta = $procesarComprobanteElectronico->reenviarEmail($reenviarEmail);
        
        
        if ($respuesta->return->mensajes != null) {
            $mensajesArray = array();
            if (is_array($respuesta->return->mensajes)) {
                $mensajesArray = $respuesta->return->mensajes;
            } else {
                $mensajesArray[] = $respuesta->return->mensajes;
            }

            foreach ($mensajesArray as $mensaje) {
                $this->get('session')->getFlashBag()->add(
                        'notice', $mensaje->mensaje . ". " . $mensaje->informacionAdicional
                );
            }
        } else {
            $this->get('session')->getFlashBag()->add(
                    'confirm', "Correo enviado con exito"
            );
        }
        return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));*/
        //hasta aca
        //para luego descomentariar lo siguiente
        $destinatario = $request->request->get("email");
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Factura')->findFacturaById($id);
        $emisor = $entity->getEmisor();
        try {
               $smtp = $emisor->getServidorCorreo();
               $puerto = $emisor->getPuerto();
               $ssl = $emisor->getSSL();
               /*$smtp = 'smtp.gmail.com';
               $puerto = '465';
               $ssl = '1';*/
               if($ssl) {
                   $segurity = 'ssl';
               }else{
                   $segurity = '';
               }

               $usercorreo = $emisor->getCorreoRemitente();
               $passcorreo = $emisor->getPassCorreo();
               //$usercorreo = 'stodgofac@gmail.com';
               //$passcorreo = 'adzfgqqxnnvnzsbk';
               $razonsoci = $emisor->getRazonSocial();

           $transport = (new \Swift_SmtpTransport($smtp, $puerto, $segurity))
                       ->setUsername($usercorreo)
                       ->setPassword($passcorreo)
               ;

           $mailer = new \Swift_Mailer($transport);
           $message = (new \Swift_Message('Nuevo Comprobante Electrónico'))
                   ->setFrom([$usercorreo => $razonsoci])
                   ->setTo([$destinatario])
                   ->addPart('Estimado(a),<br>
                               <h4><strong>' . $entity->getCliente()->getNombre() . '</strong></h4>
                           <p>Esta es una notificación automatica de un documento tributario electronico emitido por <strong>' . $entity->getEmisor()->getRazonSocial() . '</strong></p>                            <p><strong>Tipo de Comprobante: </strong> FACTURA</p> 
                               <p><strong>Nro de Comprobante: </strong> ' . $entity->getEstablecimiento()->getCodigo() . "-" . $entity->getPtoEmision()->getCodigo() . "-" . $entity->getSecuencial() . '</p>
                               <p><strong>Valor Total </strong> ' . $entity->getValorTotal() . '</p>
                               <p>Los detalles generales del comprobante pueden ser consultados en el archivo pdf adjunto en este correo.</p>
                               <strong>Atentamente,</strong><br>
                           <h4><strong>' . $entity->getEmisor()->getRazonSocial() . '</strong></h4>', 'text/html')
                   ->attach(\Swift_Attachment::fromPath($entity->getEmisor()->getDirDocAutorizados() . '/' . $entity->getCliente()->getIdentificacion() . '/' . $entity->getNombreArchivo() . '.pdf'))
                   ->attach(\Swift_Attachment::fromPath($entity->getEmisor()->getDirDocAutorizados() . '/' . $entity->getCliente()->getIdentificacion() . '/' . $entity->getNombreArchivo() . '.xml'))
           ;
           $mailer->send($message);
           //dump($mailer->send($message));die;
            $this->get('session')->getFlashBag()->add(
                   'confirm', "Correo enviado con exito"
            );
            return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
        } catch (\Throwable $th) {
           $mensaje = $th->getMessage();
           $this->get('session')->getFlashBag()->add(
               'notice', utf8_decode($mensaje)
               //'notice', $mensaje
           );
           return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
        }
    }

    /**
     * Creates a new Factura entity.
     *
     * @Route("/", name="factura_create")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     * @Template("FactelBundle:Factura:new.html.twig")
     */
    public function createAction(Request $request) {
        
        $secuencial = $request->request->get("secuencial");
        
        $fechaEmision = $request->request->get("fechaEmision");
        $idCliente = $request->request->get("idCliente");
        $nombre = $request->request->get("nombre");
        $celular = $request->request->get("celular");
        $email = $request->request->get("email");
        $tipoIdentificacion = $request->request->get("tipoIdentificacion");
        $identificacion = $request->request->get("identificacion");
        $direccion = $request->request->get("direccion");
        $nuevoCliente = $request->request->get("nuevoCliente");
        $idFactura = $request->request->get("idFactura");
        $formaPago = $request->request->get("formaPago");
        $editar = false;
        if($request->request->get("editar") == "0"){
            $editar = $request->request->get("editar");
            
            $editar = true;
        }
        
        $plazo = $request->request->get("plazo");
        $observacion = $request->request->get("observacion");
        $idFormaPago = $request->request->get("idFormaPago");
        $alertanoticecaja = $request->request->get("alertanoticecaja");
        $alertanoticearqueocaja = $request->request->get("alertanoticearqueocaja");
        $idarqueo = $request->request->get("idarqueo");
        if($alertanoticecaja || $alertanoticearqueocaja){
         
                return $this->redirect($this->generateUrl('factura_new', array()));
            
        }

        $checkcontado = $request->request->get("checkcontado");
        $idtipopago = $request->request->get("idtipopago");

        $texto = "";
        $campos = "";
        $cantidadErrores = 0;
        if ($secuencial == '') {
            $campos .= "Secuencial, ";
            $cantidadErrores++;
        }
        if ($fechaEmision == '') {
            $campos .= "Fecha Emision, ";
            $cantidadErrores++;
        }
        if ($nombre == '') {
            $campos .= "Nombre Cliente, ";
            $cantidadErrores++;
        }
        if ($tipoIdentificacion == '') {
            $campos .= "Tipo Identificacion, ";
            $cantidadErrores++;
        }
        if ($identificacion == '') {
            $campos .= "Identificacion, ";
            $cantidadErrores++;
        }
        if ($formaPago == '') {
            $campos .= "Forma Pago, ";
            $cantidadErrores++;
        }
        if ($cantidadErrores > 0) {
            if ($cantidadErrores == 1) {
                $texto = "El campo <strong>" . $campos . "</strong> no puede estar vacios";
            } else {
                $texto = "Los campos " . $campos . " no pueden estar vacios";
            }
            $this->get('session')->getFlashBag()->add(
                    'notice', $texto
            );
           
                return $this->redirect($this->generateUrl('factura_new', array()));
            
        }
        $em = $this->getDoctrine()->getManager();
        if ($idFactura != null && $idFactura != '') {
            
            $entity = new Factura();
            $entity = $em->getRepository('FactelBundle:Factura')->find($idFactura);
            
            if (!is_null($entity)) {
                $mensajes = $entity->getMensajes();
                foreach ($mensajes as $mensaje) {
                    $em->remove($mensaje);
                }
                $composadic = $entity->getComposAdic();
                foreach ($composadic as $composadic) {
                    $em->remove($composadic);
                }
                $facturasHasProducto = $entity->getFacturasHasProducto();
                $stock_reverse_cant = 0;
                $stock_reverse_a = 0;
                $stock_reverse = 0;
                foreach ($facturasHasProducto as $facturaHasProducto) {

                    $product = $em->getRepository("FactelBundle:Producto")->findBy(array("id" => $facturaHasProducto->getProducto()->getId()));
                    
                   
                    if($product[0]->getBien() == 1){

                        $stock_reverse_cant =  $facturaHasProducto->getCantidad();
                        $stock_reverse_a = $product[0]->getStock();
                        $stock_reverse = $stock_reverse_a + $stock_reverse_cant;                        
                        $product[0]->setStock($stock_reverse);
                        $em->persist($product[0]);
                        $em->flush();
                    }
                    
                    foreach ($facturaHasProducto->getDetallesAdicionales() as $detallesAdicionales) {
                        $em->remove($detallesAdicionales);
                    }
                    foreach ($facturaHasProducto->getImpuestos() as $impuesto) {
                        $em->remove($impuesto);
                    }
                    $em->remove($facturaHasProducto);
                }

                

                $reembolsos = $entity->getReembolsos();
                foreach ($reembolsos as $reembolso) {
                    $em->remove($reembolso);
                }

                $em->flush();
            }
        } else {
            
                  $entity = new Factura();
                  // Validando Secuencial
                  
                  
                  

                  $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                  
                  $establecimiento = $ptoEmision[0]->getEstablecimiento();
                  $emisor = $establecimiento->getEmisor();
                  
                  $facturaSecuencial =  $em->getRepository('FactelBundle:Factura')->findFacturaBySecuencial($secuencial,$emisor->getId(),$ptoEmision[0]->getId());
                  
                  if (isset($facturaSecuencial) && $facturaSecuencial !== null) {
                        // La factura existe y no es null, realiza la lógica correspondiente
                        
                        
                        
                        $validandoSecuencial = $ptoEmision[0]->getSecuencialFactura() + 1;

                        $ultimoSecuencial = $em->getRepository('FactelBundle:Factura')->findFacturaByUltimoSecuencial($emisor->getId(),$ptoEmision[0]->getId());
                        $ultimoSecuencial = $ultimoSecuencial->getSecuencial();
                        
                        // Convertimos el secuencial a entero, sumamos 1 y lo volvemos a una cadena con ceros a la izquierda
                        $nuevoSecuencial = str_pad((int) $ultimoSecuencial + 1, 9, '0', STR_PAD_LEFT);
                        $nuevoSecuencialEntero = (int) $ultimoSecuencial + 1;
                        
                        
                        $ptoEmision[0]->setSecuencialFactura($nuevoSecuencialEntero);
                        $em->persist($ptoEmision[0]);
                        $em->flush();
                        
                        
                        $secuencial = $nuevoSecuencial;
                    
                    
                    } 
                    
                
              
        }



        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());

        if ($ptoEmision != null && count($ptoEmision) > 0) {

            $facturaConReembolso = $request->request->get("conReembolso");
            if ($facturaConReembolso) {
                $impuesto = $em->getRepository('FactelBundle:ImpuestoIVA')->findAll();
                $tipoProveedorArray = $request->request->get("tipoProveedorReembolso");
                $baseImponibleArray = $request->request->get("baseImponibleReembolso");
                $baseImponibleSinIvaArray = $request->request->get("baseImponibleSinIvaReembolso");
                $lineaConIvaArray = $request->request->get("lineaConIva");

                $identificacionReembolsoArray = $request->request->get("identificacionReembolso");
                $estbleciemientoReembolsoArray = $request->request->get("estbleciemientoReembolso");
                $ptoEmisionReembolsoArray = $request->request->get("ptoEmisionReembolso");
                $secuencialReembolsoArray = $request->request->get("secuencialReembolso");
                $fechaReembolsoArray = $request->request->get("fechaReembolso");
                $autorizacionReembolsoArray = $request->request->get("autorizacionReembolso");


                if ($tipoProveedorArray == null) {
                    $this->get('session')->getFlashBag()->add(
                            'notice', "Una factura de reembolso tiene que tener al menos un detalle de reembolso"
                    );
                 
                        return $this->redirect($this->generateUrl('factura_new', array()));
                    
                }
                foreach ($tipoProveedorArray as $key => $tipoProveedor) {
                    $reembolso = new FacturaReembolso();
                    $reembolso->setTipoProveedorReembolso($tipoProveedorArray[$key]);
                    $reembolso->setCodDocReembolso("01");
                    $tipoIdentificacionReemblso = "08";
                    if ($identificacionReembolsoArray[$key] == "9999999999999") {
                        $tipoIdentificacionReemblso = "07";
                    } else if (strlen($identificacionReembolsoArray[$key]) == 13) {
                        $tipoIdentificacionReemblso = "04";
                    } else if (strlen($identificacionReembolsoArray[$key]) == 10) {
                        $tipoIdentificacionReemblso = "05";
                    }

                    $reembolso->setTipoIdentificacionProveedorReembolso($tipoIdentificacionReemblso);
                    $reembolso->setIdentificacionProveedorReembolso($identificacionReembolsoArray[$key]);
                    $reembolso->setEstabDocReembolso($estbleciemientoReembolsoArray[$key]);
                    $reembolso->setPtoEmiDocReembolso($ptoEmisionReembolsoArray[$key]);
                    $reembolso->setSecuencialDocReembolso($secuencialReembolsoArray[$key]);
                    $fechaModificada = str_replace("/", "-", $fechaReembolsoArray[$key]);
                    $fecha = new \DateTime($fechaModificada);
                    $reembolso->setFechaEmisionDocReembolso($fecha);
                    $reembolso->setNumeroautorizacionDocReemb($autorizacionReembolsoArray[$key]);

                    $baseImponibleReembolso = floatval($baseImponibleArray[$key]);
                    $baseImponibleSinIva = floatval($baseImponibleSinIvaArray[$key]);
                    $ivaReembolso = 0.00;
                    if ($baseImponibleReembolso > 0) {
                        $impuestoiva = floatval($impuesto[0]->getTarifa());
                        //$ivaReembolso = round($baseImponibleReembolso * 0.12, 2);
                        $ivaReembolso = round($baseImponibleReembolso * ($impuestoiva / 100), 2);
                    }
                    $reembolso->setBaseImponibleSinIvaReembolso($baseImponibleSinIva);
                    $reembolso->setBaseImponibleReembolso($baseImponibleReembolso);
                    $reembolso->setImpuestoReembolso($ivaReembolso);
                    $reembolso->setFactura($entity);
                    $entity->addReembolso($reembolso);
                }
            }
            $adicionalTipoVenta = new CampoAdicional();
            $adicionalTipoVenta->setNombre("Tipo venta");
            if($checkcontado === 'CREDITO'){
                $adicionalTipoVenta->setValor('Credito');
                
            }else{
                $adicionalTipoVenta->setValor('Contado');
            }
            $adicionalTipoVenta->setFactura($entity);
            $entity->addComposAdic($adicionalTipoVenta);

            $establecimiento = $ptoEmision[0]->getEstablecimiento();
            $emisor = $establecimiento->getEmisor();

            $entity->setEstado("CREADA");
            $entity->setAmbiente($emisor->getAmbiente());
            $entity->setTipoEmision($emisor->getTipoEmision());
            $entity->setSecuencial($secuencial);
            $entity->setClaveAcceso($this->claveAcceso($entity, $emisor, $establecimiento, $ptoEmision[0], $fechaEmision));
            $entity->setObservacion($observacion);
            $fechaModificada = str_replace("/", "-", $fechaEmision);
            $fecha = new \DateTime($fechaModificada);
            $entity->setFechaEmision($fecha);
            $cliente = $em->getRepository('FactelBundle:Cliente')->find($idCliente);
            if ($nuevoCliente) {
                $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
                if ($em->getRepository('FactelBundle:Cliente')->findBy(array("identificacion" => $identificacion, "emisor" => $emisorId)) != null) {
                    $this->get('session')->getFlashBag()->add(
                            'notice', "La identificaci�n del cliente ya se encuentra resgistrada. Utilice la opci�n de b�squeda"
                    );
                  
                        return $this->redirect($this->generateUrl('factura_new', array()));
                    
                }
                $cliente = new \FactelBundle\Entity\Cliente();

                $emisor = $em->getRepository('FactelBundle:Emisor')->find($emisorId);
                $cliente->setEmisor($emisor);
            }

            $cliente->setNombre($nombre);
            $cliente->setTipoIdentificacion($tipoIdentificacion);
            $cliente->setIdentificacion($identificacion);
            $cliente->setCelular($celular);
            $cliente->setCorreoElectronico($email);
            $cliente->setDireccion($direccion);
            $em->persist($cliente);
            $em->flush();


            $entity->setCliente($cliente);
            $entity->setEmisor($emisor);
            $entity->setEstablecimiento($establecimiento);
            $entity->setPtoEmision($ptoEmision[0]);

            $subTotalSinImpuesto = 0;
            //$subTotal12 = 0;
            //$subTotal0 = 0;
            $subTotaNoObjeto = 0;
            $subTotaExento = 0;
            $descuento = 0;
            $ice = 0;
            $irbpnr = 0;
            $iva12 = 0;
            $propina = 0;
            $valorTotal = 0;

            $idProductoArray = $request->request->get("idProducto");
            if ($idProductoArray == null) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "La factura debe contener al menos un producto"
                );
              
                    return $this->redirect($this->generateUrl('factura_new', array()));
                
            }
            $productos = $em->getRepository('FactelBundle:Producto')->findById($idProductoArray);
            if (count($productos) == 0) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Los productos solicitados para esta factura no se encuentran disponibles"
                );
              
                    return $this->redirect($this->generateUrl('factura_new', array()));
                
            }
            $subTotalSinImpuesto = 0;
            $subTotal = [];
            $iva = [];
            $impuestosactivos = $em->getRepository('FactelBundle:Plan')->findImpuestoactivos();
            foreach ($impuestosactivos as $impuestosacti) {
                // Convertir la tarifa en un número entero
                $int = intval($impuestosacti->getTarifa());
                // Usar la tarifa como clave en un array
                $subTotal[$int] = 0; // Aquí asignas 0 a cada tarifa en el array
                $iva[$int] = 0;
            }
            
            //$subTotal12 = 0;
            $subTotal0 = 0;
            $descuento = 0;

            $ice = 0;
        
            $cantidadArray = $request->request->get("cantidad");
            $codigoProductoArray = $request->request->get("codigoProducto");
            $nombreProductoArray = $request->request->get("nombreProducto");
            $precioArray = $request->request->get("precio");
            $descuentoArray = $request->request->get("descuento");
            $tieneivaArray = $request->request->get("tieneiva");
            $iceArray = $request->request->get("ice");
            $valorTotalSubsidio = 0.0;
            $valorTotalSubsidioSinIva = 0.0;
            $totalIva = 0;
            foreach ($productos as $producto) {
                $subsidio = 0.0;
                $facturaHasProducto = new FacturaHasProducto();
                $idProducto = $producto->getId();

                $facturaHasProducto->setProducto($producto);
                $impuestoIva = $producto->getImpuestoIVA();
                $impuestoICE = $producto->getImpuestoICE();
                $impuestoIRBPNR = $producto->getImpuestoIRBPNR();

                $cantidadArray = $request->request->get("cantidad");
                $descuentoArray = $request->request->get("descuento");
                $precioUnitario = $request->request->get("precio");

                $nombreProducto = $request->request->get("nombreProducto");
                $codigoProducto = $request->request->get("codigoProducto");
                $iceArray = $request->request->get("ice");
                $irbpnrArray = $request->request->get("irbpnr");
                $ivaproducto = $request->request->get("iva");
                
                $productovalidar = $em->getRepository("FactelBundle:Producto")->findBy(array(
                    "id" => $idProducto,
                    "establecimiento" => $ptoEmision[0]->getEstablecimiento()
                ));
                
                if (empty($productovalidar)) {
                    $this->get('session')->getFlashBag()->add(
                        'notice', "El producto seleccionado no pertenece al establecimiento actual."
                    );
                    return $this->redirect($this->generateUrl('factura_new'));
                }

                if($productovalidar[0]->getBien() == 1){

                        

                        
                        
                
                            
                            $cantidadanterior = intval($cantidadArray[$idProducto]);
                            $stock = $productovalidar[0]->getStock();
                            $nuevastock = $stock - $cantidadanterior;
                        if($nuevastock < 0 ){
                            $this->get('session')->getFlashBag()->add(
                                'notice', "El producto: ". $productovalidar[0]->getNombre() . ', no cuenta con el stock necesario para crearse, aumente la cantidad del producto'
                            );
                            // Conservar los datos del formulario
                            $formData = [
                                'fechaEmision' => $request->request->get('fechaEmision'),
                                'formaPago' => $request->request->get('formaPago'),
                                'plazo' => $request->request->get('plazo'), // Reemplaza 'nombre' con el nombre del campo en tu formulario
                                'nombre' => $request->request->get('nombre'),
                                'celular' => $request->request->get('celular'),
                                'email' => $request->request->get('email'),
                                'tipoIdentificacion' => $request->request->get('tipoIdentificacion'),
                                'identificacion' => $request->request->get('identificacion'),
                                'direccion' => $request->request->get('direccion'),
                            ];

                            $request->getSession()->set('formData', $formData);
                            
                                return $this->redirect($this->generateUrl('factura_new'));
                            
                        }
                            $productovalidar[0]->setStock($nuevastock);
                            $em->persist($productovalidar[0]);
                            $em->flush();
                            $this->registrarKardexVenta(
                                $em,
                                $productovalidar[0],
                                $entity->getEstablecimiento(),
                                $entity->getEstablecimiento()->getCodigo() . '-' . $entity->getPtoEmision()->getCodigo() . '-' . $entity->getSecuencial(),
                                $entity->getObservacion(),
                                $entity->getFechaEmision(),
                                floatval($cantidadanterior),
                                floatval($precioUnitario[$idProducto]),
                                floatval($cantidadanterior * floatval($precioUnitario[$idProducto])),
                                floatval($nuevastock),
                                $entity->getCliente()
                            );
                }

                $baseImponible = 0;
                if ($producto->getTieneSubsidio()) {
                    $subsidio = ($producto->getPrecioSinSubsidio() - floatval($precioUnitario[$idProducto])) * floatval($cantidadArray[$idProducto]);
                    $valorTotalSubsidioSinIva += $subsidio;
                }
                if ($impuestoIva != null) {
                    $impuesto = new Impuesto();
                    $impuesto->setCodigo("2");
                    //if($ivaincluido){
                        if($ivaproducto[$idProducto] == "0.0"){
                            $impuesto->setCodigoPorcentaje("0");
                        }else{
                            $impuesto->setCodigoPorcentaje($impuestoIva->getCodigoPorcentaje());
                        }
                    /*}else{
                        $impuesto->setCodigoPorcentaje($impuestoIva->getCodigoPorcentaje());
                    }*/
                    
                    $baseImponible = floatval($cantidadArray[$idProducto]) * floatval($precioUnitario[$idProducto]) - floatval($descuentoArray[$idProducto]);
                    $impuesto->setBaseImponible($baseImponible);
                    
                   
                        //dump($ivaproducto[$idProducto]);die;
                        if($producto->getImpuestoIVA()->getCodigoPorcentaje() == "0"){
                            $impuesto->setTarifa("0");
                            $impuesto->setValor(0.00);
                        }else{
                            $impuesto->setTarifa($impuestoIva->getTarifa());
                            $impuestotarifa = $impuestoIva->getTarifa();
                        }

                    
                    
                   
                        if ($producto->getImpuestoIVA()->getCodigoPorcentaje() =="0") {
                            $subTotal0 += $baseImponible;
                            $subTotal[0] += $baseImponible;
                        } else if ($producto->getImpuestoIVA()->getCodigoPorcentaje() == "6") {
                            $subTotaNoObjeto += $baseImponible;
                        } else if ($producto->getImpuestoIVA()->getCodigoPorcentaje() == "7") {
                            $subTotaExento += $baseImponible;
                        } else {
                            $impuestosactivos = $em->getRepository('FactelBundle:Plan')->findImpuestoactivos();
                            
                            // Inicializar arrays para subtotales e IVA
                            //$subtotales = [];
                            //$ivas = [];

                           
                            
                            foreach ($impuestosactivos as $impuestosacti) {
                                if ($producto->getImpuestoIVA()->getCodigoPorcentaje() == $impuestosacti->getCodigoPorcentaje()) {
                                    // Calcular el valor del impuesto

                                    
                                    $ivaporcen = ($impuestosacti->getTarifa() / 100);
                                    
                                    $impuesto->setValor(round(($baseImponible * $ivaporcen), 2));
                    
                                    // Obtener la tarifa como entero
                                    $int = intval($impuestosacti->getTarifa());
                    
                                    // Calcular el porcentaje de IVA
                                    
                                    
                                    // Usar la tarifa como clave en los arrays para subtotales e IVA
                                    /*if (!isset($subtotales[$int])) {
                                        $subtotales[$int] = 0;
                                    }
                                    if (!isset($ivas[$int])) {
                                        $ivas[$int] = 0;
                                    }*/
                                    // Actualizar los valores en los arrays
                                    $subTotal[$int] += $baseImponible;
                                    $iva[$int] += ($baseImponible * $ivaporcen);
                                    $totalIva += ($baseImponible * $ivaporcen);
                                }
                            }
                            
                            //$impuesto->setTarifa($impuestoIva->getTarifa());
                            //$impuesto->setValor(round((($baseImponible / $impuestotarifa) * 12) / 100, 2));
                            //$impuesto->setValor(round(($baseImponible * $impuestotarifa / 100), 2));
                            //$subTotal12 += $baseImponible / 1.15;
                            //$iva12 += (($baseImponible / 1.15) * 15) / 100;
                            //$iva12 += $baseImponible * $impuestotarifa / 100;
                            
                        }
                        
                        
                        $impuesto->setFacturaHasProducto($facturaHasProducto);
                        $facturaHasProducto->addImpuesto($impuesto);
                        $subTotalSinImpuesto += $baseImponible;
                        
                   
                }
                
                if ($impuestoICE != null) {
                    $impuesto = new Impuesto();
                    $impuesto->setCodigo("3");
                    $impuesto->setCodigoPorcentaje($impuestoICE->getCodigoPorcentaje());
                    $impuesto->setTarifa("0");
                    $impuesto->setBaseImponible($baseImponible);
                    $impuesto->setValor($iceArray[$idProducto]);

                    $impuesto->setFacturaHasProducto($facturaHasProducto);

                    $facturaHasProducto->addImpuesto($impuesto);
                    $ice += floatval($iceArray[$idProducto]);
                }

                if ($impuestoIRBPNR != null) {
                    $impuesto = new Impuesto();
                    $impuesto->setCodigo("5");
                    $impuesto->setCodigoPorcentaje($impuestoIRBPNR->getCodigoPorcentaje());
                    $impuesto->setTarifa("0");
                    $impuesto->setBaseImponible($baseImponible);
                    $impuesto->setValor($irbpnrArray[$idProducto]);

                    $impuesto->setFacturaHasProducto($facturaHasProducto);

                    $facturaHasProducto->addImpuesto($impuesto);
                    $irbpnr += floatval($irbpnrArray[$idProducto]);
                }
                $descuento += floatval($descuentoArray[$idProducto]);
                $facturaHasProducto->setCantidad($cantidadArray[$idProducto]);
                $facturaHasProducto->setPrecioUnitario($precioUnitario[$idProducto]);
                $facturaHasProducto->setDescuento($descuentoArray[$idProducto]);
                $facturaHasProducto->setValorTotal($baseImponible);
                $facturaHasProducto->setNombre($nombreProducto[$idProducto]);
                $facturaHasProducto->setCodigoProducto($codigoProducto[$idProducto]);
                $facturaHasProducto->setFactura($entity);
                if ($subsidio > 0) {
                    $facturaHasProducto->setPrecioSinSubsidio($producto->getPrecioSinSubsidio());
                }

                $detAdicional = new DetalleAdicional();
                $detAdicional->setFacturaHasProducto($facturaHasProducto);
                $detAdicional->setNombre('TipoDeVenta');
                if($checkcontado == 'true'){
                    $detAdicional->setValor('CREDITO');
                }else{
                    $detAdicional->setValor('CONTADO');
                }
                $facturaHasProducto->addDetallesAdicionale($detAdicional);

                $entity->addFacturasHasProducto($facturaHasProducto);
            }
            $entity->setFormaPago($formaPago);
            $entity->setIdFormaPago($idFormaPago);
            $obtenerfp = $em->getRepository('FactelBundle:FormaPago')->findById($idFormaPago);
            if($obtenerfp){
                $tipoperiodo = $obtenerfp[0]->getTipoperiodo();
                $tipo = $obtenerfp[0]->getTipo();
                $cantidadperiodo = $obtenerfp[0]->getCantidadperiodo();
                if($tipo == 'Credito'){
                    $fechaActualfechavence = new \DateTime();
                    if ($tipoperiodo === 'Dias') {
                        $fechaActualfechavence->modify('+' . $cantidadperiodo . ' days');
                    } elseif ($tipoperiodo === 'Meses') {
                        $fechaActualfechavence->modify('+' . $cantidadperiodo . ' months');
                    }
                    $entity->setFechavence($fechaActualfechavence);
                }
            }
            if ($plazo) {
                $entity->setPlazo($plazo);
            }
            $sumivas = 0;
            foreach ($iva as $ivassum) {
                $sumivas += floatval($ivassum);
            }
            //$importeTotal = floatval($subTotalSinImpuesto) - floatval($ice) - floatval($irbpnr) - $iva12;
            $importeTotal = floatval($subTotalSinImpuesto) - floatval($ice) - floatval($irbpnr) - $sumivas;
            
            /*if (isset($tarifaIva)) {
                $iva12 = round($subTotal12 * $tarifaIva / 100, 2);
            }*/
            //$entity->setTotalSinImpuestos($subTotalSinImpuesto);
            
            $entity->setTotalSinImpuestos($subTotalSinImpuesto);
            $entity->setSubtotal12(0);
            $entity->setSubtotal0(0);
            $entity->setSubtotaljson(json_encode($subTotal));
            $entity->setIva12(0);
            $entity->setIvajson(json_encode($iva));
            //$entity->setIva12($iva12);
            //$entity->setSubtotal0($subTotal0);
            //$entity->setSubtotal12($subTotal12);
            $entity->setSubtotalNoIVA($subTotaNoObjeto);
            $entity->setSubtotalExentoIVA($subTotaExento);
            $entity->setValorICE($ice);
            $entity->setValorIRBPNR($irbpnr);
            
            $entity->setTotalDescuento($descuento);
            $entity->setPropina(0);
            $importeTotal = floatval($subTotalSinImpuesto) + floatval($ice) + floatval($irbpnr) + $totalIva;
            
            $importeTotal = number_format( $importeTotal, 2, '.', '');
            
            $entity->setValorTotal($importeTotal);
            if ($valorTotalSubsidio > 0) {
                $valorTotalSubsidio = round($valorTotalSubsidio, 2);
                $valorTotalSinSubsidio = round($importeTotal + $valorTotalSubsidio, 2);
                $entity->setTotalSubsidio($valorTotalSubsidio);
                $entity->setTotalSinSubsidio($valorTotalSinSubsidio);
                $entity->setTotalSubsidioSinIva($valorTotalSubsidioSinIva);
            } else {
                $entity->setTotalSubsidio(0.00);
                $entity->setTotalSinSubsidio(0.00);
                $entity->setTotalSubsidioSinIva(0.00);
            }
     

            $em->persist($entity);
            $em->flush();
            if ($idFactura == null || $idFactura == '') {
                $ptoEmision[0]->setSecuencialFactura($ptoEmision[0]->getSecuencialFactura() + 1);
                $em->persist($ptoEmision[0]);
                $em->flush();
                if($idtipopago){
                    foreach ($idtipopago as $id) {
                        $saldotipopago = $request->request->get("saldo");
                        $abonotipopago = $request->request->get("abono");
                        $saldopendientetipopago = $request->request->get("saldopendiente");
                        $pagotipopago = $request->request->get("pago");
                        $referenciatipopagotipopago = $request->request->get("referenciatipopago");
            
                        $pagosfactura = new PagosFactura();
                        $em = $this->getDoctrine()->getManager();
                        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                        if ($ptoEmision != null && count($ptoEmision) > 0) {
                            $establecimiento = $ptoEmision[0]->getEstablecimiento();
                            $emisor = $establecimiento->getEmisor();
                        }
                        $pagosfactura->setEmisor($emisor);
                        $pagosfactura->setFactura($entity);
                        $fecha_actual = date("Y-m-d");
                        $fechaModificada = str_replace("/", "-", $fecha_actual);
                        $fecha = new \DateTime($fechaModificada);
                        $pagosfactura->setFecha($fecha);
                        $pagosfactura->setSaldo($saldotipopago[$id]);
                        $pagosfactura->setAbono($abonotipopago[$id]);
                        $pagosfactura->setUltimosaldo($saldopendientetipopago[$id]);
                        $pagosfactura->setMediopago($pagotipopago[$id]);
                        if($referenciatipopagotipopago[$id]){
                            $pagosfactura->setReferencia($referenciatipopagotipopago[$id]);
                        }
                        $numeroaut = $establecimiento->getCodigo().'-'.$ptoEmision[0]->getCodigo().'-'.$entity->getSecuencial();
                        $pagosfactura->setNumeroAutorizacion($numeroaut);
                        $em->persist($pagosfactura);
                        $em->flush();
                    }
                }
            }else{
                if($idtipopago){
                    $emtitity = $this->getDoctrine()->getManager();
                    $guardardatosanteriores = [];
                    foreach ($idtipopago as $id) {
                        $pagosfacturas = $emtitity->getRepository('FactelBundle:PagosFactura')->buscarpagosrealizados($entity->getId(),false);
                        if($pagosfacturas){
                            foreach ($pagosfacturas as $pagosfacturas) {
                                $guardardatosanteriores[] = [
                                    'id' => $pagosfacturas->getId(),
                                    'fecha' => $pagosfacturas->getFecha(),
                                    'fechavence' => $pagosfacturas->getFechavence(),
                                    'estado' => $pagosfacturas->getEstado(),
                                ];
                                $emtitity->remove($pagosfacturas);
                                $emtitity->flush();
                            }
                        }
                        $saldotipopago = $request->request->get("saldo");
                        $abonotipopago = $request->request->get("abono");
                        $saldopendientetipopago = $request->request->get("saldopendiente");
                        $pagotipopago = $request->request->get("pago");
                        $referenciatipopagotipopago = $request->request->get("referenciatipopago");
                
                        $pagosfactura = new PagosFactura();
                        $em = $this->getDoctrine()->getManager();
                        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                        if ($ptoEmision != null && count($ptoEmision) > 0) {
                            $establecimiento = $ptoEmision[0]->getEstablecimiento();
                            $emisor = $establecimiento->getEmisor();
                        }
                        $pagosfactura->setEmisor($emisor);
                        $pagosfactura->setFactura($entity);
                        $fecha_actual = date("Y-m-d");
                        $fechaModificada = str_replace("/", "-", $fecha_actual);
                        $fecha = new \DateTime($fechaModificada);
                        $fechaanterior = '';
                        $fechavenceanterior = '';
                        $estadoanterior = '';
                        //recorro los datos guardados y si el id coincide con el id de la tabla se toma el valor guardado de fecha y se lo asigna 
                        foreach ($guardardatosanteriores as $guardardatosanteriores) {
                            if($guardardatosanteriores['id'] == $id){
                                $fechaanterior = $guardardatosanteriores['fecha'];
                                $fechavenceanterior = $guardardatosanteriores['fechavence'];
                                $estadoanterior = $guardardatosanteriores['estado'];
                            }
                        }
                        if($fechaanterior != ''){
                            $pagosfactura->setFecha($fechaanterior);
                        }else{
                            $pagosfactura->setFecha($fecha);
                        }
                        if($fechavenceanterior != ''){
                            $pagosfactura->setFechavence($fechavenceanterior);
                        }
                        if($estadoanterior != ''){
                            $pagosfactura->setEstado($estadoanterior);
                        }
                        $pagosfactura->setSaldo($saldotipopago[$id]);
                        $pagosfactura->setAbono($abonotipopago[$id]);
                        $pagosfactura->setUltimosaldo($saldopendientetipopago[$id]);
                        $pagosfactura->setMediopago($pagotipopago[$id]);
                        if($referenciatipopagotipopago[$id]){
                            $pagosfactura->setReferencia($referenciatipopagotipopago[$id]);
                        }
                        $numeroaut = $establecimiento->getCodigo().'-'.$ptoEmision[0]->getCodigo().'-'.$entity->getSecuencial();
                        $pagosfactura->setNumeroAutorizacion($numeroaut);
                        $em->persist($pagosfactura);
                        $em->flush();
                        /*$pagofac = $em->getRepository('FactelBundle:PagosFactura')->findConsultarpagobyid($id);
                        if($pagofac){

                            $abonotipopago = $request->request->get("abono");
                            $referenciatipopagotipopago = $request->request->get("referenciatipopago");
                            $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                            if ($ptoEmision != null && count($ptoEmision) > 0) {
                                $emisor = $establecimiento->getEmisor();
                            }
                            $pagosfactura = new PagosFactura();
                            $pagosfactura = $pagofac;

                            $pagosfactura[0]->setEmisor($emisor);
                            $pagosfactura[0]->setFactura($entity);
                            $pagosfactura[0]->setAbono($abonotipopago[$id]);
                            $sal = floatval($pagosfactura[0]->getSaldo());
                            $pen = floatval($abonotipopago[$id]);
                            $tot = $sal - $pen;
                            $pagosfactura[0]->setUltimosaldo($tot);
                            $pagosfactura[0]->setReferencia($tot);
                            if($referenciatipopagotipopago[$id]){
                                $pagosfactura[0]->setReferencia($referenciatipopagotipopago[$id]);
                            }
                            $em->persist($pagosfactura[0]);
                            $em->flush();
                            
                        }else{
                            
                            $saldotipopago = $request->request->get("saldo");
                            $abonotipopago = $request->request->get("abono");
                            $saldopendientetipopago = $request->request->get("saldopendiente");
                            $pagotipopago = $request->request->get("pago");
                            $referenciatipopagotipopago = $request->request->get("referenciatipopago");
                
                            $pagosfactura = new PagosFactura();
                            $em = $this->getDoctrine()->getManager();
                            $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                            if ($ptoEmision != null && count($ptoEmision) > 0) {
                                $establecimiento = $ptoEmision[0]->getEstablecimiento();
                                $emisor = $establecimiento->getEmisor();
                            }
                            $pagosfactura->setEmisor($emisor);
                            $pagosfactura->setFactura($entity);
                            $fecha_actual = date("Y-m-d");
                            $fechaModificada = str_replace("/", "-", $fecha_actual);
                            $fecha = new \DateTime($fechaModificada);
                            $pagosfactura->setFecha($fecha);
                            $pagosfactura->setSaldo($saldotipopago[$id]);
                            $pagosfactura->setAbono($abonotipopago[$id]);
                            $pagosfactura->setUltimosaldo($saldopendientetipopago[$id]);
                            $pagosfactura->setMediopago($pagotipopago[$id]);
                            if($referenciatipopagotipopago[$id]){
                                $pagosfactura->setReferencia($referenciatipopagotipopago[$id]);
                            }
                            $numeroaut = $establecimiento->getCodigo().'-'.$ptoEmision[0]->getCodigo().'-'.$entity->getSecuencial();
                            $pagosfactura->setNumeroAutorizacion($numeroaut);
                            $em->persist($pagosfactura);
                            $em->flush();
                        }*/
                    }
                }
                
            }
            //$this->funtionCrearXmlPDF($entity->getId());
          
                return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
            
        } else {
            throw $this->createNotFoundException('El usuario del sistema no tiene asignado un Punto de Emision.');
        }
    }

    /**
     * Creates a new Factura entity.
     *
     * @Route("/descargar/{id}/{type}", name="factura_descargar")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function descargarAction($id, $type = "zip") {
        $em = $this->getDoctrine()->getManager();
        $factura = new Factura();
        $factura = $em->getRepository('FactelBundle:Factura')->findFacturaById($id);

        $archivoName = $factura->getNombreArchivo();
        $pathXML = $factura->getEmisor()->getDirDocAutorizados() . DIRECTORY_SEPARATOR . $factura->getCliente()->getIdentificacion() . DIRECTORY_SEPARATOR . $archivoName . ".xml";
        $pathPDF = $factura->getEmisor()->getDirDocAutorizados() . DIRECTORY_SEPARATOR . $factura->getCliente()->getIdentificacion() . DIRECTORY_SEPARATOR . $archivoName . ".pdf";
        if ($type == "zip") {
            $zip = new \ZipArchive();
            $zipDir = "../web/zip/" . $archivoName . '.zip';
            $zip->open($zipDir, \ZipArchive::CREATE);

            if (file_exists($pathXML)) {
                $zip->addFromString(basename($pathXML), file_get_contents($pathXML));
            }
            if (file_exists($pathPDF)) {
                $zip->addFromString(basename($pathPDF), file_get_contents($pathPDF));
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
        } else if ($type == "pdf") {
            $response = new Response();
//then send the headers to foce download the zip file
            $response->headers->set('Content-Type', 'application/pdf');
            $response->headers->set('Content-Disposition', 'attachment; filename="' . basename($pathPDF) . '"');
            $response->headers->set('Pragma', "no-cache");
            $response->headers->set('Expires', "0");
            $response->headers->set('Content-Transfer-Encoding', "binary");
            $response->sendHeaders();
            $response->setContent(readfile($pathPDF));
            return $response;
        }
    }

    /**
     * Displays a form to create a new Factura entity.
     *
     * @Route("/nueva", name="factura_new")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     * @Template()
     */
    public function newAction() {
        $em = $this->getDoctrine()->getManager();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        $impuesto = $em->getRepository('FactelBundle:Plan')->findImpuestoactivos();
        if ($ptoEmision != null && count($ptoEmision) > 0) {
            $banderadisabled = true;
        
            $formapago = $em->getRepository('FactelBundle:FormaPago')->findAll();
            return array(
                'pto' => $ptoEmision,
                'impuestoiva' => $impuesto[0],
                'impuestosiva' => $impuesto,
                'formapago' => $formapago,
                'banderadisabled' => $banderadisabled
            );
        } else {
            throw $this->createNotFoundException('El usuario del sistema no tiene asignado un Punto de Emision.');
        }
    }

    /**
     * @Route("/cargar", name="facturas_load")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function cargarFacturaAction() {
        $form = $this->createFacturaMasivaForm();
        $em = $this->getDoctrine()->getManager();
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $entities = $em->getRepository('FactelBundle:CargaArchivo')->findBy(array("type" => "FACTURA", "emisor" => $emisorId), array('createdAt' => 'DESC'));
        return array(
            'form' => $form->createView(),
            'entities' => $entities
        );
    }

    /**
     * @Route("/cargar/error/{id}", name="facturas_load_errors")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     */
    public function cargarFacturaErrorAction($id) {
        $form = $this->createFacturaMasivaForm();
        $em = $this->getDoctrine()->getManager();
        $cargaArchivo = $em->getRepository('FactelBundle:CargaArchivo')->find($id);
        $errors = [];
        $cargaArchivoErrors = $cargaArchivo ? $cargaArchivo->getErrors() : [];
        foreach ($cargaArchivoErrors as $error) {
            $errors[] = $error->getMessage();
        }
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $entities = $em->getRepository('FactelBundle:CargaArchivo')->findBy(array("type" => "FACTURA", "emisor" => $emisorId), array('createdAt' => 'DESC'));
        return $this->render("FactelBundle:Factura:cargarFactura.html.twig", array('form' => $form->createView(),
                    'entities' => $entities, "errors" => $errors));
    }

    /**
     * Finds and displays a Factura entity.
     *
     * @Route("/{id}", name="factura_show")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Factura')->findFacturaById($id);
        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Factura entity.');
        }
        $pago = $em->getRepository('FactelBundle:PagosFactura')->findPagosFacturaById($id);
        $impuesto = $em->getRepository('FactelBundle:ImpuestoIVA')->findAll();
        $tarifafactura = 0;
        $facturapago = $em->getRepository('FactelBundle:PagosFactura')->buscarpagosrealizados($entity->getId(),false);
        $tienecredito = false;
        if($facturapago){
            $tienecredito = true;
        }
        foreach ($entity->getFacturasHasProducto() as $facturahasproducto) {
            foreach ($facturahasproducto->getImpuestos() as $impuestos) {
                if($impuestos->getTarifa() > 0){
                    $tarifafactura = $impuestos->getTarifa();
                }
            }
        }
        $subtotalmostrar = json_decode($entity->getSubtotaljson(), true);
        $ivamostrar = json_decode($entity->getIvajson(), true);
        return array(
            'entity' => $entity,
            'impuestoiva' => $impuesto[0],
            'tarifafactura' => $tarifafactura,
            'pago' => $pago,
            'tienecredito' => $tienecredito,
            'subtotalmostrar' => $subtotalmostrar,
            'ivamostrar' => $ivamostrar,
        );
    }

    /**
     * Displays a form to edit an existing Factura entity.
     *
     * @Route("/{id}/editar", name="factura_edit")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Factura')->findFacturaById($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Factura entity.');
        }
        if ($entity->getEstado() == "AUTORIZADO" || $entity->getEstado() == "ERROR") {
            $this->get('session')->getFlashBag()->add(
                    'notice', "Solo puede ser editada la factura en estado: NO AUTORIZADO, DEVUELTA y PROCESANDOSE"
            );
            return $this->redirect($this->generateUrl('factura_show', array('id' => $entity->getId())));
        }
        $impuesto = $em->getRepository('FactelBundle:ImpuestoIVA')->findAll();
        $pagos = $em->getRepository('FactelBundle:PagosFactura')->findPagosFacturaById3($id);
        
        $formapago = $em->getRepository('FactelBundle:FormaPago')->findAll();
        $impuesto = $em->getRepository('FactelBundle:Plan')->findImpuestoactivos();
        $subtotalmostrar = json_decode($entity->getSubtotaljson(), true);
        $ivamostrar = json_decode($entity->getIvajson(), true);
        return array(
            'entity' => $entity,
            'impuestoiva' => $impuesto[0],
            'impuestosiva' => $impuesto,
            'pago' => $pagos,
            'formapago' => $formapago,
            'subtotalmostrar' => $subtotalmostrar,
            'ivamostrar' => $ivamostrar,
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
     * Deletes a Factura entity.
     *
     * @Route("/{id}", name="factura_delete")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("DELETE")
     */
    public function deleteAction(Request $request, $id) {
        $form = $this->createDeleteForm($id);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $entity = $em->getRepository('FactelBundle:Factura')->find($id);

            if (!$entity) {
                throw $this->createNotFoundException('Unable to find Factura entity.');
            }

            $em->remove($entity);
            $em->flush();
        }

        return $this->redirect($this->generateUrl('factura'));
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

       /**
     * Lists all Cliente entities.
     *
     * @Route("/agregarnuevopago", name="agregarnuevopago")
     * @Method("POST")
     */
    public function agregarnuevopagoAction(Request $request)
    {
        
        $pagosfactura = new PagosFactura();
        $em = $this->getDoctrine()->getManager();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        $id = $request->request->get("idfactura");
        $factura = $em->getRepository('FactelBundle:Factura')->findFacturaById($id);
        
        if ($ptoEmision != null && count($ptoEmision) > 0) {
            $establecimiento = $ptoEmision[0]->getEstablecimiento();
            $emisor = $establecimiento->getEmisor();
        }
        $pagosfactura->setEmisor($emisor);
        $pagosfactura->setFactura($factura);
        $fechaModificada = str_replace("/", "-", $request->request->get("fecha"));
        $fecha = new \DateTime($fechaModificada);
        $pagosfactura->setFecha($fecha);
        $fechavenceModificada = str_replace("/", "-", $request->request->get("fechavence"));
        $fechavence = new \DateTime($fechavenceModificada);
        $pagosfactura->setFechavence($fechavence);
        
        $fechavencida = new \DateTime($fechavenceModificada); // Ejemplo de fecha vencida
        $fechaActual = new \DateTime(); // Fecha actual

        if ($fechavencida < $fechaActual) {
            $pagosfactura->setEstado('VENCIDA');
        } else {
            $pagosfactura->setEstado('PENDIENTE');
        }

        $pagosfactura->setSaldo($request->request->get("saldo"));
        $pagosfactura->setAbono($request->request->get("abono"));
        $pagosfactura->setUltimosaldo($request->request->get("ultimo_saldo"));
        $pagosfactura->setMediopago($request->request->get("medio_pago"));
        if($request->request->get("referencia")){
            $pagosfactura->setReferencia($request->request->get("referencia"));
        }
        $pagosfactura->setNumeroAutorizacion($request->request->get("numero_autorizacion"));
        if($request->request->get("num_retencion")){
            $pagosfactura->setNumeroRetencion($request->request->get("num_retencion"));
        }
        
        $em->persist($pagosfactura);
        $em->flush();

        $arr = array(
            "estado" => "exitoso"
        );

        $post_data = json_encode($arr);
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

      /**
     * Lists all Cliente entities.
     *
     * @Route("/editarpago", name="editarpago")
     * @Method("POST")
     */
    public function editarpagoAction(Request $request)
    {
        $pagosfactura = new PagosFactura();
        $em = $this->getDoctrine()->getManager();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        $id = $request->request->get("idpago");
        
        $pagosfactura = $em->getRepository('FactelBundle:PagosFactura')->findOneById($id);
        
        $fechaModificada = str_replace("/", "-", $request->request->get("fecha"));
        $fecha = new \DateTime($fechaModificada);
        $pagosfactura->setFecha($fecha);

        $fechavenceModificada = str_replace("/", "-", $request->request->get("fechavence"));
        $fechavence = new \DateTime($fechavenceModificada);
        $pagosfactura->setFechavence($fechavence);
        
        $fechavencida = new \DateTime($fechavenceModificada); // Ejemplo de fecha vencida
        $fechaActual = new \DateTime(); // Fecha actual

        if ($fechavencida < $fechaActual) {
            $pagosfactura->setEstado('VENCIDA');
        } else {
            $pagosfactura->setEstado('PENDIENTE');
        }
        /*$pagosfactura->setSaldo($request->request->get("saldo"));
        $pagosfactura->setAbono($request->request->get("abono"));
        $pagosfactura->setUltimosaldo($request->request->get("ultimo_saldo"));*/
        $pagosfactura->setMediopago($request->request->get("medio_pago"));
        if($request->request->get("referencia")){
            $pagosfactura->setReferencia($request->request->get("referencia"));
        }
        //$pagosfactura->setNumeroAutorizacion($request->request->get("numero_autorizacion"));
        if($request->request->get("num_retencion")){
            $pagosfactura->setNumeroRetencion($request->request->get("num_retencion"));
        }
        
        $em->persist($pagosfactura);
        $em->flush();

        $arr = array(
            "estado" => "exitoso"
        );

        $post_data = json_encode($arr);
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }


  


    /**
     * 
     * @Route("/buscar_pagosfactura", name="buscar_pagosfactura")
     * @Secure(roles="ROLE_EMISOR_ADMIN,ROLE_EMISOR")
     * @Method("POST")
     */

     public function buscar_pagosfactura()
     {
         
         setlocale(LC_TIME, 'es_ES');
         $id = $_POST['id'];
         $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
         $em = $this->getDoctrine()->getManager();
         
         $entities = $em->getRepository('FactelBundle:PagosFactura')->buscarpagosrealizados($id, $emisorId);
         
         $productoArray = array();
         $i = 0;
         $a = 0;
         if($entities){
             foreach ($entities as $entity) {
                 foreach ($entity->getFecha() as $fecha) {
                     if($a == 0){
                         $fechamovimiento =  strtotime($fecha);
                         
                         $f = \DateTime::createFromFormat('!m', date("m", $fechamovimiento));
                         $mes = strftime("%B", $f->getTimestamp());
                         $dia2 = strftime("%A", $f->getTimestamp());
                         $dia3 = strftime("%a", $f->getTimestamp());
                         
                         $dia = date("d", $fechamovimiento);                    
                         $anio = date("Y", $fechamovimiento);
                         $hora = date("H", $fechamovimiento);
                         $minutos = date("i", $fechamovimiento);
                         $segundos = date("s", $fechamovimiento);
                     }     
                     $a++;
                 }
                 if($dia3 == "mi."){
                     $fechadefinitiva = 'miercoles, ' .$dia.' '.$mes.' '.$anio;
                 }else{
                     $fechadefinitiva = utf8_encode($dia2.', ' .$dia.' '.$mes.' '.$anio);
                 }
         
                 $productoArray[$i] = [$fechadefinitiva, $entity->getMediopago(), $entity->getAbono(), $entity->getReferencia() != null ? $entity->getReferencia(): '' ,  $entity->getNumeroAutorizacion(),  $entity->getNumeroRetencion() != null ? $entity->getNumeroRetencion() : '',$entity->getId()];
                 //$productoArray[$i] =  [$entity->getId(), $entity->getCodigoPrincipal(), $entity->getCodigoAuxiliar(), $entity->getNombre(), $entity->getPrecioUnitario(), $iva, $ice, $IRBPNR, $tarifa];
                 $i++;
             }
         }
         
         $post_data = json_encode($productoArray);
         return new Response($post_data, 200, array('Content-Type' => 'application/json'));
          //return new Response($post_data, 200, array('Content-Type' => 'application/json'));        
    }

    /**
    * 
    * @Route("/buscarpagosporid", name="buscarpagosporid")
    * @Secure(roles="ROLE_EMISOR_ADMIN,ROLE_EMISOR")
    * @Method("POST")
    */

    public function buscarpagosporid()
    {
        $id = $_POST['id'];
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
 
        $em = $this->getDoctrine()->getManager();
 
        $entities = $em->getRepository('FactelBundle:PagosFactura')->findbuscarPagosFacturaById($id, $emisorId);
        $productoArray = array();
        $i = 0;
        $a =0;
        $b = 0;
        foreach ($entities as $entity) {
            //dump($entity);die;
            foreach ($entity->getFecha() as $fecha) {
                if($a == 0){
                    $fechamovimiento =  strtotime($fecha);
                    $f = \DateTime::createFromFormat('!m', date("m", $fechamovimiento));
                    //$mes = strftime("%B", $f->getTimestamp());
                    //$dia2 = strftime("%A", $f->getTimestamp());
                    $mes = date("m",  $fechamovimiento);
                    $dia = date("d", $fechamovimiento);                    
                    $anio = date("Y", $fechamovimiento);
                    $hora = date("H", $fechamovimiento);
                    $minutos = date("i", $fechamovimiento);
                    $segundos = date("s", $fechamovimiento);
                }     
                $a++;
            }
            $fechadefinitiva = $anio.'/'.$mes.'/'.$dia;
            $fechavencedefinitiva = 'sin asignar';
            if($entity->getFechavence() != null){
                foreach ($entity->getFechavence() as $fechavence) {
                    if($b == 0){
                        $fechavencemovimiento =  strtotime($fechavence);
                        $fv = \DateTime::createFromFormat('!m', date("m", $fechavencemovimiento));
                        //$mes = strftime("%B", $f->getTimestamp());
                        //$dia2 = strftime("%A", $f->getTimestamp());
                        $mesv = date("m",  $fechavencemovimiento);
                        $diav = date("d", $fechavencemovimiento);                    
                        $aniov = date("Y", $fechavencemovimiento);
                        $horav = date("H", $fechavencemovimiento);
                        $minutosv = date("i", $fechavencemovimiento);
                        $segundosv = date("s", $fechavencemovimiento);
                    }     
                    $b++;
                }
                $fechavencedefinitiva = $aniov.'/'.$mesv.'/'.$diav;
            }
            $dt = new \DateTime($fechadefinitiva);
            $productoArray[$i] = [$entity->getId(), $fechadefinitiva, $entity->getSaldo(), $entity->getAbono(), $entity->getUltimosaldo(), $entity->getMediopago(), $entity->getReferencia(),$entity->getNumeroAutorizacion(),$entity->getNumeroRetencion(),$fechavencedefinitiva];
             //$productoArray[$i] =  [$entity->getId(), $entity->getCodigoPrincipal(), $entity->getCodigoAuxiliar(), $entity->getNombre(), $entity->getPrecioUnitario(), $iva, $ice, $IRBPNR, $tarifa];
            $i++;
        }
         $post_data = json_encode($productoArray);
         return new Response($post_data, 200, array('Content-Type' => 'application/json'));
         //return new Response($post_data, 200, array('Content-Type' => 'application/json'));        
    }

    /**
    * 
    * @Route("/realizar_pagos_modulo", name="realizar_pagos_modulo")
    * @Secure(roles="ROLE_EMISOR_ADMIN,ROLE_EMISOR")
    * @Method("POST")
    */

    public function realizar_pagos_modulo()
    {
        $id = $_POST['id'];
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
 
        $em = $this->getDoctrine()->getManager();
        $entities = $em->getRepository('FactelBundle:PagosFactura')->findPagosFacturaById2($id);
        $productoArray = array();
        $i = 0;
        $a =0;
        if($entities->getUltimosaldo() == null){
            $ultimosaldo = $entities->getFactura()->getValorTotal();
        }else{
            $ultimosaldo = $entities->getUltimosaldo();
        }
        
        $numero = $entities->getFactura()->getEstablecimiento()->getCodigo() . '-' . $entities->getFactura()->getPtoEmision()->getCodigo() .  '-' . $entities->getFactura()->getSecuencial();
        $productoArray = array('idfactura'=>$entities->getFactura()->getId(),
                               'ultimosaldo' => $ultimosaldo,
                               'numero' => $numero);
         $post_data = json_encode($productoArray);
         return new Response($post_data, 200, array('Content-Type' => 'application/json'));
         //return new Response($post_data, 200, array('Content-Type' => 'application/json'));   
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
        return __DIR__ . '/../../../web/upload';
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
     * @Route("/factura_enviar", name="factura_enviar")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("POST")
     */

    public function factura_enviar() {

        $em = $this->getDoctrine()->getManager();
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        //dump($emisorId);die;
        $meta = $em->getRepository('FactelBundle:Factura')->meta($emisorId);
        $fechaini = $em->getRepository('FactelBundle:Factura')->fechaini($emisorId);
        $fechafin = $em->getRepository('FactelBundle:Factura')->fechafin($emisorId);
        $cantidadfactura = $em->getRepository('FactelBundle:Factura')->cantidadFacturaautorizadas($emisorId,$fechaini,$fechafin);
        //$cantidadfactura = 0;
        $em = $this->getDoctrine()->getManager();
        $emisor = new Emisor();
        $emisor = $em->getRepository('FactelBundle:Factura')->emisoryplan($emisorId);
        if($emisor != null ){
            $emisor->setCantidadFactura($emisor->getPlan()->getCantComprobante()-$cantidadfactura);
            $em->persist($emisor);
            $em->flush();
    
            $array = array(
                'entity' => $cantidadfactura,
                'meta' => $meta
            );
        }else{
            $array = array(
                'entity' => false,
                'meta' => $meta);
        }
        $post_data = json_encode($array);
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));     
    }

    /**
     * 
     * @Route("/buscar_codigo", name="buscar_codigo")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("POST")
     */

     public function buscar_codigo() {
        $codigo = $_POST['codigo']; 
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        
        $em = $this->getDoctrine()->getManager();

        $entities = $em->getRepository('FactelBundle:Producto')->buscarcodigo($codigo,$emisorId);
        $productoArray = array();
        $i=0;
        foreach ($entities as $entity) {
            $iva = $entity->getImpuestoIVA()->getcodigoPorcentaje();
            $tarifa = $entity->getImpuestoIVA()->getTarifa();
            $ice = $entity->getImpuestoICE();
            if ($ice != null) {
                $ice = true;
            } else {
                $ice = false;
            }

            $stock = $entity->getStock();
            $IRBPNR = $entity->getImpuestoIRBPNR();
            if ($IRBPNR != null) {
                $IRBPNR = true;
            } else {
                $IRBPNR = false;
            }
            $bien = $entity->getBien();
            $productoArray[$i] = [$entity->getId(), $entity->getCodigoPrincipal(), $entity->getCodigoAuxiliar(),$entity->getNombre(), $entity->getPreciounitario(), $stock, $iva, $ice, $IRBPNR, $tarifa, $entity->getTieneSubsidio(), $entity->getPrecioSinSubsidio(),$bien];
            //$productoArray[$i] =  [$entity->getId(), $entity->getCodigoPrincipal(), $entity->getCodigoAuxiliar(), $entity->getNombre(), $entity->getPrecioUnitario(), $iva, $ice, $IRBPNR, $tarifa];
            $i++;
        }
        $post_data = json_encode($productoArray);
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
        //return new Response($post_data, 200, array('Content-Type' => 'application/json'));        
    }

    private function registrarKardexVenta($em, $producto, $establecimiento, $numero, $observacion, $fecha, $cantidad, $precioVenta, $valorTotal, $stockActual, $cliente = null) {
        $tipo = $em->getRepository('FactelBundle:TipoMovimiento')->findOneBy(array('tipo' => 'VENTA'));
        if (!$tipo) {
            $tipo = new TipoMovimiento();
            $tipo->setTipo('VENTA');
            $em->persist($tipo);
            $em->flush();
        }

        $kardex = new Kardex();
        $kardex->setTipo($tipo);
        $kardex->setCodigoproducto($producto);
        $kardex->setEstablecimiento($establecimiento);
        $kardex->setNum($numero);
        $kardex->setObservacion($observacion);
        $kardex->setFechaEmision($fecha);
        $kardex->setCantidad($cantidad);
        $kardex->setPrecioventa($precioVenta);
        $kardex->setValortotal($valorTotal);
        $kardex->setStockActual($stockActual);
        $kardex->setCosto(floatval($producto->getCostoP()));
        $kardex->setCostop(floatval($producto->getCostoP()));
        if ($cliente) {
            $kardex->setCliente($cliente);
        }
        $em->persist($kardex);
        $em->flush();
    }
}
