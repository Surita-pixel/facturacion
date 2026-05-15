<?php

namespace FactelBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use FactelBundle\Entity\EntradaCompra;
use FactelBundle\Entity\DetalleEntradaCompra;
use FactelBundle\Entity\Kardex;
use FactelBundle\Entity\TipoMovimiento;
//use FactelBundle\Entity\Kardex;

/**
 * Compra controller.
 *
 * @Route("/comprobantes/entradacompra")
 */
class EntradaCompraController extends Controller {

    /**
     * Lists all Emisor entities.
     *
     * @Route("/", name="entradacompra")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {
        return array();
    }

    /**
     * @Route("/entrada_inventario_compra", name="entrada_inventario_compra")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function entrada_inventario_compraAction() {
        $em = $this->getDoctrine()->getManager();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEntradainventariobEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        
        if ($ptoEmision != null && count($ptoEmision) > 0) {
            return array(
                'pto' => $ptoEmision,
            );
        } else {
            throw $this->createNotFoundException('El usuario del sistema no tiene asignado un Punto de Emision.');
        }
        //return array();
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/compras", name="all_entradacompra")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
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
     * @Route("/eliminar/{id}", name="entradacompra_eliminar")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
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
     * @Route("/nueva", name="entradacompra-nueva")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function cargarCompraAction() {
        
        $form = $this->createCompraForm();
        return array(
            'form' => $form->createView(),
        );
    }



    /**
     *
     * @Route("/guardar-entradacompra-fisica", name="guardar-entradacompra-fisica")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     */
    public function createCompraFisicaAction(Request $request) {
        $fechaEmision = $request->request->get("fechaEmision");
        $numeroFactura = $request->request->get("numeroFactura");
        $secuencial = $request->request->get("secuencial");
        $observacion = $request->request->get("observacion");
        //$establecimiento_producto = $request->request->get("factelbundle_producto_establecimientos");
        $user_id_estab = $this->get("security.context")->gettoken()->getuser()->getId();
        //$numeroAutorizacion = $request->request->get("numeroAutorizacion");
        //$nombre = $request->request->get("nombre");
        //$identificacion = $request->request->get("identificacion");
        //$direccion = $request->request->get("direccion");
        //$idCompra = $request->request->get("idCompra");
        //$ruta = $idCompra != null && $idCompra != '' ? $this->generateUrl('compra_edit', array('id' => $idCompra)) : $this->generateUrl('entrada_inventario_compra', array());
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
        if ($numeroFactura == '') {
            $campos .= "Numero Factura, ";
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

            return $this->redirect($this->generateUrl('entrada_inventario_compra'));
        }
        $em = $this->getDoctrine()->getManager();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        $res = $em->getRepository('FactelBundle:PtoEmision')->findOneBy(array("usuario" => $user_id_estab));
        //$establecimiento_producto = $res->getEstablecimiento()->getId();
        $subTotalSinImpuesto = 0;
        $subTotal12 = 0;
        $subTotal0 = 0;
        $descuento = 0;

        $ice = 0;
        
        $idProductoarray = $request->request->get("idProducto");
        $cantidadArray = $request->request->get("cantidad");
        $codigoProductoArray = $request->request->get("codigoProducto");
        $nombreProductoArray = $request->request->get("nombreProducto");
        $precioArray = $request->request->get("precio");
        $costoUnitarioArray = $request->request->get("costoUnitario");
        $descuentoArray = $request->request->get("descuento");
        $tieneivaArray = $request->request->get("tieneiva");
        $iceArray = $request->request->get("ice");
        $validarnuevo = $request->request->get("validarnuevo");
        if ($cantidadArray == null) {
            $this->get('session')->getFlashBag()->add(
                    'notice', "La factura debe contener al menos un producto"
            );
            return $this->redirect($this->generateUrl('entrada_inventario_compra'));
        }
        
        $em = $this->getDoctrine()->getManager();
        $userId = $this->get("security.context")->gettoken()->getuser()->getId();
        $user = $em->getRepository('FactelBundle:User')->find($userId);
        $establecimientoActual = $user->getPtoEmision()->getEstablecimiento();
        //$res = $em->getRepository('FactelBundle:Proveedores')->findProveedores($identificacion);
        //$proveedores_id = $res;
        /*if ($idCompra != null && $idCompra != '') {
            $entradacompra = new EntradaCompra();
            $entradacompra = $em->getRepository('FactelBundle:EntradaCompra')->find($idCompra);
            if (!is_null($compra)) {
                foreach ($entradacompra->getDetallesEntradaCompra() as $detalle) {
                    $em->remove($detalle);
                }
                $em->flush();
            }
        } else {
            $entradacompra = new EntradaCompra();
        }*/
        $entradacompra = new EntradaCompra();
        //$compra->setFacturaFisica(true);
        $fechaMovimiento = new \DateTime(str_replace("/", "-", $fechaEmision));
        
        foreach ($cantidadArray as $key => $cantidad) {
            $detalleEntradaCompra = new DetalleEntradaCompra();
            $detalleEntradaCompra->setEntradaCompra($entradacompra);

            //$detalleCompra->setCodigoProducto("N/A");
            $detalleEntradaCompra->setCantidad(floatval($cantidad));
            
            if($idProductoarray[$key]){
                $producto = $em->getRepository('FactelBundle:Producto')->findOneBy(array(
                    "id" => $idProductoarray[$key],
                    'codigoPrincipal' => $codigoProductoArray[$key],
                    'establecimiento' => $establecimientoActual
                ));
            }else{
                $producto = null;
            }
            /*if($validarnuevo[$cantidad]){
                $productonuevo = $em->getRepository('FactelBundle:Producto')->findOneBy(array("establecimiento" => $establecimiento_producto, 'codigoPrincipal' => $codigoProductoArray[$key]));
                if($productonuevo){
                    $this->get('session')->getFlashBag()->add(
                        'notice', "El producto creado con el codigo: " . $codigoProductoArray[$key] . ", ya existe"
                    );
                    return $this->redirect($this->generateUrl('entrada_inventario_compra'));
                }
            }*/
            if($producto){
                $stock_anterior = intval($producto->getStock());
            }
            $nueva_cantidad = intval($cantidad);
            $costoUnitarioMovimiento = isset($costoUnitarioArray[$key]) ? floatval($costoUnitarioArray[$key]) : floatval($precioArray[$key]);
            $baseImponible = floatval($cantidadArray[$key]) * floatval($costoUnitarioMovimiento) - floatval($descuentoArray[$key]);
            //dump($producto);die;
            if ($producto == null) {
                $this->get('session')->getFlashBag()->add(
                    'notice', "El producto con codigo " . $codigoProductoArray[$key] . " no existe en el establecimiento actual."
                );
                return $this->redirect($this->generateUrl('entrada_inventario_compra'));
            }
            
            if($producto){
                $totalstock = $stock_anterior + $nueva_cantidad;
                $costoPromedio = $this->calcularCostoPromedio(
                    $stock_anterior,
                    $producto->getCostoP(),
                    $nueva_cantidad,
                    floatval($costoUnitarioMovimiento)
                );
                $producto->setStock($totalstock);
                $producto->setCostoP($costoPromedio);
                $em->flush();

                $this->registrarKardex(
                    $em,
                    'ENTRADA INVENTARIO',
                    $producto,
                    $user->getPtoEmision()->getEstablecimiento(),
                    $numeroFactura,
                    $observacion,
                    $fechaMovimiento,
                    $nueva_cantidad,
                    floatval($costoUnitarioMovimiento),
                    $costoPromedio,
                    floatval($baseImponible),
                    $totalstock
                );

                     // logica costo promedio
                     /*$productoCompra = new EntradaCompra();
                     $kardex = new Kardex();
                     $productoCompra = $em->getRepository('FactelBundle:EntradaCompra')->findProductEntrada($codigoProductoArray[$key], $user->getEmisor()->getId());
                     
                     $baseImponible = floatval($cantidadArray[$key]) * floatval($precioArray[$key]) - floatval($descuentoArray[$key]);
                     if($productoCompra){
                         
                         $costoAnterior = $productoCompra->getDetallesCompra()[0]->getPrecioUnitario();
                         
                         $costoPromedio = (($stock_anterior *  $costoAnterior)+($nueva_cantidad * $precioArray[$key]));
                         
                         $costoPromedio = $costoPromedio /   $totalstock;
                         $producto->setCostoP(floatval($costoPromedio));
                         $kardex->setCostoP($costoPromedio);
                         
                     }else{
                         $producto->setCostoP(floatval($precioArray[$key]));
                         $kardex->setCostoP($precioArray[$key]);
                     }*/
            }
            $costo_uni = floatval($costoUnitarioMovimiento);
            
            //var_dump('no entra');die;
            $detalleEntradaCompra->setNombre($nombreProductoArray[$key]);
            $detalleEntradaCompra->setCodigoProducto($codigoProductoArray[$key]);
            $detalleEntradaCompra->setPrecioUnitario(floatval($costoUnitarioMovimiento));
            $detalleEntradaCompra->setCostoUnitario(floatval($costoUnitarioMovimiento));
            $detalleEntradaCompra->setDescuento(floatval($descuentoArray[$key]));
            $detalleEntradaCompra->setIce(floatval($iceArray[$key]));
                
            $detalleEntradaCompra->setSubTotal($baseImponible);
                $subTotalSinImpuesto +=$baseImponible;
            
            if (isset($tieneivaArray[$key])) {
                    $subTotal12+= $baseImponible;
                    $iva = round($baseImponible * 12 / 100, 2);
                $detalleEntradaCompra->setIva12($iva);
            } else {
                $subTotal0 += $baseImponible;
            }
                $descuento += $detalleEntradaCompra->getDescuento();
                $ice +=$detalleEntradaCompra->getIce();        
            $entradacompra->addDetallesEntradaCompra($detalleEntradaCompra);
            //dump($entradacompra);die;
            //$em->persist($detalleEntradaCompra);
            //$em->flush();
            /*$entitykardex = $this->getDoctrine()->getManager();
            $tipo_movimiento = $entitykardex->getRepository('FactelBundle:TipoMovimiento')->findOneBy(array('tipo' => 'ENTRADA INVENTARIO'));
            $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
            $kardex = new Kardex();
            $kardex->setTipo($tipo_movimiento);
                
            $estabprod = $producto->getEstablecimiento();
            $kardex->setEstablecimiento($estabprod);
            $kardex->setNum($numeroFactura);
            $fechaModificada = str_replace("/", "-", $fechaEmision);
            $fecha = new \DateTime($fechaModificada);
            $kardex->setFechaEmision($fecha);
            $kardex->setCodigoproducto($producto);
            $kardex->setObservacion($observacion);
            $kardex->setCantidad($cantidadArray[$key]);
            $kardex->setCosto(floatval($precioArray[$key]));
            if($producto->getCostoP() > 0){
                $kardex->setCostop(floatval($producto->getCostoP()));
            }else{
                $kardex->setCostop(floatval($precioArray[$key]));
            }
            
            $kardex->setValortotal($baseImponible );
            $kardex->setStockActual($totalstock);
            $entitykardex->merge($kardex);
            $entitykardex->flush();*/
            
        }
        //dump($entradacompra);die;
            $iva12 = round($subTotal12 * 12 / 100, 2);
            $valorTotal = floatval($subTotalSinImpuesto) + floatval($ice) + $iva12;
            $fechaModificada = str_replace("/", "-", $fechaEmision);
            $fecha = new \DateTime($fechaModificada);
        $entradacompra->setFechaEmision($fecha);
        //$entradacompra->setClaveAcceso($numeroAutorizacion);
        //$entradacompra->setNumeroAutorizacion($numeroAutorizacion);
        $entradacompra->setNumeroFactura($numeroFactura);
        $entradacompra->setSecuencial($secuencial);
        $entradacompra->setCostoUnitario($costo_uni);
        //$entradacompra->setIdentificacionProveedor($identificacion);
        //$entradacompra->setRazonSocialProveedor($nombre);
        //$entradacompra->setNombreComercialProveedor($nombre);
        //$entradacompra->setDireccionMatrizProveedor($direccion);
        $entradacompra->setEmisor($user->getEmisor());
        $entradacompra->setEstablecimiento($establecimientoActual);
        $entradacompra->setUsuarios($user);
        //dump($entradacompra);die;
        //$compra->setDireccionEstabProveedor($direccion);
        $entradacompra->setTotalSinImpuestos($subTotalSinImpuesto);
        $entradacompra->setObservacion($observacion);
        $entradacompra->setTotalDescuento($descuento);
        $entradacompra->setSubTotalIva12($subTotal12);
        $entradacompra->setIva12($iva12);
        $entradacompra->setSubTotalIva0($subTotal0);
        $entradacompra->setValorICE($ice);
        $entradacompra->setPropina(0.00);
        $entradacompra->setValorTotal($valorTotal);
        //dump($user);die;
        $em->persist($entradacompra);
        $ptoEmision[0]->setSecuencialEntradaInventario($ptoEmision[0]->getSecuencialEntradaInventario() + 1);
        //dump($ptoEmision[0]);die;
        $em->persist($ptoEmision[0]);
        $em->flush();
        
        return $this->redirect($this->generateUrl('entrada_inventario'));
    }

    /**
     *
     * @Route("/cargar", name="entradacompra-cargar")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     */
    public function createCompraAction(Request $request) {
        
        $form = $this->createCompraForm();
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form['xml_compra']->getData();
            $extension = $file->getClientOriginalExtension();
            /*$extension = $file->getClientOriginalExtension(); para ubuntu */
            if (strtolower($extension) != "xml") {
                $this->get('session')->getFlashBag()->add(
                        'notice', "Ha cargado un archivo con extension: " . $extension . ", debe cargar un archivo xml"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));
            }

            $xml = simplexml_load_file($file->getPathname(), 'SimpleXMLElement', LIBXML_NOCDATA);
            
            $compra = new Compra();
            if ($xml->estado) {
                if ($xml->estado != "AUTORIZADO") {
                    $this->get('session')->getFlashBag()->add(
                            'notice', "Solo se pueden cargar facturas con estado AUTORIZADO"
                    );
                    return $this->redirect($this->generateUrl('compra-nueva'));
                }

                $compra->setNumeroAutorizacion($xml->numeroAutorizacion);
                $compra->setFechaAutorizacion(new \DateTime($xml->fechaAutorizacion));
                $xml = simplexml_load_string($xml->comprobante);
            }

            

            $infoTributaria = $xml->infoTributaria;
            //dump($infoTributaria);die;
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
            $userId = $this->get("security.context")->gettoken()->getuser()->getId();
            $user = $em->getRepository('FactelBundle:User')->find($userId);
            $compra->setClaveAcceso($infoTributaria->claveAcceso);
            if ($compra->getNumeroAutorizacion() == null) {
                $compra->setNumeroAutorizacion($infoTributaria->claveAcceso);
            }
            $compra->setNumeroFactura($infoTributaria->estab . "-" . $infoTributaria->ptoEmi . "-" . $infoTributaria->secuencial);
            $compra->setIdentificacionProveedor($infoTributaria->ruc);
            $compra->setRazonSocialProveedor($infoTributaria->razonSocial);
            $compra->setNombreComercialProveedor($infoTributaria->nombreComercial);
            $compra->setDireccionMatrizProveedor($infoTributaria->dirMatriz);

            $infoFactura = $xml->infoFactura;
            $compra->setDireccionEstabProveedor($infoFactura->dirEstablecimiento);
            $compra->setEmisor($user->getEmisor());
            $compra->setEstablecimiento($user->getPtoEmision()->getEstablecimiento());
            $compra->setTotalSinImpuestos(floatval($infoFactura->totalSinImpuestos));
            $compra->setTotalDescuento(floatval($infoFactura->totalDescuento));
            //validar que el usuario exista en la base de datos tabla proveedores
            //dump($xml);die;
            $em = $this->getDoctrine()->getManager();
            $proveedorBD = $em->getRepository('FactelBundle:Proveedores')->findOneBy(array(
                'identificacion' => $infoFactura->identificacionComprador
            ));
            
            //dump('hola pa saber el proveedor', $proveedorBD);die;
            if ($proveedorBD == null) {
                $proveedores = new \FactelBundle\Entity\Proveedores();
                $emisor = $this->get("security.context")->gettoken()->getuser()->getEmisor();
                
                $proveedores->setNombre($infoFactura->razonSocialComprador);
                $proveedores->setTipoIdentificacion($infoFactura->tipoIdentificacionComprador);
                $proveedores->setIdentificacion($infoFactura->identificacionComprador);
                $proveedores->setDireccion('Subido por xml');
                $proveedores->setCelular('Subido por xml');
                $proveedores->setCorreoElectronico('Subido por xml');
                $proveedores->setEmisor($emisor);
                $em->persist($proveedores);
                $em->flush();
                $compra->setProveedores($proveedores);
                /*$this->get('session')->getFlashBag()->add(
                    'notice', "El proveedor no existe en la Base de datos, creelo e intentelo de nuevo"
                );
                return $this->redirect($this->generateUrl('compra-nueva'));*/
            }else{
                $compra->setProveedores($proveedorBD);
            }
            
            //dump('no esta entrando',$cliente);die;
            
            $fechaModificada = str_replace("/", "-", $infoFactura->fechaEmision);

            $compra->setFechaEmision(new \DateTime($fechaModificada));
            $totalesImpuesto = $infoFactura->totalConImpuestos;
            foreach ($totalesImpuesto->totalImpuesto as $totalImpuesto) {
                if ($totalImpuesto->codigo == "2" && $totalImpuesto->codigoPorcentaje == "2") {
                    $compra->setSubTotalIva12(floatval($totalImpuesto->baseImponible));
                    $compra->setIva12(floatval($totalImpuesto->valor));
                } else if ($totalImpuesto->codigo == "2" && $totalImpuesto->codigoPorcentaje == "0") {
                    $compra->setSubTotalIva0(floatval($totalImpuesto->baseImponible));
                } else if ($totalImpuesto->codigo == "3") {
                    $compra->setValorICE(floatval($totalImpuesto->valor));
                }
            }
            $compra->setPropina(floatval($infoFactura->propina));
            $compra->setValorTotal(floatval($infoFactura->importeTotal));

            $detalles = $xml->detalles;
            foreach ($detalles->detalle as $detalle) {
                $detalleCompra = new DetalleCompra();
                $detalleCompra->setCompra($compra);
                $detalleCompra->setCodigoProducto($detalle->codigoPrincipal);
                $detalleCompra->setCantidad(floatval($detalle->cantidad));
                $detalleCompra->setNombre($detalle->descripcion);
                $detalleCompra->setPrecioUnitario($detalle->precioUnitario);
                $detalleCompra->setDescuento($detalle->descuento);


                $impuestos = $detalle->impuestos;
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

                $compra->addDetallesCompra($detalleCompra);
                $em->persist($detalleCompra);
            }
            $em->persist($compra);
            $em->flush();
            return $this->redirect($this->generateUrl('entradacompra_show', array('id' => $compra->getId())));
        }

        return $this->redirect($this->generateUrl('entradacompra-nueva'));
    }

    /**
     * Finds and displays a Factura entity.
     *
     * @Route("/{id}", name="entradacompra_show")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:EntradaCompra')->find($id);
        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Compra entity.');
        }
        //dump($entity);die;
        return array(
            'entity' => $entity,
        );
    }

    /**
     * Displays a form to edit an existing Factura entity.
     *
     * @Route("/{id}/editar", name="entradacompra_edit")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:EntradaCompra')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Compra entity.');
        }
        if (!($entity->getFacturaFisica() && $entity->getretencionCreadaId() == null)) {
            $this->get('session')->getFlashBag()->add(
                    'notice', "Solo puede ser editada la factura cargadas manualmente y que no hayan sido utilizadas en una retencion"
            );
            return $this->redirect($this->generateUrl('entradacompra_show', array('id' => $entity->getId())));
        }
        return array(
            'entity' => $entity,
        );
    }

    public function createCompraForm() {

        $builder = $this->createFormBuilder();
        $builder->setAction($this->generateUrl('entradacompra-cargar'));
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

    private function registrarKardex($em, $tipoNombre, $producto, $establecimiento, $numero, $observacion, $fecha, $cantidad, $costo, $costoPromedio, $valorTotal, $stockActual) {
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
        $em->persist($kardex);
        $em->flush();
    }

}
