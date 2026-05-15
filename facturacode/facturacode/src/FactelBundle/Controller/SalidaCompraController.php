<?php

namespace FactelBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use FactelBundle\Entity\SalidaCompra;
use FactelBundle\Entity\Producto;
use FactelBundle\Entity\Kardex;
use FactelBundle\Entity\TipoMovimiento;
//use FactelBundle\Entity\Kardex;
use FactelBundle\Entity\DetalleSalidaCompra;


/**
 * Compra controller.
 *
 * @Route("/comprobantes/salidacompra")
 */
class SalidaCompraController extends Controller {

    /**
     * Lists all Emisor entities.
     *
     * @Route("/", name="salidacompra")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {
        return array();
    }

    /**
     * @Route("/salida_inventario_compra", name="salida_inventario_compra")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function salida_inventario_compraAction() {
        $em = $this->getDoctrine()->getManager();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEntradainventariobEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        
        if ($ptoEmision != null && count($ptoEmision) > 0) {
            $emisor = $ptoEmision[0]->getEstablecimiento()->getEmisor();
            $establecimientos = $em->getRepository('FactelBundle:Establecimiento')->findBy(array(
                'emisor' => $emisor->getId()
            ));
            return array(
                'pto' => $ptoEmision,
                'establecimientos' => $establecimientos,
                'esTraspaso' => false
            );
        } else {
            throw $this->createNotFoundException('El usuario del sistema no tiene asignado un Punto de Emision.');
        }
        //return array();
    }

    /**
     * @Route("/traspaso_inventario_compra", name="traspaso_inventario_compra")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     */
    public function traspaso_inventario_compraAction() {
        $em = $this->getDoctrine()->getManager();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEntradainventariobEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());

        if ($ptoEmision != null && count($ptoEmision) > 0) {
            $emisor = $ptoEmision[0]->getEstablecimiento()->getEmisor();
            $establecimientos = $em->getRepository('FactelBundle:Establecimiento')->findBy(array(
                'emisor' => $emisor->getId()
            ));
            return $this->render("FactelBundle:SalidaCompra:salida_inventario_compra.html.twig", array(
                'pto' => $ptoEmision,
                'establecimientos' => $establecimientos,
                'esTraspaso' => true
            ));
        }

        throw $this->createNotFoundException('El usuario del sistema no tiene asignado un Punto de Emision.');
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/compras", name="all_salidacompra")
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
     * @Route("/eliminar/{id}", name="salidacompra_eliminar")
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
        return $this->redirect($this->generateUrl('salidacompra'));
    }

    /**
     * @Route("/nueva", name="salidacompra-nueva")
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
     * @Route("/guardar-salidacompra-fisica", name="guardar-salidacompra-fisica")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     */
    public function createCompraFisicaAction(Request $request) {
        $fechaEmision = $request->request->get("fechaEmision");
        $numeroFactura = $request->request->get("numeroFactura");
        $observacion = $request->request->get("observacion");
        $tipoMovimiento = $request->request->get("tipoMovimiento", "SALIDA");
        $esTraspaso = $tipoMovimiento === "TRASPASO";
        $establecimientoDestinoId = $request->request->get("establecimientoDestino");
        //$establecimiento_producto = $request->request->get("factelbundle_producto_establecimientos");
        $secuencial = $request->request->get("secuencial");
        $user_id_estab = $this->get("security.context")->gettoken()->getuser()->getId();
        //$numeroAutorizacion = $request->request->get("numeroAutorizacion");
        //$nombre = $request->request->get("nombre");
        //$identificacion = $request->request->get("identificacion");
        //$direccion = $request->request->get("direccion");
        //$idCompra = $request->request->get("idCompra");
        
        //$ruta = $idCompra != null && $idCompra != '' ? $this->generateUrl('compra_edit', array('id' => $idCompra)) : $this->generateUrl('salida_inventario_compra', array());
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

            return $this->redirect($this->generateUrl('salida_inventario_compra'));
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
        $descuentoArray = $request->request->get("descuento");
        $tieneivaArray = $request->request->get("tieneiva");
        $iceArray = $request->request->get("ice");

        if ($cantidadArray == null) {
            $this->get('session')->getFlashBag()->add(
                    'notice', "La Salida de inventario debe contener al menos un producto"
            );
            return $this->redirect($this->generateUrl('salida_inventario_compra'));
        }
        
        $em = $this->getDoctrine()->getManager();
        $userId = $this->get("security.context")->gettoken()->getuser()->getId();
        $user = $em->getRepository('FactelBundle:User')->find($userId);
        $establecimientoOrigen = $user->getPtoEmision()->getEstablecimiento();
        $establecimientoDestino = null;
        if ($esTraspaso) {
            if (empty($establecimientoDestinoId)) {
                $this->get('session')->getFlashBag()->add(
                    'notice', "Debe seleccionar el establecimiento destino para el traspaso."
                );
                return $this->redirect($this->generateUrl('traspaso_inventario_compra'));
            }
            $establecimientoDestino = $em->getRepository('FactelBundle:Establecimiento')->find($establecimientoDestinoId);
            if (!$establecimientoDestino || $establecimientoDestino->getEmisor()->getId() !== $user->getEmisor()->getId()) {
                $this->get('session')->getFlashBag()->add(
                    'notice', "El establecimiento destino no es valido para este emisor."
                );
                return $this->redirect($this->generateUrl('traspaso_inventario_compra'));
            }
            if ($establecimientoOrigen->getId() == $establecimientoDestino->getId()) {
                $this->get('session')->getFlashBag()->add(
                    'notice', "El establecimiento destino debe ser diferente al origen."
                );
                return $this->redirect($this->generateUrl('traspaso_inventario_compra'));
            }
        }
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
        $salidacompra = new SalidaCompra();
        //$compra->setFacturaFisica(true);
        $fechaMovimiento = new \DateTime(str_replace("/", "-", $fechaEmision));
        
        foreach ($cantidadArray as $key => $cantidad) {

            $detalleSalidaCompra = new DetalleSalidaCompra();

            $detalleSalidaCompra->setSalidaCompra($salidacompra);

            //$detalleCompra->setCodigoProducto("N/A");
            $detalleSalidaCompra->setCantidad(floatval($cantidad));
            
            //$entityManager = $this->getDoctrine()->getManager();
            //$new_producto = new Producto();
            
            if($idProductoarray[$key]){
                $producto = $em->getRepository('FactelBundle:Producto')->findOneBy(array(
                    "id" => $idProductoarray[$key],
                    "establecimiento" => $establecimientoOrigen
                ));
            }else{
                $producto = null;
            }
            //dump($producto);die;
            if ($producto == null) {
                $this->get('session')->getFlashBag()->add(
                    'notice', "El producto: ".$nombreProductoArray[$key]." no se encuentra en el establecimiento dado o en el inventario"
                );
                return $this->redirect($this->generateUrl($esTraspaso ? 'traspaso_inventario_compra' : 'salida_inventario_compra'));
                /*    $new_producto->setNombre($nombreProductoArray[$key]);
                        $emisor = $em->getRepository('FactelBundle:Emisor')->findOneBy(array("id" => $user->getEmisor()->getId()));
                    $new_producto->setEmisor($emisor);
                        $categoria = $em->getRepository('FactelBundle:Categoria')->find(array("id" => 0));
                    $new_producto->setCategoria($categoria);
                        $subcategoria = $em->getRepository('FactelBundle:Subcategoria')->find(array("id" => 0));
                    $new_producto->setSubcategoria($subcategoria);
                        $establecimiento = $em->getRepository('FactelBundle:Establecimiento')->find($establecimiento_producto);
                    $new_producto->setEstablecimiento($establecimiento);
                    $new_producto->setBien(1);
                        $impuestoIVA = $em->getRepository('FactelBundle:ImpuestoIVA')->findOneBy(array("codigoPorcentaje" => 2));
                    $new_producto->setImpuestoIVA($impuestoIVA);
                    $new_producto->setCodigoPrincipal($codigoProductoArray[$key]);
                    $new_producto->setStock($nueva_cantidad);
                    $new_producto->setPrecioUnitario(floatval($precioArray[$key]));
                    $new_producto->setPrecio2(0);
                    $new_producto->setPrecio3(0);
                    $em->persist($new_producto);
                    $em->flush();*/
            }

            $stock_anterior = intval($producto->getStock());
            if ($stock_anterior <= 0){
                $this->get('session')->getFlashBag()->add(
                    'notice', "El producto: ".$nombreProductoArray[$key]." no cuenta con stock en el inventario"
                );
                return $this->redirect($this->generateUrl($esTraspaso ? 'traspaso_inventario_compra' : 'salida_inventario_compra'));
            }
            
            $nueva_cantidad = intval($cantidad);
            $baseImponible = floatval($cantidadArray[$key]) * floatval($precioArray[$key]) - floatval($descuentoArray[$key]);
            if($nueva_cantidad > $stock_anterior){
                $this->get('session')->getFlashBag()->add(
                    'notice', "La cantidad excede el numero que hay en el inventario del producto: ".$nombreProductoArray[$key]
                );
                return $this->redirect($this->generateUrl($esTraspaso ? 'traspaso_inventario_compra' : 'salida_inventario_compra'));
            }
            
            if($producto){
                $totalstock = $stock_anterior - $nueva_cantidad;
                $producto->setStock($totalstock);
                //$producto->setPrecioUnitario(floatval($precioArray[$key]));
                $em->flush();
                $costoPromedioOrigen = floatval($producto->getCostoP()) > 0 ? floatval($producto->getCostoP()) : floatval($precioArray[$key]);

                $this->registrarKardex(
                    $em,
                    $esTraspaso ? 'TRASPASO SALIDA' : 'SALIDA INVENTARIO',
                    $producto,
                    $establecimientoOrigen,
                    $numeroFactura,
                    $observacion,
                    $fechaMovimiento,
                    $nueva_cantidad,
                    $costoPromedioOrigen,
                    $costoPromedioOrigen,
                    floatval($baseImponible),
                    $totalstock
                );

                if ($esTraspaso) {
                    $productoDestino = $em->getRepository('FactelBundle:Producto')->findOneBy(array(
                        "codigoPrincipal" => $producto->getCodigoPrincipal(),
                        "emisor" => $producto->getEmisor(),
                        "establecimiento" => $establecimientoDestino
                    ));

                    if (!$productoDestino) {
                        $productoDestino = new Producto();
                        $productoDestino->setNombre($producto->getNombre());
                        $productoDestino->setEmisor($producto->getEmisor());
                        $productoDestino->setCategoria($producto->getCategoria());
                        $productoDestino->setSubcategoria($producto->getSubcategoria());
                        $productoDestino->setEstablecimiento($establecimientoDestino);
                        $productoDestino->setBien($producto->getBien());
                        $productoDestino->setImpuestoIVA($producto->getImpuestoIVA());
                        $productoDestino->setImpuestoICE($producto->getImpuestoICE());
                        $productoDestino->setImpuestoIRBPNR($producto->getImpuestoIRBPNR());
                        $productoDestino->setCodigoPrincipal($producto->getCodigoPrincipal());
                        $productoDestino->setCodigoAuxiliar($producto->getCodigoAuxiliar());
                        $productoDestino->setPrecioUnitario($producto->getPrecioUnitario());
                        $productoDestino->setStock(0);
                    }
                    $stockDestinoAnterior = intval($productoDestino->getStock());
                    $nuevoStockDestino = $stockDestinoAnterior + $nueva_cantidad;
                    $costoPromedioDestino = $this->calcularCostoPromedio(
                        $stockDestinoAnterior,
                        $productoDestino->getCostoP(),
                        $nueva_cantidad,
                        $costoPromedioOrigen
                    );
                    $productoDestino->setStock($nuevoStockDestino);
                    $productoDestino->setCostoP($costoPromedioDestino);
                    $em->persist($productoDestino);
                    $em->flush();

                    $this->registrarKardex(
                        $em,
                        'TRASPASO ENTRADA',
                        $productoDestino,
                        $establecimientoDestino,
                        $numeroFactura,
                        $observacion,
                        $fechaMovimiento,
                        $nueva_cantidad,
                        $costoPromedioOrigen,
                        $costoPromedioDestino,
                        floatval($baseImponible),
                        $nuevoStockDestino
                    );
                }
            }
            //$estabprod = $producto->getEstablecimiento();
            $costo_uni = floatval($precioArray[$key]);
            //var_dump('no entra');die;
            $detalleSalidaCompra->setNombre($nombreProductoArray[$key]);
            $detalleSalidaCompra->setCodigoProducto($codigoProductoArray[$key]);
            $detalleSalidaCompra->setPrecioUnitario(floatval($precioArray[$key]));
            $detalleSalidaCompra->setCostoUnitario(floatval($precioArray[$key]));
            $detalleSalidaCompra->setDescuento(floatval($descuentoArray[$key]));
            $detalleSalidaCompra->setIce(floatval($iceArray[$key]));
                
            $detalleSalidaCompra->setSubTotal($baseImponible);
                $subTotalSinImpuesto +=$baseImponible;
            
            if (isset($tieneivaArray[$key])) {
                    $subTotal12+= $baseImponible;
                    $iva = round($baseImponible * 12 / 100, 2);
                $detalleSalidaCompra->setIva12($iva);
            } else {
                $subTotal0 += $baseImponible;
            }
                $descuento += $detalleSalidaCompra->getDescuento();
                $ice +=$detalleSalidaCompra->getIce();        
            $salidacompra->addDetallesSalidaCompra($detalleSalidaCompra);

            $entitykardex = $this->getDoctrine()->getManager();
            //$tipo_movimiento = $entitykardex->getRepository('FactelBundle:TipoMovimiento')->findOneBy(array('tipo' => 'SALIDA INVENTARIO'));
            $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
            /*$kardex = new Kardex();
            $kardex->setTipo($tipo_movimiento);
            $kardex->setEstablecimiento($producto->getEstablecimiento());
            $kardex->setNum($numeroFactura);
            $kardex->setCodigoproducto($producto);
            $kardex->setObservacion($observacion);
            $kardex->setCantidad($cantidadArray[$key]);
            $fechaModificada = str_replace("/", "-", $fechaEmision);
            $fecha = new \DateTime($fechaModificada);
            $kardex->setFechaEmision($fecha);
            $kardex->setCosto(floatval($precioArray[$key]));
            if($producto->getCostoP() > 0){
                $kardex->setCostop(floatval($producto->getCostoP()));
            }else{
                $kardex->setCostop(floatval($precioArray[$key]));
            }
            $kardex->setValortotal($baseImponible );
            $kardex->setStockActual($totalstock);
            $entitykardex->merge($kardex);
            $entitykardex->flush();
            
            //dump($entradacompra);die;
            //$em->persist($detalleEntradaCompra);
            //$em->flush();*/
            
            
        }
        //dump($salidacompra);die;
            $iva12 = round($subTotal12 * 12 / 100, 2);
            $valorTotal = floatval($subTotalSinImpuesto) + floatval($ice) + $iva12;
            $fechaModificada = str_replace("/", "-", $fechaEmision);
            $fecha = new \DateTime($fechaModificada);
        $salidacompra->setFechaEmision($fecha);
        //$entradacompra->setClaveAcceso($numeroAutorizacion);
        //$entradacompra->setNumeroAutorizacion($numeroAutorizacion);
        $salidacompra->setNumeroFactura($numeroFactura);
        $salidacompra->setSecuencial($secuencial);
        //$entradacompra->setIdentificacionProveedor($identificacion);
        //$entradacompra->setRazonSocialProveedor($nombre);
        //$entradacompra->setNombreComercialProveedor($nombre);
        //$entradacompra->setDireccionMatrizProveedor($direccion);
        $salidacompra->setEmisor($user->getEmisor());
            //$establecimiento = $em->getRepository('FactelBundle:Establecimiento')->find($establecimiento_producto);
        //$salidacompra->setEstablecimiento($establecimiento);
        $salidacompra->setUsuarios($user);
           
        //$compra->setDireccionEstabProveedor($direccion);
        $salidacompra->setTotalSinImpuestos($subTotalSinImpuesto);
        $salidacompra->setTotalDescuento($descuento);
        $salidacompra->setSubTotalIva12($subTotal12);
        if ($esTraspaso) {
            $observacion = trim($observacion . " TRASPASO " . $establecimientoOrigen->getCodigo() . "->" . $establecimientoDestino->getCodigo());
        }
        $salidacompra->setObservacion($observacion);
        $salidacompra->setIva12($iva12);
        $salidacompra->setSubTotalIva0($subTotal0);
        $salidacompra->setValorICE($ice);
        $salidacompra->setPropina(0.00);
        $salidacompra->setValorTotal($valorTotal);
        $salidacompra->setCostoUnitario($costo_uni);
        //dump($user);die;
        $em->persist($salidacompra);
        
        $ptoEmision[0]->setSecuencialSalidaInventario($ptoEmision[0]->getSecuencialSalidaInventario() + 1);
        //dump($ptoEmision[0]);die;
        $em->persist($ptoEmision[0]);
        $em->flush();
        
        /*$this->get('session')->getFlashBag()->add(
            'confirm', "Salida de Inventario Exitosa"
        );*/
        if ($esTraspaso) {
            $this->get('session')->getFlashBag()->add(
                'confirm', "Traspaso realizado correctamente entre establecimientos."
            );
            return $this->redirect($this->generateUrl('traspaso_inventario_compra'));
        }

        return $this->redirect($this->generateUrl('salida_inventario'));
    }

    /**
     *
     * @Route("/cargar", name="salidacompra-cargar")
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
                    return $this->redirect($this->generateUrl('salidacompra-nueva'));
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
            return $this->redirect($this->generateUrl('compra_show', array('id' => $compra->getId())));
        }

        return $this->redirect($this->generateUrl('salidacompra-nueva'));
    }

    /**
     * Finds and displays a Factura entity.
     *
     * @Route("/{id}", name="salidacompra_show")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:SalidaCompra')->find($id);
        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Compra entity.');
        }

        return array(
            'entity' => $entity,
        );
    }

    /**
     * Displays a form to edit an existing Factura entity.
     *
     * @Route("/{id}/editar", name="salidacompra_edit")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Compra')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Compra entity.');
        }
        if (!($entity->getFacturaFisica() && $entity->getretencionCreadaId() == null)) {
            $this->get('session')->getFlashBag()->add(
                    'notice', "Solo puede ser editada la factura cargadas manualmente y que no hayan sido utilizadas en una retencion"
            );
            return $this->redirect($this->generateUrl('salidacompra_show', array('id' => $entity->getId())));
        }
        return array(
            'entity' => $entity,
        );
    }

    public function createCompraForm() {

        $builder = $this->createFormBuilder();
        $builder->setAction($this->generateUrl('salidacompra-cargar'));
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
