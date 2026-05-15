<?php

namespace FactelBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;
use FactelBundle\Entity\Kardex;
use FactelBundle\Entity\TipoMovimiento;
use Symfony\Component\HttpFoundation\Request;
use FactelBundle\Entity\Compra;
use FactelBundle\Entity\Producto;
use FactelBundle\Entity\PagosCompra;
use FactelBundle\Entity\DetalleCompra;

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Compra controller.
 *
 * @Route("/comprobantes/compra")
 */
class CompraController extends Controller {

    /**
     * Lists all Emisor entities.
     *
     * @Route("/", name="compra")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {

        return array();
    }

    /**
     * @Route("/cargacompratxtcompra", name="cargacompratxtcompra")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function cargacompratxtAction() {
        $form = $this->createCompratxtForm();
        
        return array(
            'form' => $form->createView(),
        );
    }

        /**
     * Lists all Compra entities.
     *
     * @Route("/comprasidentificacion", name="all_compra_identificacion")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function comprasidentificacionAction() {
        $identificacion = $_GET['identificacion'];
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        }
        $count = $em->getRepository('FactelBundle:Compra')->cantidadComprasidentificacion($identificacion,$idPtoEmision, $emisorId);
        $entities = $em->getRepository('FactelBundle:Compra')->findComprasidentificacion($identificacion, $idPtoEmision, $emisorId);
        
        $facturaArray = array();
        $datosFormateados = [];
        $i = 0;
        foreach ($entities as $entity) {
            $fechaAutorizacion = "";
            $fechaAutorizacion = $entity->getFechaAutorizacion() != null ? $entity->getFechaAutorizacion()->format("d/m/Y H:i:s") : "";
            //if($entity->getEstado() != 'ANULADA' && $entity->getEstado() != 'NO AUTORIZADO'){
                $datosFormateados[] = [
                    'id' => $entity->getId(),
                    'secuencial' => $entity->getNumeroFactura(),
                    'nombrecliente' => $entity->getProveedores()->getNombre(),
                    'fehcaemision' =>  $entity->getFechaEmision()->format("d/m/Y"),
                    'fechaautorizacion' => $fechaAutorizacion,
                    'valortotal' =>  $entity->getValorTotal(),
                    'estado' =>  'sin estado',
                    'numautorizacion' =>  $entity->getNumeroAutorizacion(),
                ];
                
            //}
            /*$facturaArray[$i] = [$entity->getId(), $entity->getEstablecimiento()->getCodigo() . "-" . $entity->getPtoEmision()->getCodigo() . "-" . $entity->getSecuencial(), $entity->getCliente()->getNombre(), $entity->getFechaEmision()->format("d/m/Y"), $fechaAutorizacion, $entity->getValorTotal(), $entity->getEstado(), $entity->getCliente()->getCelular(),
                                $entity->getCliente()->getCorreoElectronico(),$entity->getCliente()->getTipoIdentificacion(),$entity->getCliente()->getIdentificacion(),$entity->getCliente()->getDireccion(),$entity->getCliente()->getId(),$entity->getObservacion()];
            $i++;*/
        }

        /*$arr = array(
            'aaData' => $facturaArray
        );*/
        $respuesta = ["data" => $datosFormateados];
        $post_data = json_encode($respuesta);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

     /**
     * 
     * @Route("/listarproductoencreditorecibida", name="listarproductoencreditorecibida")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("POST")
     */
    public function listarproductoencreditorecibida() { 
        $id =$_POST['id']; 
        $em = $this->getDoctrine()->getManager();
        //$emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        
        $entities = $em->getRepository('FactelBundle:Producto')->buscarproductoporidcreditorecibida($id);        
        $facturaArray = array();
        $i=0;

        foreach ($entities as $entity) {
            
            if($entity[1] != NULL){
                $producto = $em->getRepository('FactelBundle:Producto')->findOneBy(array('id' => $entity[1]));
            }else{
                $producto = $em->getRepository('FactelBundle:Producto')->findOneBy(array('id' => $entity[5]));
            }

            
            
            $facturaArray[$i] = [$producto->getId(), $producto->getCodigoPrincipal(),$producto->getCodigoAuxiliar(),$producto->getNombre(),$entity[2],$producto->getImpuestoIVA()->getCodigoPorcentaje(),$producto->getImpuestoICE() != null ? true : false,$producto->getImpuestoIRBPNR() != null ? true : false,$producto->getImpuestoIVA()->getTarifa(),$producto->getTieneSubsidio(),$producto->getPrecioSinSubsidio(),$entity[3],$entity[4]];   
            $i++;
        }
        $post_data = json_encode($facturaArray);
        
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));        
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/compras", name="all_compra")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function comprasAction() {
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
        $idEstablecimiento = null;
        $userId = $this->get("security.context")->gettoken()->getuser()->getId();
        $user = $em->getRepository('FactelBundle:User')->find($userId);
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $user->getEmisor()->getId();
        } else {
            $idEstablecimiento = $user->getPtoEmision()->getEstablecimiento()->getId();
        }
        $count = $em->getRepository('FactelBundle:Compra')->cantidadCompras($idEstablecimiento, $emisorId);
        $entities = $em->getRepository('FactelBundle:Compra')->findCompras($sSearch, $iDisplayStart, $iDisplayLength, $idEstablecimiento, $emisorId);
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Compra')->findCompras($sSearch, $iDisplayStart, 1000000, $idEstablecimiento, $emisorId));
        }
        $compraArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $fechaEmision = $entity->getFechaEmision()->format("d/m/Y");
            $proveedor = $entity->getNombreComercialProveedor() != null ? $entity->getNombreComercialProveedor() : $entity->getRazonSocialProveedor();
            $compraArray[$i] = [$entity->getId(), $entity->getNumeroFactura(),
                $proveedor, $entity->getIdentificacionProveedor(),
                $fechaEmision, $entity->getSubTotalIva12(),
                $entity->getSubTotalIva0(),
                $entity->getIva12(),
                $entity->getValorICE(),
                $entity->getValorTotal(),
                $entity->getFacturaFisica() ? "SI" : "NO"];
            $i++;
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
     * Creates a new Factura entity.
     *
     * @Route("/ticket_cuentasxpagar_compra/{id}", name="generar_ticket_cuentasxpagar_compra")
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
        
        $entity = $em->getRepository('FactelBundle:PagosCompra')->findPagosCompraByIdcuentasxpagar($id);
        
        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Pagos Pagos Compra entity.');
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

        $html = $this->renderView('FactelBundle:Compra:ticketcuentasxpagar.html.twig', [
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
     * @Route("/ticket_cuentasxpagar_comprapagostotales", name="generar_ticket_cuentasxpagar_comprapagostotales")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function ticketcuentasxpagarpagostotalesAccion($id = null) {
        $selectedItems = $_GET['selectedItems'];
        $sumatotal = 0;

        $compras = json_decode($selectedItems);
        foreach ($compras as $com) {
            $cliente = $com->cliente;
            $fecha = $com->fecha;
            $sumatotal = $sumatotal + $com->saldo;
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
        
        $entity = $em->getRepository('FactelBundle:PagosCompra')->findPagosCompraByIdcuentasxpagar($id);
        
        $html = $this->renderView('FactelBundle:Compra:ticketcuentasxpagartotales.html.twig', [
            'title' => "Welcome to our PDF Test",
            'selectedItems' => $compras,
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
     * Creates a new Factura entity.
     *
     * @Route("/eliminar/{id}", name="compra_eliminar")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function eliminarAccion($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Compra')->find($id);
        if (!$entity) {
            throw $this->createNotFoundException('No existe la compra con ID = ' + $id);
        }
        foreach ($entity->getDetallesCompra() as $detalleCompra) {
            $em->remove($detalleCompra);
        }
        $em->remove($entity);
        $em->flush();
        return $this->redirect($this->generateUrl('compra'));
    }

    /**
     * @Route("/nueva", name="compra-nueva")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     * @Template()
     */
    public function cargarCompraAction() {
        $form = $this->createCompraForm();
        $em = $this->getDoctrine()->getManager();
        $impuesto = $em->getRepository('FactelBundle:Plan')->findImpuestoactivos();
        if(isset($_GET['cargarcompra'])){
            $_SESSION["cargarcompra"] = '';
        }
        if (!empty($_SESSION["cargarcompra"])) {
            $cargarcompra = $_SESSION["cargarcompra"];
            $proveedor = $em->getRepository('FactelBundle:Proveedores')->findById($cargarcompra['compra']['Proveedoresid']);
            $proveedor = $proveedor[0];
            $idultimo = $em->getRepository('FactelBundle:Producto')->findLastId();
            $idultimo = $idultimo[0]['id'];
        }else {
            $cargarcompra = '';
            $proveedor = '';
            $idultimo = '';
        }
        $formapago = $em->getRepository('FactelBundle:FormaPago')->findAll();
        return array(
            'cargarcompra' => $cargarcompra,
            'proveedor' => $proveedor,
            'form' => $form->createView(),
            'impuestoiva' => $impuesto[0],
            'impuestosiva' => $impuesto,
            'idultimo' => $idultimo,
            'formapago' => $formapago
        );
    }



    /**
     *
     * @Route("/guardar-compra-fisica", name="guardar-compra-fisica")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     */
    public function createCompraFisicaAction(Request $request) {
        
        $fechaEmision = $request->request->get("fechaEmision");
        $numeroFactura = $request->request->get("numeroFactura");
        $numeroAutorizacion = $request->request->get("numeroAutorizacion");

        $nombre = $request->request->get("nombre");
        $identificacion = $request->request->get("identificacion");
        $direccion = $request->request->get("direccion");

        $idCompra = $request->request->get("idCompra");
        $tarifacompra = $request->request->get("tarifacompra");

        $checkcontado = $request->request->get("checkcontado");
        $idtipopago = $request->request->get("idtipopago");
        $idFormaPago = $request->request->get("idFormaPago");
        $formaPago = $request->request->get("formaPago");

        $ruta = $idCompra != null && $idCompra != '' ? $this->generateUrl('compra_edit', array('id' => $idCompra)) : $this->generateUrl('compra-nueva', array());
        $texto = "";
        $campos = "";
        $cantidadErrores = 0;

        if ($fechaEmision == '') {
            $campos .= "Fecha Emision, ";
            $cantidadErrores++;
        }
        if ($numeroFactura == '') {
            $campos .= "Numero Factura, ";
            $cantidadErrores++;
        }
        if ($numeroAutorizacion == '') {
            $campos .= "Numero Autorizacion, ";
            $cantidadErrores++;
        }
        if ($nombre == '') {
            $campos .= "Nombre Cliente, ";
            $cantidadErrores++;
        }
        if ($identificacion == '') {
            $campos .= "Identificacion, ";
            $cantidadErrores++;
        }
        if ($direccion == '') {
            $campos .= "Direccion, ";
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

            return $this->redirect($ruta);
        }


        $subTotalSinImpuesto = 0;
        //$subTotal12 = 0;
        $subTotal0 = 0;
        $descuento = 0;

        $ice = 0;

        $cantidadArray = $request->request->get("cantidad");
        $codigoProductoArray = $request->request->get("codigoProducto");
        $nombreProductoArray = $request->request->get("nombreProducto");
        $precioArray = $request->request->get("precio");
        $costoUnitarioArray = $request->request->get("costoUnitario");
        $descuentoArray = $request->request->get("descuento");
        $tieneivaArray = $request->request->get("tieneiva");
        $iceArray = $request->request->get("ice");
        $idProductoarray = $request->request->get("idProducto");
        $impuestoproductoarray = $request->request->get("impuestoproducto");
        if ($cantidadArray == null) {
            $this->get('session')->getFlashBag()->add(
                    'notice', "La Compra debe contener al menos un producto"
            );
            return $this->redirect($ruta);
        }

        $em = $this->getDoctrine()->getManager();
        $userId = $this->get("security.context")->gettoken()->getuser()->getId();
        $user = $em->getRepository('FactelBundle:User')->find($userId);
        $establecimientoActual = $user->getPtoEmision()->getEstablecimiento();
        $res = $em->getRepository('FactelBundle:Proveedores')->findProveedores($identificacion);
        $proveedores_id = $res;
        $proveedorParaKardex = (is_array($res) && count($res) > 0) ? $res[0] : null;
        if ($idCompra != null && $idCompra != '') {
            $compra = new Compra();
            $compra = $em->getRepository('FactelBundle:Compra')->find($idCompra);
            if (!is_null($compra)) {
                foreach ($compra->getDetallesCompra() as $detalle) {
                    $em->remove($detalle);
                }
                $em->flush();
            }
        } else {
            $compra = new Compra();
        }
        $compra->setFacturaFisica(true);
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
        foreach ($cantidadArray as $key => $cantidad) {
            $detalleCompra = new DetalleCompra();
            $detalleCompra->setCompra($compra);
            //$detalleCompra->setCodigoProducto("N/A");
            $detalleCompra->setCantidad(floatval($cantidad));
            $entityManager = $this->getDoctrine()->getManager();
            $new_producto = new Producto();

            if($idProductoarray[$key]){
                $producto = $em->getRepository('FactelBundle:Producto')->findOneBy(array(
                    'id' => $idProductoarray[$key],
                    'establecimiento' => $establecimientoActual
                ));
            }else{
                $producto = null;
            }

            if($producto){
                $stock_anterior = $producto->getStock();
            }

            $nueva_cantidad = intval($cantidad);
            $costoUnitarioMovimiento = isset($costoUnitarioArray[$key]) ? floatval($costoUnitarioArray[$key]) : floatval($precioArray[$key]);
            
            if ($producto == null) {
                
                $new_producto->setNombre($nombreProductoArray[$key]);
                $emisor = $em->getRepository('FactelBundle:Emisor')->findOneBy(array("id" => $user->getEmisor()->getId()));
                $new_producto->setEmisor($user->getEmisor());
                $establecimiento = $establecimientoActual;
                
                $categoria = $em->getRepository('FactelBundle:Categoria')->findOneBy(array("emisor" => $user->getEmisor()));
                $subcategoria = $em->getRepository('FactelBundle:Subcategoria')->findOneBy(array("emisor" => $user->getEmisor()));
                
                $impuesto = $em->getRepository('FactelBundle:ImpuestoIVA')->findAll();
                $impuestoIVA = $em->getRepository('FactelBundle:ImpuestoIVA')->findOneBy(array("codigoPorcentaje" => $impuesto[0]->getCodigoPorcentaje()));
                $new_producto->setImpuestoIVA($impuestoIVA);
                
                $new_producto->setCategoria($categoria);
                $new_producto->setSubcategoria($subcategoria);
                $new_producto->setEstablecimiento($establecimiento);
                $codigoProducto = strval($nombreProductoArray[$key]);
                $codigoProductoUtf8 = mb_convert_encoding($codigoProducto, 'UTF-8', 'auto');
                $codigoProductoCortado = substr($codigoProductoUtf8, 0, 25);

                $new_producto->setCodigoPrincipal($codigoProductoCortado);
                $new_producto->setStock($nueva_cantidad);
                //$new_producto->setCostoUnitario(floatval($precioArray[$key]));
                $new_producto->setPrecioUnitario(floatval($precioArray[$key]));
                $new_producto->setCostoP($costoUnitarioMovimiento);
                $em->merge($new_producto);
                $em->flush();
                $producto = $new_producto;
                $stock_anterior = 0;
            }
            if($producto){
                $costoPromedio = 0;
                $costoAnterior = 0;
                $costoActual = 0;
                
                
                $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                if($producto->getBien()){
                    // dump('aca entro');die;
                    
                    


                    $totalstock = $stock_anterior + $nueva_cantidad;
                    $costoPromedio = $this->calcularCostoPromedio(
                        $stock_anterior,
                        $producto->getCostoP(),
                        $nueva_cantidad,
                        $costoUnitarioMovimiento
                    );
                    $producto->setStock($totalstock);
                    $producto->setPrecioUnitario(floatval($precioArray[$key]));
                    $producto->setCostoP($costoPromedio);

                    // logica costo promedio
                    $productoCompra = new Compra();
                    
                    
                    $baseImponible = floatval($cantidadArray[$key]) * floatval($costoUnitarioMovimiento) - floatval($descuentoArray[$key]);
                    

                    $productoCompra = $em->getRepository('FactelBundle:Compra')->findProductCompras($codigoProductoArray[$key], $user->getEmisor()->getId());
                    
                    
                    
                   
                    $estabprod = $producto->getEstablecimiento();
                  

                    $this->registrarKardex(
                        $em,
                        'COMPRA',
                        $producto,
                        $establecimientoActual,
                        $numeroFactura,
                        $observacion,
                        $fecha,
                        $nueva_cantidad,
                        $costoUnitarioMovimiento,
                        $costoPromedio,
                        floatval($nueva_cantidad * $costoUnitarioMovimiento),
                        $totalstock,
                        null,
                        $proveedorParaKardex
                    );
                }
                // Ajuste costo promedio
            }
            $productoexiste = null;
            if (!empty($idProductoarray[$key])) {
                $productoexiste = $em->getRepository('FactelBundle:Producto')->findOneBy(array(
                    'id' => $idProductoarray[$key],
                    'establecimiento' => $establecimientoActual
                ));
            }
            if (!$productoexiste && $producto) {
                $productoexiste = $producto;
            }
            $detalleCompra->setProducto($productoexiste);
            $detalleCompra->setNombre($nombreProductoArray[$key]);
            if(isset($codigoProductoArray[$key])){
                $detalleCompra->setCodigoProducto($codigoProductoArray[$key]);
            }else{
                $detalleCompra->setCodigoProducto($nombreProductoArray[$key]);
            }
            $detalleCompra->setPrecioUnitario(floatval($costoUnitarioMovimiento));
            $detalleCompra->setDescuento(floatval($descuentoArray[$key]));
            $detalleCompra->setIce(floatval($iceArray[$key]));

            $baseImponible = floatval($cantidadArray[$key]) * floatval($costoUnitarioMovimiento) - floatval($descuentoArray[$key]);
            $detalleCompra->setSubTotal($baseImponible);
            if ($impuestoproductoarray[$key] == '0') {
                $subTotal[0] += $baseImponible;
                $subTotal0 += $baseImponible;
                $detalleCompra->setCodigoimpuesto(0);
            }else{
                $impuestosactivos = $em->getRepository('FactelBundle:Plan')->findImpuestoactivos();
                foreach ($impuestosactivos as $impuestosacti) {
                    if ($impuestoproductoarray[$key] == $impuestosacti->getCodigoPorcentaje()) {
                        $detalleCompra->setIva12(round(($baseImponible * $impuestosacti->getTarifa() / 100), 2));
                        $detalleCompra->setCodigoimpuesto($impuestoproductoarray[$key]);
                        $int = intval($impuestosacti->getTarifa());
                        $ivaporcen = ($impuestosacti->getTarifa() / 100) + 1;
                        $subTotal[$int] += $baseImponible / $ivaporcen;
                        $iva[$int] += (($baseImponible / $ivaporcen) * $int) / 100;
                    }
                }
            }
            /*if (isset($tieneivaArray[$key])) {
                $subTotal12+= $baseImponible;
                //$iva = round($baseImponible * 12 / 100, 2);
                $iva = round($baseImponible * $tarifacompra / 100, 2);
                $detalleCompra->setIva12($iva);
            } else {
                $subTotal0 += $baseImponible;
            }*/
            $descuento += $detalleCompra->getDescuento();
            $ice +=$detalleCompra->getIce();
            $subTotalSinImpuesto +=$baseImponible;
            //dump($detalleCompra);die;
            $compra->addDetallesCompra($detalleCompra);
            //$em->persist($detalleCompra);
        }
        $sumivas = 0;
        foreach ($iva as $ivassum) {
            $sumivas += floatval($ivassum);
        }

        $importeTotal = floatval($subTotalSinImpuesto) - floatval($ice) - $sumivas;
        //$iva12 = round($subTotal12 * 12 / 100, 2);
        //$iva12 = round($subTotal12 * $tarifacompra / 100, 2);
        //$valorTotal = floatval($subTotalSinImpuesto) + floatval($ice) + $iva12;
        $fechaModificada = str_replace("/", "-", $fechaEmision);
        $fecha = new \DateTime($fechaModificada);
        $compra->setFechaEmision($fecha);
        $compra->setClaveAcceso($numeroAutorizacion);
        $compra->setNumeroAutorizacion($numeroAutorizacion);
        $compra->setNumeroFactura($numeroFactura);
        
        $compra->setIdentificacionProveedor($identificacion);
        $compra->setRazonSocialProveedor($nombre);
        $compra->setNombreComercialProveedor($nombre);
        $compra->setDireccionMatrizProveedor($direccion);

        $compra->setDireccionEstabProveedor($direccion);
        $compra->setEmisor($user->getEmisor());
        $compra->setEstablecimiento($user->getPtoEmision()->getEstablecimiento());
        $compra->setTotalSinImpuestos($importeTotal);
        //$compra->setTotalSinImpuestos($subTotalSinImpuesto);
        $compra->setTotalDescuento($descuento);
        //$compra->setSubTotalIva12($subTotal12);
        $compra->setSubTotalIva12(0);
        //$compra->setIva12($iva12);
        $compra->setIva12(0);
        //$compra->setSubTotalIva0($subTotal0);
        $compra->setSubTotalIva0(0);
        $compra->setValorICE($ice);
        $compra->setPropina(0.00);
        //$compra->setValorTotal($valorTotal);
        $compra->setValorTotal($subTotalSinImpuesto);
        $compra->setIvajson(json_encode($iva));
        $compra->setSubtotaljson(json_encode($subTotal));
        $compra->setProveedores($proveedores_id[0]);
        $compra->setTarifacompra($tarifacompra);
        $compra->setFormaPago($formaPago);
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
                $compra->setFechavence($fechaActualfechavence);
            }
        }
        if($checkcontado == 'true' || $checkcontado == 'CREDITO'){
            $compra->setTipopagocompra('CREDITO');
        }else{
            $compra->setTipopagocompra('CONTADO');
        }
        $em->persist($compra);
        $em->flush();
        if($idCompra == null && $idCompra == ''){
            if($idtipopago){
                foreach ($idtipopago as $id) {
                    $saldotipopago = $request->request->get("saldo");
                    $abonotipopago = $request->request->get("abono");
                    $saldopendientetipopago = $request->request->get("saldopendiente");
                    $pagotipopago = $request->request->get("pago");
                    $referenciatipopagotipopago = $request->request->get("referenciatipopago");
        
                    $pagoscompra = new PagosCompra();
                    $em = $this->getDoctrine()->getManager();
                    $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                    if ($ptoEmision != null && count($ptoEmision) > 0) {
                        $establecimiento = $ptoEmision[0]->getEstablecimiento();
                        $emisor = $establecimiento->getEmisor();
                    }
                    $pagoscompra->setEmisor($emisor);
                    $pagoscompra->setCompra($compra);
                    $fecha_actual = date("Y-m-d");
                    $fechaModificada = str_replace("/", "-", $fecha_actual);
                    $fecha = new \DateTime($fechaModificada);
                    $pagoscompra->setFecha($fecha);
                    $pagoscompra->setSaldo($saldotipopago[$id]);
                    $pagoscompra->setAbono($abonotipopago[$id]);
                    $pagoscompra->setUltimosaldo($saldopendientetipopago[$id]);
                    $pagoscompra->setMediopago($pagotipopago[$id]);
                    if($referenciatipopagotipopago[$id]){
                        $pagoscompra->setReferencia($referenciatipopagotipopago[$id]);
                    }
                    $numeroaut = $establecimiento->getCodigo().'-'.$compra->getNumeroFactura();
                    $pagoscompra->setNumeroAutorizacion($numeroaut);
                    $em->persist($pagoscompra);
                    $em->flush();
                }
            }
        }else{
            if($idtipopago){
                $emtitity = $this->getDoctrine()->getManager();
                $guardardatosanteriores = [];
                foreach ($idtipopago as $id) {
                    $pagoscompras = $emtitity->getRepository('FactelBundle:PagosCompra')->buscarpagosrealizados($compra->getId(),false);
                    if($pagoscompras){
                        foreach ($pagoscompras as $pagoscompras) {
                            $guardardatosanteriores[] = [
                                'id' => $pagoscompras->getId(),
                                'fecha' => $pagoscompras->getFecha(),
                                'fechavence' => $pagoscompras->getFechavence(),
                                'estado' => $pagoscompras->getEstado(),
                            ];
                            $emtitity->remove($pagoscompras);
                            $emtitity->flush();
                        }
                    }
                    $saldotipopago = $request->request->get("saldo");
                    $abonotipopago = $request->request->get("abono");
                    $saldopendientetipopago = $request->request->get("saldopendiente");
                    $pagotipopago = $request->request->get("pago");
                    $referenciatipopagotipopago = $request->request->get("referenciatipopago");
            
                    $pagoscompra = new PagosCompra();
                    $em = $this->getDoctrine()->getManager();
                    $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                    if ($ptoEmision != null && count($ptoEmision) > 0) {
                        $establecimiento = $ptoEmision[0]->getEstablecimiento();
                        $emisor = $establecimiento->getEmisor();
                    }
                    $pagoscompra->setEmisor($emisor);
                    $pagoscompra->setCompra($compra);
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
                        $pagoscompra->setFecha($fechaanterior);
                    }else{
                        $pagoscompra->setFecha($fecha);
                    }
                    if($fechavenceanterior != ''){
                        $pagoscompra->setFechavence($fechavenceanterior);
                    }
                    if($estadoanterior != ''){
                        $pagoscompra->setEstado($estadoanterior);
                    }
                    $pagoscompra->setSaldo($saldotipopago[$id]);
                    $pagoscompra->setAbono($abonotipopago[$id]);
                    $pagoscompra->setUltimosaldo($saldopendientetipopago[$id]);
                    $pagoscompra->setMediopago($pagotipopago[$id]);
                    if($referenciatipopagotipopago[$id]){
                        $pagoscompra->setReferencia($referenciatipopagotipopago[$id]);
                    }
                    $numeroaut = $establecimiento->getCodigo().'-'.$compra->getNumeroFactura();
                    $pagoscompra->setNumeroAutorizacion($numeroaut);
                    $em->persist($pagoscompra);
                    $em->flush();
                    /*$pagocomp = $em->getRepository('FactelBundle:PagosCompra')->findConsultarpagobyid($id);
                    if($pagocomp){
                        $abonotipopago = $request->request->get("abono");
                        $referenciatipopagotipopago = $request->request->get("referenciatipopago");
                        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                        if ($ptoEmision != null && count($ptoEmision) > 0) {
                            $emisor = $establecimiento->getEmisor();
                        }
                        $pagoscompra = new PagosCompra();
                        $pagoscompra = $pagocomp;

                        $pagoscompra[0]->setEmisor($emisor);
                        $pagoscompra[0]->setCompra($compra);
                        $pagoscompra[0]->setAbono($abonotipopago[$id]);
                        $sal = floatval($pagoscompra[0]->getSaldo());
                        $pen = floatval($abonotipopago[$id]);
                        $tot = $sal - $pen;
                        $pagoscompra[0]->setUltimosaldo($tot);
                        $pagoscompra[0]->setReferencia($tot);
                        if($referenciatipopagotipopago[$id]){
                            $pagoscompra[0]->setReferencia($referenciatipopagotipopago[$id]);
                        }
                        $em->persist($pagoscompra[0]);
                        $em->flush();
                        
                    }else{
                        
                        $saldotipopago = $request->request->get("saldo");
                        $abonotipopago = $request->request->get("abono");
                        $saldopendientetipopago = $request->request->get("saldopendiente");
                        $pagotipopago = $request->request->get("pago");
                        $referenciatipopagotipopago = $request->request->get("referenciatipopago");
            
                        $pagoscompra = new PagosCompra();
                        $em = $this->getDoctrine()->getManager();
                        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                        if ($ptoEmision != null && count($ptoEmision) > 0) {
                            $establecimiento = $ptoEmision[0]->getEstablecimiento();
                            $emisor = $establecimiento->getEmisor();
                        }
                        $pagoscompra->setEmisor($emisor);
                        $pagoscompra->setCompra($compra);
                        $fecha_actual = date("Y-m-d");
                        $fechaModificada = str_replace("/", "-", $fecha_actual);
                        $fecha = new \DateTime($fechaModificada);
                        $pagoscompra->setFecha($fecha);
                        $pagoscompra->setSaldo($saldotipopago[$id]);
                        $pagoscompra->setAbono($abonotipopago[$id]);
                        $pagoscompra->setUltimosaldo($saldopendientetipopago[$id]);
                        $pagoscompra->setMediopago($pagotipopago[$id]);
                        if($referenciatipopagotipopago[$id]){
                            $pagoscompra->setReferencia($referenciatipopagotipopago[$id]);
                        }
                        $numeroaut = $establecimiento->getCodigo().'-'.$compra->getNumeroFactura();
                        $pagoscompra->setNumeroAutorizacion($numeroaut);
                        $em->persist($pagoscompra);
                        $em->flush();
                    }*/
                }
            }
            
        }
        return $this->redirect($this->generateUrl('compra_show', array('id' => $compra->getId())));
    }

    /**
     *
     * @Route("/cargar", name="compra-cargar")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR")
     */
    /*public function createCompraAction(Request $request) {
        
        $form = $this->createCompraForm();
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form['xml_compra']->getData();
            $extension = $file->getClientOriginalExtension();
            //$extension = $file->getClientOriginalExtension(); para ubuntu 
            if (strtolower($extension) != "xml") {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Ha cargado un archivo con extension: " . $extension . ", debe cargar un archivo xml"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));
            }
            $data = array();
            $xml = simplexml_load_file($file->getPathname(), 'SimpleXMLElement', LIBXML_NOCDATA);
            //$compra = new Compra();
            if ($xml->estado) {
                if ($xml->estado != "AUTORIZADO") {
                    $this->get('session')->getFlashBag()->add(
                            'notice', "Solo se pueden cargar facturas con estado AUTORIZADO"
                    );
                    return $this->redirect($this->generateUrl('compra-nueva'));
                }
                $data['numeroAutorizacion'] = '123456';
                $data['fechaAutorizacion'] = new \DateTime('2024-08-05');
                //$compra->setNumeroAutorizacion($xml->numeroAutorizacion);
                //$compra->setFechaAutorizacion(new \DateTime($xml->fechaAutorizacion));
                $xml = simplexml_load_string($xml->comprobante);
            }

            $infoTributaria = $xml->infoTributaria;
            
            if ($infoTributaria->ambiente == "1") {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo se pueden cargar facturas emitidas en ambiente PRODUCCION"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));
            }
            if ($infoTributaria->codDoc != "01") {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Solo se pueden cargar XML correspondientes a Factura(codDoc=01)"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));
            }

            $em = $this->getDoctrine()->getManager();
            $compraBD = $em->getRepository('FactelBundle:Compra')->findOneBy(array(
                'claveAcceso' => $infoTributaria->claveAcceso
            ));

            if ($compraBD != null) {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Ya se encuentra cargada una factura de compra con la misma clave de acceso"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));
            }
            //dump($xml);die;
            $userId = $this->get("security.context")->gettoken()->getuser()->getId();
            $user = $em->getRepository('FactelBundle:User')->find($userId);
            $infoFactura = $xml->infoFactura;
            //$compra->setClaveAcceso($infoTributaria->claveAcceso);
            $data['ClaveAcceso'] = $infoTributaria->claveAcceso;
            if ($compra->getNumeroAutorizacion() == null) {
                //$compra->setNumeroAutorizacion($infoTributaria->claveAcceso);
                $data['NumeroAutorizacion'] = $infoTributaria->claveAcceso;
            }
            //$compra->setNumeroFactura($infoTributaria->estab . "-" . $infoTributaria->ptoEmi . "-" . $infoTributaria->secuencial);
            $data['NumeroFactura'] = $infoTributaria->estab . "-" . $infoTributaria->ptoEmi . "-" . $infoTributaria->secuencial;
            //$compra->setIdentificacionProveedor($infoFactura->identificacionComprador);
            $data['IdentificacionProveedor'] = $infoFactura->identificacionComprador;
            //$compra->setRazonSocialProveedor($infoFactura->razonSocialComprador);
            $data['RazonSocialProveedor'] = $infoFactura->razonSocialComprador;
            //$compra->setNombreComercialProveedor($infoFactura->razonSocialComprador);
            $data['NombreComercialProveedor'] = $infoFactura->razonSocialComprador;
            //$compra->setDireccionMatrizProveedor($infoFactura->direccionComprador);
            $data['DireccionMatrizProveedor'] = $infoFactura->direccionComprador;
            
            //dump($infoFactura);die;
            //$compra->setDireccionEstabProveedor($infoFactura->dirEstablecimiento);
            $data['DireccionEstabProveedor'] = $infoFactura->dirEstablecimiento;
            //$compra->setEmisor($user->getEmisor());
            $data['Emisor'] = $user->getEmisor()->getId();
            //$compra->setEstablecimiento($user->getPtoEmision()->getEstablecimiento());
            $data['Establecimiento'] = $user->getPtoEmision()->getEstablecimiento()->getId();
            //$compra->setTotalSinImpuestos(floatval($infoFactura->totalSinImpuestos));
            $data['TotalSinImpuestos'] = floatval($infoFactura->totalSinImpuestos);
            //$compra->setTotalDescuento(floatval($infoFactura->totalDescuento));
            $data['TotalDescuento'] = floatval($infoFactura->totalDescuento);
            //validar que el usuario exista en la base de datos tabla proveedores
            $em = $this->getDoctrine()->getManager();
            $proveedorBD = $em->getRepository('FactelBundle:Proveedores')->findOneBy(array(
                'identificacion' => $infoTributaria->ruc
            ));
            
            //dump('hola pa saber el proveedor', $proveedorBD);die;
            if ($proveedorBD == null) {
                $proveedores = new \FactelBundle\Entity\Proveedores();
                $emisor = $this->get("security.context")->gettoken()->getuser()->getEmisor();
                
                $proveedores->setNombre($infoTributaria->razonSocial);
                $proveedores->setTipoIdentificacion('04');
                $proveedores->setIdentificacion($infoTributaria->ruc);
                $proveedores->setDireccion($infoTributaria->dirMatriz);
                $proveedores->setCelular('Subido por xml');
                $proveedores->setCorreoElectronico('Subido por xml');
                $proveedores->setEmisor($emisor);
                $em->persist($proveedores);
                $em->flush();
		        $compra->setProveedores($proveedores);
                //$this->get('session')->getFlashBag()->add(
                    'notice', "El proveedor no existe en la Base de datos, creelo e intentelo de nuevo"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));
            }else{
                $compra->setProveedores($proveedorBD);
            }
            $data['Proveedoresid'] = $compra->getProveedores()->getId();
            //dump('no esta entrando',$cliente);die;

            $fechaModificada = str_replace("/", "-", $infoFactura->fechaEmision);

            //$compra->setFechaEmision(new \DateTime($fechaModificada));
            $data['FechaEmision'] = new \DateTime($fechaModificada);
            $totalesImpuesto = $infoFactura->totalConImpuestos;
            $impuestodata = array();
            foreach ($totalesImpuesto->totalImpuesto as $totalImpuesto) {
                if ($totalImpuesto->codigo == "2" && $totalImpuesto->codigoPorcentaje == "2" or $totalImpuesto->codigoPorcentaje == "4") {
                    //$compra->setSubTotalIva12(floatval($totalImpuesto->baseImponible));
                    $impuestodata['SubTotalIva12'] = floatval($totalImpuesto->baseImponible);
                    //$compra->setIva12(floatval($totalImpuesto->valor));
                    $impuestodata['Iva12'] = floatval($totalImpuesto->valor);

                } else if ($totalImpuesto->codigo == "2" && $totalImpuesto->codigoPorcentaje == "0") {
                    //$compra->setSubTotalIva0(floatval($totalImpuesto->baseImponible));
                    $impuestodata['SubTotalIva0'] = floatval($totalImpuesto->baseImponible);
                } else if ($totalImpuesto->codigo == "3") {
                    //$compra->setValorICE(floatval($totalImpuesto->valor));
                    $impuestodata['ValorICE'] = floatval($totalImpuesto->valor);
                }
            }
            
            //$compra->setPropina(floatval($infoFactura->propina));
            $data['Propina'] = floatval($infoFactura->propina);
            //$compra->setValorTotal(floatval($infoFactura->importeTotal));
            $data['ValorTotal'] = floatval($infoFactura->importeTotal);

            $detalles = $xml->detalles;
            $detalledata = array();
            foreach ($detalles->detalle as $detalle) {
                // Crea un array para almacenar la información de cada detalle de compra
                $detalleItem = array(
                    'codigoProducto' => (string) $detalle->codigoPrincipal,
                    'cantidad' => floatval($detalle->cantidad),
                    'nombre' => (string) $detalle->descripcion,
                    'precioUnitario' => floatval($detalle->precioUnitario),
                    'descuento' => floatval($detalle->descuento),
                    'impuestos' => array() // Inicializa un array para los impuestos
                );
                // Procesa los impuestos del detalle
                $impuestos = $detalle->impuestos;

                $detalleCompra = new DetalleCompra();
                $detalleCompra->setCompra($compra);
                $detalleCompra->setCodigoProducto($detalle->codigoPrincipal);
                $detalleCompra->setCantidad(floatval($detalle->cantidad));
                $detalleCompra->setNombre($detalle->descripcion);
                $detalleCompra->setPrecioUnitario($detalle->precioUnitario);
                $detalleCompra->setDescuento($detalle->descuento);


                //$impuestos = $detalle->impuestos;
                foreach ($impuestos->impuesto as $impuesto) {
                    if ($impuesto->codigo == "2" && $impuesto->codigoPorcentaje == "2") {
                        $detalleCompra->setSubTotal(floatval($impuesto->baseImponible));
                        $detalleCompra->setIva12(floatval($impuesto->valor));
                    } else if ($impuesto->codigo == "2" && $impuesto->codigoPorcentaje == "0") {
                        $detalleCompra->setSubTotal(floatval($impuesto->baseImponible));
                    } else if ($impuesto->codigo == "3") {
                        $detalleCompra->setIce(floatval($impuesto->valor));
                    }
                }
                foreach ($impuestos->impuesto as $impuesto) {
                    $impuestoItem = array(
                        'codigo' => (string) $impuesto->codigo,
                        'codigoPorcentaje' => (string) $impuesto->codigoPorcentaje,
                        'baseImponible' => floatval($impuesto->baseImponible),
                        'valor' => floatval($impuesto->valor)
                    );
            
                    // Almacena el impuesto en el array 'impuestos' del detalle
                    if ($impuesto->codigo == "2" && $impuesto->codigoPorcentaje == "2" or $impuesto->codigoPorcentaje == "4") {
                        $detalleItem['impuestos']['iva12'] = $impuestoItem;
                    } else if ($impuesto->codigo == "2" && $impuesto->codigoPorcentaje == "0") {
                        $detalleItem['impuestos']['iva0'] = $impuestoItem;
                    } else if ($impuesto->codigo == "3") {
                        $detalleItem['impuestos']['ice'] = $impuestoItem;
                    }
                }

                // Agrega el detalle al array $detalledata
                $detalledata[] = $detalleItem;
                //$compra->addDetallesCompra($detalleCompra);
                //$em->persist($detalleCompra);
            }
            $cargarcompra = [
                'compra' => $data,
                'impuestodata' => $impuestodata,
                'detalledata' => $detalledata
            ];
            //$em->persist($compra);
            //$em->flush();
            //return $this->redirect($this->generateUrl('compra_show', array('id' => $compra->getId())));
            //return $this->redirect($this->generateUrl('compra-nueva'));
            $_SESSION["cargarcompra"] = $cargarcompra;
            return $this->redirect($this->generateUrl('compra-nueva'));
            //$this->cargarCompraAction('hola');
        }

        return $this->redirect($this->generateUrl('compra-nueva'));
    }*/
    public function createCompraAction(Request $request) {
        $form = $this->createCompraForm();
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form['xml_compra']->getData();
            $extension = $file->getClientOriginalExtension();
    
            if (strtolower($extension) != "xml") {
                $this->get('session')->getFlashBag()->add(
                    'notice', "Debe cargar un archivo XML"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));
            }
    
            // Cargar el XML
            $xml = simplexml_load_file($file->getPathname(), 'SimpleXMLElement', LIBXML_NOCDATA);
            if ($xml->estado) {
                if ($xml->estado != "AUTORIZADO") {
                    $this->get('session')->getFlashBag()->add(
                            'notice', "Solo se pueden cargar facturas con estado AUTORIZADO"
                    );
                    return $this->redirect($this->generateUrl('compra-nueva'));
                }
                //$compra->setNumeroAutorizacion($xml->numeroAutorizacion);
                //$compra->setFechaAutorizacion(new \DateTime($xml->fechaAutorizacion));
                $xml = simplexml_load_string($xml->comprobante);
            }
            $numeroAutorizacion = '';
            $fechaAutorizacion = '';

            if ($xml->estado && $xml->estado != "AUTORIZADO") {
                $this->get('session')->getFlashBag()->add(
                    'notice', "Solo se pueden cargar facturas con estado AUTORIZADO"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));
                $numeroAutorizacion = strval($xml->numeroAutorizacion);
                $fechaAutorizacion = new \DateTime($xml->fechaAutorizacion);
                $xml = simplexml_load_string($xml->comprobante);
            }

            $em = $this->getDoctrine()->getManager();
            $userId = $this->get("security.context")->gettoken()->getuser()->getId();
            $user = $em->getRepository('FactelBundle:User')->find($userId);
            
            // Extraer información
            $infoTributaria = $xml->infoTributaria;
            $infoFactura = $xml->infoFactura;
    
            // Validaciones
            if ($infoTributaria->codDoc != "01") {
                $this->get('session')->getFlashBag()->add(
                    'notice', "Solo se pueden cargar XML correspondientes a Factura (codDoc=01)"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));
            }
            $proveedorBD = $em->getRepository('FactelBundle:Proveedores')->findOneBy(array(
                'identificacion' => $infoTributaria->ruc
            ));
            
            //dump('hola pa saber el proveedor', $proveedorBD);die;
            if ($proveedorBD == null) {
                $proveedores = new \FactelBundle\Entity\Proveedores();
                $emisor = $this->get("security.context")->gettoken()->getuser()->getEmisor();
                
                $proveedores->setNombre($infoTributaria->razonSocial);
                $proveedores->setTipoIdentificacion('04');
                $proveedores->setIdentificacion($infoTributaria->ruc);
                $proveedores->setDireccion($infoTributaria->dirMatriz);
                $proveedores->setCelular('Subido por xml');
                $proveedores->setCorreoElectronico('Subido por xml');
                $proveedores->setEmisor($emisor);
                $em->persist($proveedores);
                $em->flush();
                $proveedor = $proveedores;
		        //$compra->setProveedores($proveedores);
                /*$this->get('session')->getFlashBag()->add(
                    'notice', "El proveedor no existe en la Base de datos, creelo e intentelo de nuevo"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));*/
            }else{
                $proveedor = $proveedorBD;
            }
            $fechaModificada = str_replace("/", "-", $infoFactura->fechaEmision);
            // Procesar la factura
            $data = [
                'fechaAutorizacion' => $fechaAutorizacion,
                'numeroAutorizacion' => $numeroAutorizacion,
                'ClaveAcceso' => strval($infoTributaria->claveAcceso),
                'NumeroFactura' => strval($infoTributaria->estab . "-" . $infoTributaria->ptoEmi . "-" . $infoTributaria->secuencial),
                'IdentificacionProveedor' => strval($infoFactura->identificacionComprador),
                'RazonSocialProveedor' => strval($infoFactura->razonSocialComprador),
                'DireccionMatrizProveedor' => strval($infoFactura->direccionComprador),
                'NombreComercialProveedor' => strval($infoFactura->razonSocialComprador),
                'DireccionEstabProveedor' => strval($infoFactura->dirEstablecimiento),
                'Emisor' => strval($user->getEmisor()->getId()),
                'Establecimiento' => strval($user->getPtoEmision()->getEstablecimiento()->getId()),
                'Proveedoresid' => $proveedor->getId(),
                'TotalSinImpuestos' => floatval($infoFactura->totalSinImpuestos),
                'TotalDescuento' => floatval($infoFactura->totalDescuento),
                'Propina' => floatval($infoFactura->propina),
                'ValorTotal' => floatval($infoFactura->importeTotal),
                'FechaEmision' => new \DateTime($fechaModificada),
            ];
    
            // Procesar impuestos
            $totalesImpuesto = $xml->infoFactura->totalConImpuestos;
            $impuestodata = [];
            foreach ($totalesImpuesto->totalImpuesto as $totalImpuesto) {
                if ($totalImpuesto->codigo == "2" && ($totalImpuesto->codigoPorcentaje == "2" || $totalImpuesto->codigoPorcentaje == "4")) {
                    $impuestodata['SubTotalIva12'] = floatval($totalImpuesto->baseImponible);
                    $impuestodata['Iva12'] = floatval($totalImpuesto->valor);
                } else if ($totalImpuesto->codigo == "2" && $totalImpuesto->codigoPorcentaje == "0") {
                    $impuestodata['SubTotalIva0'] = floatval($totalImpuesto->baseImponible);
                } else if ($totalImpuesto->codigo == "3") {
                    $impuestodata['ValorICE'] = floatval($totalImpuesto->valor);
                }
            }
    
            // Procesar detalles
            $detalledata = [];
            foreach ($xml->detalles->detalle as $detalle) {
                $codigoProducto = strval($detalle->codigoPrincipal);
                $codigoProductoUtf8 = mb_convert_encoding($codigoProducto, 'UTF-8', 'auto');
                $codigoProductoCortado = substr($codigoProductoUtf8, 0, 25);

                $detalleItem = [
                    'codigoProducto' => $codigoProductoCortado,
                    'cantidad' => floatval($detalle->cantidad),
                    'nombre' => strval($detalle->descripcion),
                    'precioUnitario' => floatval($detalle->precioUnitario),
                    'descuento' => floatval($detalle->descuento),
                    'impuestos' => []
                ];
    
                foreach ($detalle->impuestos->impuesto as $impuesto) {
                    $impuestoItem = [
                        'codigo' => strval($impuesto->codigo),
                        'codigoPorcentaje' => strval($impuesto->codigoPorcentaje),
                        'baseImponible' => floatval($impuesto->baseImponible),
                        'valor' => floatval($impuesto->valor)
                    ];
    
                    if ($impuesto->codigo == "2" && ($impuesto->codigoPorcentaje == "2" || $impuesto->codigoPorcentaje == "4")) {
                        $detalleItem['impuestos']['iva12'] = $impuestoItem;
                    } else if ($impuesto->codigo == "2" && $impuesto->codigoPorcentaje == "0") {
                        $detalleItem['impuestos']['iva0'] = $impuestoItem;
                    } else if ($impuesto->codigo == "3") {
                        $detalleItem['impuestos']['ice'] = $impuestoItem;
                    }
                }
                $detalledata[] = $detalleItem;
            }
    
            // Guardar datos en la sesión
            $cargarcompra = [
                'compra' => $data,
                'impuestodata' => $impuestodata,
                'detalledata' => $detalledata
            ];
            $_SESSION["cargarcompra"] = $cargarcompra;
            //$this->cargarCompraAction();
            return $this->redirect($this->generateUrl('compra-nueva'));
        }
    
        return $this->redirect($this->generateUrl('compra-nueva'));
    }

    /**
     * Finds and displays a Factura entity.
     *
     * @Route("/{id}", name="compra_show")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Compra')->findCompraById($id);
        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Compra entity.');
        }
        $pago = $em->getRepository('FactelBundle:PagosCompra')->findPagosCompraById($id);
        $impuesto = $em->getRepository('FactelBundle:ImpuestoIVA')->findAll();
        $comprapago = $em->getRepository('FactelBundle:PagosCompra')->buscarpagosrealizados($entity->getId(),false);
        $tienecredito = false;
        if($comprapago){
            $tienecredito = true;
        }
        $tarifacompra = $entity->getTarifacompra();
        $subtotalmostrar = json_decode($entity->getSubtotaljson(), true);
        $ivamostrar = json_decode($entity->getIvajson(), true);
        return array(
            'entity' => $entity,
            'impuestoiva' => $impuesto[0],
            'tarifacompra' => $tarifacompra,
            'pago' => $pago,
            'tienecredito' => $tienecredito,
            'subtotalmostrar' => $subtotalmostrar,
            'ivamostrar' => $ivamostrar,
        );
    }

    /**
     * Displays a form to edit an existing Factura entity.
     *
     * @Route("/{id}/editar", name="compra_edit")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Compra')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Compra entity.');
        }
        /*if (!($entity->getFacturaFisica() && $entity->getretencionCreadaId() == null)) {
            $this->get('session')->getFlashBag()->add(
                    'notice', "Solo puede ser editada la factura cargadas manualmente y que no hayan sido utilizadas en una retencion"
            );
            return $this->redirect($this->generateUrl('compra_show', array('id' => $entity->getId())));
        }*/
        $impuesto = $em->getRepository('FactelBundle:Plan')->findImpuestoactivos();
        $pagos = $em->getRepository('FactelBundle:PagosCompra')->findPagosCompraById3($id);
        $formapago = $em->getRepository('FactelBundle:FormaPago')->findAll();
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

    public function createCompraForm() {

        $builder = $this->createFormBuilder();
        $builder->setAction($this->generateUrl('compra-cargar'));
        $builder->setMethod('POST');

        $builder->add('xml_compra', 'file', [
            'label' => 'Subir XML de Compra'
        ]);

        $builder->add('import', 'submit', array(
            'label' => 'Cargar',
            'attr' => array('class' => 'import'),
        ));
        return $builder->getForm();
    }

    /**
     * Lists all compra entities.
     *
     * @Route("/agregarnuevopagocompra", name="agregarnuevopagocompra")
     * @Method("POST")
     */
    public function agregarnuevopagocompraAction(Request $request)
    {
        
        $pagoscompra = new PagosCompra();
        $em = $this->getDoctrine()->getManager();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        $id = $request->request->get("idfactura");
        $compra = $em->getRepository('FactelBundle:Compra')->findCompraById($id);
        $compra->setTipopagocompra('CREDITO');
        if ($ptoEmision != null && count($ptoEmision) > 0) {
            $establecimiento = $ptoEmision[0]->getEstablecimiento();
            $emisor = $establecimiento->getEmisor();
        }
        $pagoscompra->setEmisor($emisor);
        $pagoscompra->setCompra($compra);
        $fechaModificada = str_replace("/", "-", $request->request->get("fecha"));
        $fecha = new \DateTime($fechaModificada);
        $pagoscompra->setFecha($fecha);
        $fechavenceModificada = str_replace("/", "-", $request->request->get("fechavence"));
        $fechavence = new \DateTime($fechavenceModificada);
        $pagoscompra->setFechavence($fechavence);
        
        $fechavencida = new \DateTime($fechavenceModificada); // Ejemplo de fecha vencida
        $fechaActual = new \DateTime(); // Fecha actual

        if ($fechavencida < $fechaActual) {
            $pagoscompra->setEstado('VENCIDA');
        } else {
            $pagoscompra->setEstado('PENDIENTE');
        }

        $pagoscompra->setSaldo($request->request->get("saldo"));
        $pagoscompra->setAbono($request->request->get("abono"));
        $pagoscompra->setUltimosaldo($request->request->get("ultimo_saldo"));
        $pagoscompra->setMediopago($request->request->get("medio_pago"));
        if($request->request->get("referencia")){
            $pagoscompra->setReferencia($request->request->get("referencia"));
        }
        $pagoscompra->setNumeroAutorizacion($request->request->get("numero_autorizacion"));
        if($request->request->get("num_retencion")){
            $pagoscompra->setNumeroRetencion($request->request->get("num_retencion"));
        }
        
        $em->persist($pagoscompra);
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
     * @Route("/editarpagocompra", name="editarpagocompra")
     * @Method("POST")
     */
    public function editarpagocompraAction(Request $request)
    {
        $pagoscompra = new PagosCompra();
        $em = $this->getDoctrine()->getManager();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        $id = $request->request->get("idpago");
        
        $pagoscompra = $em->getRepository('FactelBundle:PagosCompra')->findOneById($id);
        $compra = $em->getRepository('FactelBundle:Compra')->findCompraById($pagoscompra->getCompra()->getId());
        $compra->setTipopagocompra('CREDITO');
        $pagoscompra->setCompra($compra);
        $fechaModificada = str_replace("/", "-", $request->request->get("fecha"));
        $fecha = new \DateTime($fechaModificada);
        $pagoscompra->setFecha($fecha);

        $fechavenceModificada = str_replace("/", "-", $request->request->get("fechavence"));
        $fechavence = new \DateTime($fechavenceModificada);
        $pagoscompra->setFechavence($fechavence);
        
        $fechavencida = new \DateTime($fechavenceModificada); // Ejemplo de fecha vencida
        $fechaActual = new \DateTime(); // Fecha actual

        if ($fechavencida < $fechaActual) {
            $pagoscompra->setEstado('VENCIDA');
        } else {
            $pagoscompra->setEstado('PENDIENTE');
        }
        $pagoscompra->setMediopago($request->request->get("medio_pago"));
        if($request->request->get("referencia")){
            $pagoscompra->setReferencia($request->request->get("referencia"));
        }
        if($request->request->get("num_retencion")){
            $pagoscompra->setNumeroRetencion($request->request->get("num_retencion"));
        }
        $em->persist($pagoscompra);
        $em->flush();
        $arr = array(
            "estado" => "exitoso"
        );

        $post_data = json_encode($arr);
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * 
     * @Route("/buscar_pagoscompra", name="buscar_pagoscompra")
     * @Secure(roles="ROLE_EMISOR_ADMIN,ROLE_EMISOR")
     * @Method("POST")
     */

     public function buscar_pagoscompra()
     {
         
         setlocale(LC_TIME, 'es_ES');
         $id = $_POST['id'];
         $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
         $em = $this->getDoctrine()->getManager();
         
         $entities = $em->getRepository('FactelBundle:PagosCompra')->buscarpagosrealizados($id, $emisorId);
         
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
    * @Route("/buscarpagosporidcompra", name="buscarpagosporidcompra")
    * @Secure(roles="ROLE_EMISOR_ADMIN,ROLE_EMISOR")
    * @Method("POST")
    */

    public function buscarpagosporidcompra()
    {
        $id = $_POST['id'];
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
 
        $em = $this->getDoctrine()->getManager();
 
        $entities = $em->getRepository('FactelBundle:PagosCompra')->findbuscarPagosCompraById($id, $emisorId);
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
    * @Route("/realizar_pagos_modulo_compra", name="realizar_pagos_modulo_compra")
    * @Secure(roles="ROLE_EMISOR_ADMIN,ROLE_EMISOR")
    * @Method("POST")
    */

    public function realizar_pagos_modulo_compra()
    {
        $id = $_POST['id'];
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
 
        $em = $this->getDoctrine()->getManager();
        $entities = $em->getRepository('FactelBundle:PagosCompra')->findPagosCompraById2($id);
        $productoArray = array();
        $i = 0;
        $a =0;
        if($entities->getUltimosaldo() == null){
            $ultimosaldo = $entities->getCompra()->getValorTotal();
        }else{
            $ultimosaldo = $entities->getUltimosaldo();
        }
        
        $numero = $entities->getCompra()->getEstablecimiento()->getCodigo() . '-' . $entities->getCompra()->getNumeroFactura();
        $productoArray = array('idfactura'=>$entities->getCompra()->getId(),
                               'ultimosaldo' => $ultimosaldo,
                               'numero' => $numero);
         $post_data = json_encode($productoArray);
         return new Response($post_data, 200, array('Content-Type' => 'application/json'));
         //return new Response($post_data, 200, array('Content-Type' => 'application/json'));   
    }

    private function calcularCostoPromedio($stockAnterior, $costoAnterior, $cantidadIngreso, $costoIngreso) {
        $stockAnterior = floatval($stockAnterior);
        $costoAnterior = floatval($costoAnterior);
        $cantidadIngreso = floatval($cantidadIngreso);
        $costoIngreso = floatval($costoIngreso);

        if ($cantidadIngreso <= 0) {
            return $costoAnterior;
        }
        if ($stockAnterior <= 0 || $costoAnterior <= 0) {
            return $costoIngreso;
        }

        $stockNuevo = $stockAnterior + $cantidadIngreso;
        if ($stockNuevo <= 0) {
            return $costoIngreso;
        }

        return (($stockAnterior * $costoAnterior) + ($cantidadIngreso * $costoIngreso)) / $stockNuevo;
    }

    private function registrarKardex($em, $tipoNombre, $producto, $establecimiento, $numero, $observacion, $fecha, $cantidad, $costo, $costoPromedio, $valorTotal, $stockActual, $cliente = null, $proveedor = null) {
        $tipo = $em->getRepository('FactelBundle:TipoMovimiento')->findOneBy(array('tipo' => $tipoNombre));
        if (!$tipo) {
            $tipo = new TipoMovimiento();
            $tipo->setTipo($tipoNombre);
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
        $kardex->setCosto($costo);
        $kardex->setCostop($costoPromedio);
        $kardex->setValortotal($valorTotal);
        $kardex->setStockActual($stockActual);
        if ($cliente) {
            $kardex->setCliente($cliente);
        }
        if ($proveedor instanceof \FactelBundle\Entity\Proveedores) {
            $kardex->setProveedores($proveedor);
        }
        $em->persist($kardex);
        $em->flush();
    }
}
