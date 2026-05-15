<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\Producto;
use FactelBundle\Entity\Categoria;
use FactelBundle\Entity\Subcategoria;
use FactelBundle\Form\ProductoType;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;

require_once 'reader.php';

/**
 * Producto controller.
 *
 * @Route("/producto")
 */
class ProductoController extends Controller {

    /**
     * Lists all Producto entities.
     *
     * @Route("/", name="producto")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function indexAction() {
        $em = $this->getDoctrine()->getManager();
        $deleteForms = array();
        $emisor = '';
        if ($this->get("security.context")->isGranted("ROLE_ADMIN")) {
            $entities = $em->getRepository('FactelBundle:Producto')->findProductos();
            $user = $this->get("security.context")->getToken()->getUser();
            $emisor = '';
        } else {
            $user = $this->get("security.context")->getToken()->getUser();
            $entities = $em->getRepository('FactelBundle:Producto')->findProductosEmisorindex($user->getEmisor()->getId());
            $user = $this->get("security.context")->getToken()->getUser();
            $idEmisor = $user->getEmisor()->getId();
            $emisor = $em->getRepository('FactelBundle:Emisor')->findOneById($idEmisor);
        }
        

        foreach ($entities as $entity) {
            $deleteForms[$entity->getId()] = $this->createDeleteForm($entity->getId())->createView();
        }
        
        return array(
            'entities' => $entities,
            'deleteForms' => $deleteForms,
            'emisor' => $emisor
        );
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/productos", name="all_product")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function productosAction() {
        $em = $this->getDoctrine()->getManager();
        $user = $this->get("security.context")->getToken()->getUser();
        $idEmisor = $user->getEmisor()->getId();
        $sEcho = $_GET['sEcho'] ?? '';
        $iDisplayStart = isset($_GET['iDisplayStart']) ? intval($_GET['iDisplayStart']) : 0;
        $iDisplayLength = isset($_GET['iDisplayLength']) ? intval($_GET['iDisplayLength']) : 10;
        $sSearch = $_GET['sSearch'] ?? '';
    
        // Total number of records without filtering
        $idestab = $user->getPtoEmision()->getEstablecimiento()->getId();
        $count = $em->getRepository('FactelBundle:Producto')->cantidadProductosestab($idEmisor,$idestab);
    
        // Records with filtering and pagination
        $entities = $em->getRepository('FactelBundle:Producto')->findTodosProductoscompras($sSearch, $iDisplayStart, $iDisplayLength, $idEmisor,$idestab);
    
        // Total number of records after filtering
        $totalDisplayRecords = $sSearch != "" ? count($entities) : $count;
    
        $clienteArray = [];
        foreach ($entities as $entity) {
            $iva = $entity->getImpuestoIVA()->getcodigoPorcentaje();
            $tarifa = $entity->getImpuestoIVA()->getTarifa();
            $ice = $entity->getImpuestoICE();
            $ice = $ice ? true : false;
    
            $stock = $entity->getStock();
            if($entity->getBien() == 1){
                $stock = $entity->getStock();
            }else{
                $stock = 'servicio: stock '.$entity->getStock();
            }
            $IRBPNR = $entity->getImpuestoIRBPNR();
            $IRBPNR = $IRBPNR ? true : false;
    
            $clienteArray[] = [
                $entity->getId(),
                $entity->getCodigoPrincipal(),
                $entity->getCodigoAuxiliar(),
                $entity->getNombre(),
                $entity->getPrecioUnitario(),
                $stock,
                $iva,
                $ice,
                $IRBPNR,
                $tarifa,
                $entity->getTieneSubsidio(),
                $entity->getPrecioSinSubsidio()
            ];
        }
    
        $arr = [
            "sEcho" => intval($sEcho),
            "iTotalRecords" => (int)$count,
            "iTotalDisplayRecords" => (int)$totalDisplayRecords,
            'aaData' => $clienteArray
        ];
    
        return new Response(json_encode($arr), 200, ['Content-Type' => 'application/json']);
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/productos2", name="all_product2")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function productos2Action() {
        $em = $this->getDoctrine()->getManager();
        $user = $this->get("security.context")->getToken()->getUser();
        $idEmisor = $user->getEmisor()->getId();
        $sEcho = $_GET['sEcho'] ?? '';
        $iDisplayStart = isset($_GET['iDisplayStart']) ? intval($_GET['iDisplayStart']) : 0;
        $iDisplayLength = isset($_GET['iDisplayLength']) ? intval($_GET['iDisplayLength']) : 10;
        $sSearch = $_GET['sSearch'] ?? '';
        // Total number of records without filtering
        $count = $em->getRepository('FactelBundle:Producto')->cantidadProductos($idEmisor);
    
        // Records with filtering and pagination
        $entities = $em->getRepository('FactelBundle:Producto')->findTodosProductos($sSearch, $iDisplayStart, $iDisplayLength, $idEmisor);
    
        // Total number of records after filtering
        $totalDisplayRecords = $sSearch != "" ? count($entities) : $count;
    
        $clienteArray = [];
        foreach ($entities as $entity) {
            $iva = $entity->getImpuestoIVA()->getcodigoPorcentaje();
            $tarifa = $entity->getImpuestoIVA()->getTarifa();
            $ice = $entity->getImpuestoICE();
            $ice = $ice ? true : false;
    
            $stock = $entity->getStock();
            if($entity->getBien() == 1){
                $stock = $entity->getStock();
            }else{
                $stock = 'servicio: stock '.$entity->getStock();
            }
            $IRBPNR = $entity->getImpuestoIRBPNR();
            $IRBPNR = $IRBPNR ? true : false;
    
            $clienteArray[] = [
                $entity->getId(),
                $entity->getCodigoPrincipal(),
                $entity->getCodigoAuxiliar(),
                $entity->getNombre(),
                $entity->getPrecioUnitario(),
                $stock,
                $iva,
                $ice,
                $IRBPNR,
                $tarifa,
                $entity->getTieneSubsidio(),
                $entity->getPrecioSinSubsidio()
            ];
        }
    
        $arr = [
            "sEcho" => intval($sEcho),
            "iTotalRecords" => (int)$count,
            "iTotalDisplayRecords" => (int)$totalDisplayRecords,
            'aaData' => $clienteArray
        ];
    
        return new Response(json_encode($arr), 200, ['Content-Type' => 'application/json']);
    }

       /**
     * Lists all Cliente entities.
     *
     * @Route("/all_product3reporte", name="all_product3reporte")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function all_product3reporteAction($sSearch = "") {
        
        if (isset($_GET['sEcho'])) {
            $sEcho = $_GET['sEcho'];
        }
        $iDisplayStart = 0;
        if (isset($_GET['iDisplayStart'])) {
            $iDisplayStart = intval($_GET['iDisplayStart']);
        }
        $iDisplayLength = 100000;
        if (isset($_GET['iDisplayLength'])) {
            $iDisplayLength = intval($_GET['iDisplayLength']);
        }
        if (isset($_GET['sSearch'])) {
            $sSearch = $_GET['sSearch'];
        }



        $datos = explode("&", $sSearch);
        
        $idalmacen = "";
        if (count($datos) == 2) {
            $search = $datos[1];
            $estab = $datos[0];
            $idalmacen = $datos[0];
        }else{
            $estab = 'consolidado';
            $idalmacen = 'consolidado';
        }
        
        
        $em = $this->getDoctrine()->getManager();
        $user = $this->get("security.context")->getToken()->getUser();
        $idEmisor = $user->getEmisor()->getId();
        
        

        //$count = $em->getRepository('FactelBundle:Producto')->cantidadProductos3($idEmisor,$sSearch,$estab);
        $count = $em->getRepository('FactelBundle:Producto')->findTodosProductos2reporte($sSearch, $iDisplayStart, $iDisplayLength, $idEmisor, $estab);
        
        //dump($count);
        $count = count($count);
        //dump($count);die;
        //dump($sSearch);die;
        $entities = $em->getRepository('FactelBundle:Producto')->findTodosProductos2reporte($sSearch, $iDisplayStart, $iDisplayLength, $idEmisor, $estab);
        
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            //$totalDisplayRecords = count($entities);
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Producto')->findTodosProductos2reporte($sSearch, $iDisplayStart, 1000000, $idEmisor, $estab));
        }
        $clienteArray = array();
        $i = 0;
        $datos = explode("&", $sSearch);
        
        $idalmacen = "";
        if (count($datos) == 2) {
            $search = $datos[1];
            $idalmacen = $datos[0];
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Producto')->findTodosProductos2reporte($sSearch, $iDisplayStart, 1000000, $idEmisor, $estab));
        }else{
            $idalmacen = 'consolidado';
        }
        
        
        if($idalmacen == 'consolidado'){
            foreach ($entities as $entity) {
                
                $producto = $em->getRepository('FactelBundle:Producto')->find($entity['id']);
                $iva = $producto->getImpuestoIVA()->getcodigoPorcentaje();
                $tarifa = $producto->getImpuestoIVA()->getTarifa();
                $ice = $producto->getImpuestoICE();
                if ($ice != null) {
                    $ice = $entity->getProducto()->getImpuestoICE()->getTarifa();
                } else {
                    $ice = false;
                }
                
                

                

                $IRBPNR = $producto->getImpuestoIRBPNR();
                if ($IRBPNR != null) {
                    $IRBPNR = $producto->getImpuestoIRBPNR()->getTarifa();
                } else {
                    $IRBPNR = false;
                }
                if($entity['almanombre'] == null || $entity['almanombre'] == "null" || $entity['almanombre'] == "false"){
                    //$almacen = '---';
                    //$almacen = 'productos que faltan por asignar establecimiento';
                    $almacen = false;
                }else{
                    $almacen = $entity['almanombre'];
                }
                if($entity['bien'] == false){
                    $bien = 'Servicio';
                    $stock = 0;
                }else{
                    $bien = 'Bien';
                    $stock = $entity['stock'];
                }
                
                if($entity['stock'] == NULL){
                    $stock = 0;   
                }
                if($entity['precioUnitario'] == NULL){
                    $costop = 0;
                }else{
                    $costop = $entity['precioUnitario'];
                }
                $clienteArray[$i] = [$entity['id'], $entity['codigoPrincipal'], $entity['codigoAuxiliar'], $entity['nombre'], $costop, $stock , $almacen, $tarifa, $ice, $IRBPNR, $bien];
                $i++;
            }
        }else if($idalmacen == 'servicio'){
                foreach ($entities as $entity) {
                    $iva = $entity->getImpuestoIVA()->getcodigoPorcentaje();
                    $tarifa = $entity->getImpuestoIVA()->getTarifa();
                    $ice = $entity->getImpuestoICE();
                    if ($ice != null) {
                        $ice = $entity->getImpuestoICE()->getTarifa();
                    } else {
                        $ice = false;
                    }
                    $stock = $entity->getStock();
                    $IRBPNR = $entity->getImpuestoIRBPNR();
                    if ($IRBPNR != null) {
                        $IRBPNR = $entity->getImpuestoIRBPNR()->getTarifa();
                    } else {
                        $IRBPNR = false;
                    }
                    if($entity->getEstablecimiento()->getAlmacen() == null){
                        $almacen = '---';
                    }else{
                        $almacen = $entity->getEstablecimiento()->getAlmacen()->getNombre();
                    }

                    if($entity->getBien() == false){
                        $bien = 'Servicio';
                    }else{
                        $bien = 'Bien';
                    }
                    
                    $clienteArray[$i] = [$entity->getId(), $entity->getCodigoPrincipal(), $entity->getCodigoAuxiliar(), $entity->getNombre(), $entity->getPrecioUnitario(), $stock , $tarifa, $ice, $IRBPNR, $bien];
                    $i++;
                }
        }else if($idalmacen == 'productosincontrol'){
                foreach ($entities as $entity) {
                    $iva = $entity->getImpuestoIVA()->getcodigoPorcentaje();
                    $tarifa = $entity->getImpuestoIVA()->getTarifa();
                    $ice = $entity->getImpuestoICE();
                    if ($ice != null) {
                        $ice = $entity->getImpuestoICE()->getTarifa();
                    } else {
                        $ice = false;
                    }
                    $stock = $entity->getStock();
                    $IRBPNR = $entity->getImpuestoIRBPNR();
                    if ($IRBPNR != null) {
                        $IRBPNR = $entity->getImpuestoIRBPNR()->getTarifa();
                    } else {
                        $IRBPNR = false;
                    }
                    if($entity->getEstablecimiento()->getAlmacen() == null){
                        $almacen = '---';
                    }else{
                        $almacen = $entity->getEstablecimiento()->getAlmacen()->getNombre();
                    }

                    if($entity->getBien() == false){
                        $bien = 'Servicio';
                    }else{
                        $bien = 'Bien';
                    }
    
                    $clienteArray[$i] = [$entity->getId(), $entity->getCodigoPrincipal(), $entity->getCodigoAuxiliar(), $entity->getNombre(), $entity->getPrecioUnitario(), $stock , $tarifa, $ice, $IRBPNR, $bien];
                    $i++;
                }
            
        }else{
            foreach ($entities as $entity) {
                
                $iva = $entity->getImpuestoIVA()->getcodigoPorcentaje();
                $tarifa = $entity->getImpuestoIVA()->getTarifa();
                $ice = $entity->getImpuestoICE();
                if ($ice != null) {
                    $ice = $entity->getImpuestoICE()->getTarifa();
                } else {
                    $ice = false;
                }
                $stock = $entity->getStock();
                
                $IRBPNR = $entity->getImpuestoIRBPNR();
                if ($IRBPNR != null) {
                    $IRBPNR = $entity->getImpuestoIRBPNR()->getTarifa();
                } else {
                    $IRBPNR = false;
                }
                if($entity->getEstablecimiento() == null){
                    $almacen = '---';
                }else{
                    $almacen = $entity->getEstablecimiento()->getNombre();
                }
                if($entity->getBien() == false){
                    $bien = 'Servicio';
                    $stock = 0;
                }else{
                    $bien = 'Bien';
                }

                if($entity->getPrecioUnitario() == NULL){
                    $costop = 0;
                }else{
                    $costop = $entity->getPrecioUnitario();
                }
                if($stock == NULL){
                    $stock = 0;
                }

                
                $clienteArray[$i] = [$entity->getId(), $entity->getCodigoPrincipal(), $entity->getCodigoAuxiliar(), $entity->getNombre(), $costop, $stock, $almacen, $tarifa   , $ice, $IRBPNR, $bien];
                $i++;
            }
        }
        
        //dump($clienteArray);die;
        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $clienteArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/productos_cantidad_establecimiento", name="all_product_cantidad_establecimiento")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function productoscantidadestablecimientoAction() {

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
        $user = $this->get("security.context")->getToken()->getUser();
        $idEmisor = $user->getEmisor()->getId();
        $establecimiento = $user->getPtoEmision()->getEstablecimiento()->getId();
        $count = $em->getRepository('FactelBundle:Producto')->cantidadProductosestab($idEmisor,$establecimiento);
        $entities = $em->getRepository('FactelBundle:Producto')->findTodosProductosEstab($sSearch, $iDisplayStart, $iDisplayLength, $idEmisor,$establecimiento);
        $totalDisplayRecords = $count;

        /*if ($sSearch != "") {
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Producto')->findTodosProductos($sSearch, $iDisplayStart, 1000000, $idEmisor));
        }*/
        if ($sSearch != "") {
            $totalDisplayRecords = count(
                $em->getRepository('FactelBundle:Producto')->findTodosProductosEstab($sSearch, 0, 1000000, $idEmisor,$establecimiento)
            );
        }
        $clienteArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $iva = $entity->getImpuestoIVA()->getcodigoPorcentaje();
            $tarifa = $entity->getImpuestoIVA()->getTarifa();
            $ice = $entity->getImpuestoICE();
            if ($ice != null) {
                $ice = true;
            } else {
                $ice = false;
            }

            $IRBPNR = $entity->getImpuestoIRBPNR();
            if ($IRBPNR != null) {
                $IRBPNR = true;
            } else {
                $IRBPNR = false;
            }
            $stock = $entity->getStock();
            if($stock == null){
                $stock = 0;
            }
            $costoUnitario = 0;
            $cantidad = '<input type="number" id="cantidadmodal'.$entity->getId().'" name="cantidadmodal'.$entity->getId().'" style="width: 50px;text-align:center" value="1">';
            /*if($entity->getCostop() == null or $entity->getCostop() == ''){
                $costopromedio = 0;*/
                $costoUnitario = $entity->getPrecioUnitario();
            /*}else{
                $costopromedio = $entity->getCostop();
                $costoUnitario = $entity->getCostop();
            }*/
            
            $clienteArray[$i] = [$entity->getId(), $entity->getCodigoPrincipal(), $entity->getCodigoAuxiliar(), $entity->getNombre(), $costoUnitario, $iva, $ice, $IRBPNR, $tarifa, $entity->getTieneSubsidio(), $entity->getPrecioSinSubsidio(),$cantidad,$stock];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $clienteArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * 
     * @Route("/producto_obteneralmacen", name="producto_obteneralmacen")
     * @Secure(roles="ROLE_EMISOR_ADMIN,ROLE_EMISOR")
     * @Method("POST")
     */

     public function producto_obteneralmacen() {
        
        $em = $this->getDoctrine()->getManager();
        $user = $this->get("security.context")->getToken()->getUser();
        
        $estab = $this->get("security.context")->getToken()->getUser()->getPtoEmision()->getEstablecimiento()->getId();
        $idEmisor = $user->getEmisor()->getId();
        //$emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        
        $entities = $em->getRepository('FactelBundle:Establecimiento')->findEstablecimientosEmisor($idEmisor);
        
        $facturaArray = array();
        $i=0;        
        
        // Recorrer el resultado y acceder a los datos de cada entidad
        foreach ($entities as $entity) {
            // Depurar el valor de $entity
            
            
            // Verificar que $entity es un objeto antes de llamar a getId() y getNombre()
            if (is_object($entity[0])) {
                $facturaArray[$i] = [$entity[0]->getId(), $entity[0]->getNombre()];
                $i++;
            } else {
                // Manejar el caso en el que $entity no es un objeto
                echo "Error: \$entity no es un objeto.";
            }
        }  
        
        $post_data = json_encode($facturaArray);
        
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));        
    }
    
    /**
     * Lists all Cliente entities.
     *
     * @Route("/productos_factura", name="all_product_factura")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function productos_facturaAction() {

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
        $user = $this->get("security.context")->getToken()->getUser();
        $idEmisor = $user->getEmisor()->getId();
        $idestab = $user->getPtoEmision()->getEstablecimiento()->getId();
        $count = $em->getRepository('FactelBundle:Producto')->cantidadProductosestab($idEmisor,$idestab);
        $entities = $em->getRepository('FactelBundle:Producto')->findTodosProductosFactura($sSearch, $iDisplayStart, $iDisplayLength, $idEmisor,$idestab);
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($entities);
        }
        $clienteArray = array();
        $i = 0;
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
            $clienteArray[$i] = [$entity->getId(), $entity->getCodigoPrincipal(), $entity->getCodigoAuxiliar(), $entity->getNombre(), $entity->getPrecioUnitario(),$stock, $iva, $ice, $IRBPNR, $tarifa, $entity->getTieneSubsidio(), $entity->getPrecioSinSubsidio(),$entity->getBien()];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $clienteArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/last_producto", name="last_producto")
     * @Method("POST")
     */
    public function lastAction() {

        $factura = new Producto();

        $em = $this->getDoctrine()->getManager();
        
        $idNuevoProducto = $em->getRepository('FactelBundle:Producto')->findLastId();
        $idNuevo = $idNuevoProducto[0]["id"] + 1;
        $arr = array(
            "estado" => "exitoso",
            "lastId" => $idNuevo,
        );

        $post_data = json_encode($arr);
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

      /**
     * 
     * @Route("/producto_addcategoria", name="producto_addcategoria")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("POST")
     */

     public function producto_addcategoria() {
        
        $em = $this->getDoctrine()->getManager();
        $user = $this->get("security.context")->getToken()->getUser();
        
        $idEmisor = $user->getEmisor()->getId();
        //$emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        
        $entities = $em->getRepository('FactelBundle:Producto')->buscarcategoriaid($idEmisor);
        
        $facturaArray = array();
        $i=0;

        foreach ($entities as $entity) {
            
            $facturaArray[$i] = [$entity[1],$entity[2]];   
                $i++;
        }
        $post_data = json_encode($facturaArray);
        
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));        
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/factura_producto", name="factura_producto")
     * @Method("POST")
     */
    public function createProductAction(Request $request) {
        $producto = new Producto();

        $em = $this->getDoctrine()->getManager();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        if ($ptoEmision != null && count($ptoEmision) > 0) {
            $establecimiento = $ptoEmision[0]->getEstablecimiento();
            $emisor = $establecimiento->getEmisor();
        }
        $prodexist = $em->getRepository('FactelBundle:Producto')->findOneBy(array('emisor' => $emisor->getId(), 'codigoPrincipal' => $request->request->get("codigoPrincipal")));
        if($prodexist == null){
            $producto->setCodigoPrincipal($request->request->get("codigoPrincipal"));
            $producto->setCodigoAuxiliar($request->request->get("codigoAuxiliar"));
            $categoria = $em->getRepository('FactelBundle:Categoria')->find($request->request->get("categoria"));
            $subcategoria = $em->getRepository('FactelBundle:Subcategoria')->find($request->request->get("subcategoria"));
            
            $producto->setEmisor($emisor);
            $producto->setPrecioUnitario($request->request->get("precioUnitario"));
            $producto->setStock($request->request->get("stock"));
            $producto->setNombre($request->request->get("nombre"));
            $producto->setBien($request->request->get("bienoservicio"));
            $producto->setCategoria($categoria);
            $producto->setSubcategoria($subcategoria);
            
            
            $impuestoIVA = $em->getRepository('FactelBundle:ImpuestoIVA')->findOneBy(array("codigoPorcentaje" => $request->request->get("impuestoIVA")));

            $producto->setImpuestoIVA($impuestoIVA);

            $em->persist($producto);
            $em->flush();
            $arr = array(
                "estado" => "exitoso"
            );
        }else{
            $arr = array(
                "estado" => false
            );
        }

        $post_data = json_encode($arr);
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * Creates a new Producto entity.
     *
     * @Route("/", name="producto_create")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template("FactelBundle:Producto:new.html.twig")
     */
    public function createAction(Request $request) {
        $entity = new Producto();
        $form = $this->createCreateForm($entity);
        $form->handleRequest($request);

        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $user = $this->get("security.context")->getToken()->getUser();
            $estab = $user->getPtoEmision()->getEstablecimiento()->getId();
            $producto = $em->getRepository("FactelBundle:Producto")->findBy(array("codigoPrincipal" => $entity->getCodigoPrincipal(), "emisor" => $user->getEmisor(), 'establecimiento' => $estab));
            if ($producto) {
                $this->get('session')->getFlashBag()->add('error', "Ya existe un producto con el codigo principal " . $entity->getCodigoPrincipal(). 'en el establecimiento');
            } else {
                $tieneSubsidio = $request->request->get("tieneSubsidio");
                $precioSinSubsidio = $request->request->get("precioSinSubsidio");
                if ($tieneSubsidio && boolval($tieneSubsidio)) {
                    $entity->setTieneSubsidio(true);
                    $entity->setPrecioSinSubsidio($precioSinSubsidio);
                } else {
                    $entity->setTieneSubsidio(false);
                    $entity->setPrecioSinSubsidio(0);
                }
                $em->persist($entity);
                $em->flush();
            }
            return $this->redirect($this->generateUrl('producto'));
        }

        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * Creates a form to create a Producto entity.
     *
     * @param Producto $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createCreateForm(Producto $entity) {
        $form = $this->createForm(new ProductoType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('producto_create'),
            'method' => 'POST',
        ));

        return $form;
    }

    /**
     * Displays a form to create a new Producto entity.
     *
     * @Route("/nuevo", name="producto_new")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function newAction() {
        $user = $this->get("security.context")->getToken()->getUser();
        $pto = $user->getPtoEmision();
        if($pto == null){
            $this->get('session')->getFlashBag()->add(
                'error', "El Usuario no tiene un Punto de Emisión, asigne uno a este usuario para continuar"
            );
            return $this->redirect($this->generateUrl('producto'));
        }
        $entity = new Producto();
        $form = $this->createCreateForm($entity);
        
        return array(
            'entity' => $entity,
            'form' => $form->createView(),
        );
    }

    /**
     * @Route("/cargar", name="producto_load")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function cargarProductoAction() {
        $form = $this->createProductoForm();

        return array(
            'form' => $form->createView(),
        );
    }

    /**
     * Plantilla Excel (TSV con extensión .xls) para carga masiva de productos.
     *
     * @Route("/plantilla-carga-productos", name="producto_plantilla_carga")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     */
    public function descargarPlantillaCargaProductosAction() {
        $cabeceras = array(
            'Nombre',
            'Codigo principal',
            'Codigo auxiliar',
            'Precio unitario',
            'Codigo IVA',
            'Codigo ICE',
            'Codigo IRBPNR',
            'Bien o servicio',
            'Stock',
            'Codigo establecimiento',
            'Categoria',
            'Subcategoria',
        );
        $ejemplo = array(
            'Producto ejemplo',
            'SKU-0001',
            'AUX-01',
            '10.50',
            '2',
            '',
            '',
            'BIEN',
            '100',
            '001',
            'General',
            'General',
        );
        $lineas = array(implode("\t", $cabeceras), implode("\t", $ejemplo));
        $content = "\xEF\xBB\xBF" . implode("\r\n", $lineas) . "\r\n";
        $response = new Response($content);
        $response->headers->set('Content-Type', 'application/vnd.ms-excel; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="PlantillaCargaProductos.xls"');

        return $response;
    }

    /**
     *
     * @Route("/cargar", name="producto_create_masivo")
     * @Method("POST")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     */
    public function createProductoAction(Request $request) {
        $form = $this->createProductoForm();
        $form->handleRequest($request);
        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
            $emisor = $em->getRepository('FactelBundle:Emisor')->find($emisorId);

            $newFile = $form['Productos']->getData();
            date_default_timezone_set("America/Guayaquil");
            $fecha = date("dmYHis");
            $fileName = "ProductoAutomatico-" . $fecha . ".xls";
            $newFile->move($this->getUploadRootDir(), $fileName);
            $data = new Spreadsheet_Excel_Reader();
            $data->Spreadsheet_Excel_Reader();
            $data->setOutputEncoding('UTF-8');
            $productoCreado = 0;
            $productoActualizado = 0;

            $data->read($this->getUploadRootDir() . '/' . $fileName);
            for ($i = 2; $i <= $data->sheets[0]['numRows']; $i++) {

                if (isset($data->sheets[0]['cells'][$i][1]) && isset($data->sheets[0]['cells'][$i][2]) && isset($data->sheets[0]['cells'][$i][4]) && isset($data->sheets[0]['cells'][$i][5])) {
                    if (isset($data->sheets[0]['cells'][$i][1])) {
                        $contenido = $data->sheets[0]['cells'][$i][1];
                        $contenido = preg_replace('/[^A-Za-z0-9\s\-]/', '', $contenido);
                        $contenido = str_replace("'", "", $contenido);
                        $contenidoConv = @iconv('UTF-8', 'ASCII//TRANSLIT', $contenido);
                        if ($contenidoConv !== false) {
                            $contenido = $contenidoConv;
                        }
                        $data->sheets[0]['cells'][$i][1] = str_replace('"', '', $contenido);
                    }

                    $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                    if ($ptoEmision === null || count($ptoEmision) === 0) {
                        $this->get('session')->getFlashBag()->add('error', 'El usuario no tiene punto de emisión; no se puede determinar el establecimiento por defecto para la carga de productos.');
                        return $this->redirect($this->generateUrl('producto_load'));
                    }
                    $establecimientoPorDefecto = $ptoEmision[0]->getEstablecimiento();

                    $codigoEstCell = '';
                    if (isset($data->sheets[0]['cells'][$i][10])) {
                        $codigoEstCell = trim((string) $data->sheets[0]['cells'][$i][10]);
                    }
                    $estableee = $establecimientoPorDefecto;
                    if ($codigoEstCell !== '') {
                        $estFound = $em->getRepository('FactelBundle:Establecimiento')->findOneBy(array("codigo" => $codigoEstCell, "emisor" => $emisor));
                        if (!$estFound) {
                            $this->get('session')->getFlashBag()->add(
                                'error',
                                'Error al cargar la fila ' . $i . ': el establecimiento con código "' . $codigoEstCell . '" no existe para su emisor.'
                            );
                            return $this->redirect($this->generateUrl('producto_load'));
                        }
                        $estableee = $estFound;
                    }

                    if (!isset($data->sheets[0]['cells'][$i][2])) {
                        $fechaHoy = date('Ymd');
                        $codigo = bin2hex(random_bytes(5));
                        $codigoPrincipal = $codigo;
                        $productoDup = $em->getRepository('FactelBundle:Producto')->findOneBy(array(
                            "codigoPrincipal" => $codigoPrincipal,
                            "emisor" => $emisorId,
                            "establecimiento" => $estableee,
                        ));
                        if ($productoDup != null) {
                            $codigoPrincipal = $codigo . $fechaHoy;
                        }
                    } else {
                        $codigoPrincipal = utf8_encode($data->sheets[0]['cells'][$i][2]);
                    }

                    $producto = $em->getRepository('FactelBundle:Producto')->findOneBy(array(
                        "codigoPrincipal" => $codigoPrincipal,
                        "emisor" => $emisorId,
                        "establecimiento" => $estableee,
                    ));

                    if (!$producto) {
                        $producto = new \FactelBundle\Entity\Producto();
                        $producto->setEmisor($emisor);
                        $productoCreado++;
                    } else {
                        $productoActualizado ++;
                    }

                    $producto->setNombre(utf8_encode($data->sheets[0]['cells'][$i][1]));
                    $producto->setCodigoPrincipal($codigoPrincipal);

                    if (isset($data->sheets[0]['cells'][$i][3])) {
                        $producto->setCodigoAuxiliar(utf8_encode($data->sheets[0]['cells'][$i][3]));
                    }
                    $producto->setPrecioUnitario($data->sheets[0]['cells'][$i][4]);

                    $codigoIVA = '2';
                    if (isset($data->sheets[0]['cells'][$i][5])) {
                        $rawIva = trim((string) $data->sheets[0]['cells'][$i][5]);
                        if ($rawIva !== '') {
                            $codigoIVA = $rawIva;
                        }
                    }
                    if (is_numeric($codigoIVA)) {
                        $codigoIVA = (string) (int) $codigoIVA;
                    }
                    $impuestoIVA = $em->getRepository('FactelBundle:ImpuestoIVA')->findOneBy(array("codigoPorcentaje" => $codigoIVA));
                    if (!$impuestoIVA) {
                        $impuestoIVA = $em->getRepository('FactelBundle:ImpuestoIVA')->findOneBy(array("codigoPorcentaje" => '2'));
                    }
                    if ($impuestoIVA) {
                        $producto->setImpuestoIVA($impuestoIVA);
                    }

                    if (isset($data->sheets[0]['cells'][$i][6])) {
                        $codigoICE = $data->sheets[0]['cells'][$i][6];
                        $impuestoICE = $em->getRepository('FactelBundle:ImpuestoICE')->findOneBy(array("codigoPorcentaje" => $codigoICE));
                        if ($impuestoICE) {
                            $producto->setImpuestoICE($impuestoICE);
                        }
                    }
                    if (isset($data->sheets[0]['cells'][$i][7])) {
                        $codigoIRBPNR = $data->sheets[0]['cells'][$i][7];
                        $impuestoIRBPNR = $em->getRepository('FactelBundle:ImpuestoIRBPNR')->findOneBy(array("codigoPorcentaje" => $codigoIRBPNR));
                        if ($impuestoIRBPNR) {
                            $producto->setImpuestoIRBPNR($impuestoIRBPNR);
                        }
                    }

                    $esBien = true;
                    if (isset($data->sheets[0]['cells'][$i][8])) {
                        $bienStr = strtoupper(trim((string) $data->sheets[0]['cells'][$i][8]));
                        $esBien = in_array($bienStr, array('BIEN', '1', 'S', 'SI', 'SÍ', 'TRUE', 'VERDADERO'), true);
                    }
                    $producto->setBien($esBien ? 1 : 0);

                    if ($esBien) {
                        $stock = 0;
                        if (isset($data->sheets[0]['cells'][$i][9])) {
                            $stock = (int) $data->sheets[0]['cells'][$i][9];
                        }
                        $producto->setStock($stock);
                    } else {
                        $producto->setStock(0);
                    }

                    $producto->setEstablecimiento($estableee);

                    if (isset($data->sheets[0]['cells'][$i][11])) {
                        $catego = $data->sheets[0]['cells'][$i][11];
                        $entitimanager = $this->getDoctrine()->getManager();
                        $categoriaa = $entitimanager->getRepository('FactelBundle:Categoria')->findOneBy(array("nombre" => $catego, "emisor" => $emisor));
                        if ($categoriaa == null) {
                            $categoriaa = new Categoria();
                            $categoriaa->setEmisor($emisor);
                            $categoriaa->setNombre($catego);
                            $categoriaa->setDescripcion('subido desde excel');
                            $entitimanager->persist($categoriaa);
                            $entitimanager->flush();
                        }
                        $producto->setCategoria($categoriaa);
                    }
                    if (isset($data->sheets[0]['cells'][$i][12]) && $producto->getCategoria()) {
                        $subcatego = $data->sheets[0]['cells'][$i][12];
                        $entitimanager2 = $this->getDoctrine()->getManager();
                        $subcategoriaa = $entitimanager2->getRepository('FactelBundle:Subcategoria')->findOneBy(array("nombre" => $subcatego, "emisor" => $emisor));

                        if ($subcategoriaa == null) {
                            $subcategoriaa = new Subcategoria();
                            $subcategoriaa->setEmisor($emisor);
                            $subcategoriaa->setNombre($subcatego);
                            $subcategoriaa->setCategoria($producto->getCategoria());
                            $subcategoriaa->setDescripcion('subido desde excel');
                            $entitimanager2->persist($subcategoriaa);
                            $entitimanager2->flush();
                        }
                        $producto->setSubcategoria($subcategoriaa);
                    }

                    if (!$producto->getCategoria()) {
                        $categoriasDef = $em->getRepository('FactelBundle:Categoria')->findBy(array('emisor' => $emisor), array('id' => 'ASC'), 1);
                        if (count($categoriasDef) === 0) {
                            $this->get('session')->getFlashBag()->add(
                                'error',
                                'Fila ' . $i . ': no hay categorías para su emisor. Cree una categoría o complete la columna 11 (Categoría) en el Excel.'
                            );
                            return $this->redirect($this->generateUrl('producto_load'));
                        }
                        $producto->setCategoria($categoriasDef[0]);
                    }
                    if (!$producto->getSubcategoria()) {
                        $subcatsDef = $em->getRepository('FactelBundle:Subcategoria')->findBy(
                            array('emisor' => $emisor, 'categoria' => $producto->getCategoria()),
                            array('id' => 'ASC'),
                            1
                        );
                        if (count($subcatsDef) === 0) {
                            $this->get('session')->getFlashBag()->add(
                                'error',
                                'Fila ' . $i . ': no hay subcategoría para la categoría seleccionada. Cree una subcategoría o complete la columna 12 (Subcategoría) en el Excel.'
                            );
                            return $this->redirect($this->generateUrl('producto_load'));
                        }
                        $producto->setSubcategoria($subcatsDef[0]);
                    }

                    $em->persist($producto);
                }
            }

            $em->flush();
            $this->get('session')->getFlashBag()->add(
                'notice',
                'Productos creados: ' . $productoCreado . '. Productos actualizados: ' . $productoActualizado
            );
        }
        return $this->redirect($this->generateUrl('producto'));
    }

      /**
     * Lists all Cliente entities.
     *
     * @Route("/productos_factura_cinco", name="all_product_factura_cinco")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function productos_factura_cincoAction() {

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
        $user = $this->get("security.context")->getToken()->getUser();
        $idEmisor = $user->getEmisor()->getId();

        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        if ($ptoEmision != null && count($ptoEmision) > 0) {
            $establecimiento = $ptoEmision[0]->getEstablecimiento();
            $idEstab = $establecimiento->getId();    
        }
        
        
        $count = $em->getRepository('FactelBundle:Producto')->cantidadProductosestab($idEmisor,$idEstab);
        
        $entities = $em->getRepository('FactelBundle:Producto')->findTodosProductosEstab($sSearch, $iDisplayStart, $iDisplayLength, $idEmisor,$idEstab);
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($entities);
        }
        $clienteArray = array();
        $i = 0;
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
            $precioconiva = $entity->getPreciounitario();
            if($precioconiva == null || $precioconiva == ''){
                $precioconiva = 0;
                //$precioconiva = $entity->getPrecioUnitario();

            }
            $clienteArray[$i] = [$entity->getId(), $entity->getCodigoPrincipal(), $entity->getCodigoAuxiliar(), $entity->getNombre(), $precioconiva, $stock, $iva, $ice, $IRBPNR, $tarifa, $entity->getTieneSubsidio(), $entity->getPrecioSinSubsidio(),$entity->getBien()];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $clienteArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }


    
        /**
     * Lists all Cliente entities.
     *
     * @Route("/productos_proforma", name="all_product_proforma")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function productos_proformaAction() {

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
        $user = $this->get("security.context")->getToken()->getUser();
        $idEmisor = $user->getEmisor()->getId();
        $count = $em->getRepository('FactelBundle:Producto')->cantidadProductos($idEmisor);
        $entities = $em->getRepository('FactelBundle:Producto')->findTodosProductos($sSearch, $iDisplayStart, $iDisplayLength, $idEmisor);
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($entities);
        }
        $clienteArray = array();
        $i = 0;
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
            $preciounitarioiva = $entity->getPreciounitario();
            
            $clienteArray[$i] = [$entity->getId(), $entity->getCodigoPrincipal(), $entity->getCodigoAuxiliar(), $entity->getNombre(), $preciounitarioiva, $stock, $iva, $ice, $IRBPNR, $tarifa, $entity->getTieneSubsidio(), $entity->getPrecioSinSubsidio()];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $clienteArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }




    /**
     * Finds and displays a Producto entity.
     *
     * @Route("/{id}", name="producto_show")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function showAction($id) {
        $em = $this->getDoctrine()->getManager();
        $entity = $em->getRepository('FactelBundle:Producto')->find($id);
        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Producto entity.');
        }

        $deleteForm = $this->createDeleteForm($id);

        return array(
            'entity' => $entity,
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
     * Displays a form to edit an existing Producto entity.
     *
     * @Route("/{id}/editar", name="producto_edit")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function editAction($id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Producto')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Producto entity.');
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
     * Creates a form to edit a Producto entity.
     *
     * @param Producto $entity The entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createEditForm(Producto $entity) {
        $form = $this->createForm(new ProductoType($this->get("security.context")), $entity, array(
            'action' => $this->generateUrl('producto_update', array('id' => $entity->getId())),
            'method' => 'PUT',
        ));

        return $form;
    }

    /**
     * Edits an existing Producto entity.
     *
     * @Route("/{id}", name="producto_update")
     * @Method("PUT")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template("FactelBundle:Producto:edit.html.twig")
     */
    public function updateAction(Request $request, $id) {
        $em = $this->getDoctrine()->getManager();

        $entity = $em->getRepository('FactelBundle:Producto')->find($id);

        if (!$entity) {
            throw $this->createNotFoundException('Unable to find Producto entity.');
        }

        $deleteForm = $this->createDeleteForm($id);
        $editForm = $this->createEditForm($entity);
        $editForm->handleRequest($request);

        if ($editForm->isValid()) {
            $tieneSubsidio = $request->request->get("tieneSubsidio");
            $precioSinSubsidio = $request->request->get("precioSinSubsidio");
            if ($tieneSubsidio && boolval($tieneSubsidio)) {
                $entity->setTieneSubsidio(true);
                $entity->setPrecioSinSubsidio($precioSinSubsidio);
            } else {
                $entity->setTieneSubsidio(false);
                $entity->setPrecioSinSubsidio(0);
            }

            $em->flush();

            return $this->redirect($this->generateUrl('producto_show', array('id' => $id)));
        }

        return array(
            'entity' => $entity,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        );
    }

    /**
     * Deletes a Producto entity.
     *
     * @Route("/{id}", name="producto_delete")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("DELETE")
     */
    public function deleteAction(Request $request, $id) {
        $form = $this->createDeleteForm($id);
        
        $form->handleRequest($request);
        
        if ($form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $entity = $em->getRepository('FactelBundle:Producto')->find($id);
            //dump($entity);die;
            if ($entity) {
                $em->remove($entity);
                $em->flush();
                
            }else{
                $this->get('session')->getFlashBag()->add('error', "Error al eliminar un Producto, se asocia con una Categoria y Subcategoria");
                return $this->redirect($this->generateUrl('producto'));
            }
            
        }

        return $this->redirect($this->generateUrl('producto'));
    }

    /**
     * Creates a form to delete a Producto entity by id.
     *
     * @param mixed $id The entity id
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm($id) {
        return $this->createFormBuilder(null, array('attr' => array('id' => 'delete')))
                        ->setAction($this->generateUrl('producto_delete', array('id' => $id)))
                        ->setMethod('DELETE')
                        ->getForm()
        ;
    }

    public function getUploadRootDir() {
        // the absolute directory path where uploaded
        // documents should be saved
        return __DIR__ . '/../../../web/upload';
    }

    public function createProductoForm() {

        $builder = $this->createFormBuilder();
        $builder->setAction($this->generateUrl('producto_create_masivo'));
        $builder->setMethod('POST');

        $builder->add('Productos', 'file');

        $builder->add('import', 'submit', array(
            'label' => 'Cargar',
            'attr' => array('class' => 'import'),
        ));
        return $builder->getForm();
    }

     /**
     * 
     * @Route("/producto_enviarcategoria", name="producto_enviarcategoria")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("POST")
     */

    public function producto_enviarcategoria() {
        $id =$_POST['id']; 
        
        $em = $this->getDoctrine()->getManager();
        $user = $this->get("security.context")->getToken()->getUser();
        
        $idEmisor = $user->getEmisor()->getId();
        //$emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        
        $entities = $em->getRepository('FactelBundle:Producto')->buscarsubcategoriaid($id,$idEmisor);
        
        $facturaArray = array();
        $i=0;

        foreach ($entities as $entity) {
            
            $facturaArray[$i] = [$entity[1],$entity[2]];   
                $i++;
        }
        
        
        
        $post_data = json_encode($facturaArray);
        
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));        
    }

    /**
     * 
     * @Route("/validar_bien_producto", name="validar_bien_producto")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Method("POST")
     */
    public function validar_bien_producto() {
        $id = $_POST['id']; 
        //$emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $em = $this->getDoctrine()->getManager();
        $entities = $em->getRepository('FactelBundle:Producto')->findOneBy(array('id' => $id));
        //dump($entities->getBien());die;
        $productoArray = array();
        $i=0;
        if($entities->getBien()){
            $productoArray[$i] = true;
            $post_data = json_encode($productoArray);
            return new Response($post_data, 200, array('Content-Type' => 'application/json'));
        }else{
            $productoArray[$i] = false;
            $post_data = json_encode($productoArray);
            return new Response($post_data, 200, array('Content-Type' => 'application/json'));
        }
    }

    /**
     * 
     * @Route("/obtener_productos_autocomplete", name="obtener_productos_autocomplete")
     * @Secure(roles="ROLE_EMISOR_ADMIN,ROLE_EMISOR")
     * @Method("POST")
     */
    public function obtener_productos_autocomplete() {
        $emisorId = $this->get("security.context")->gettoken()->getuser()->getEmisor()->getId();
        $userId = $this->get("security.context")->gettoken()->getuser()->getId();
        $em = $this->getDoctrine()->getManager();
        $entities = $em->getRepository('FactelBundle:Producto')->findProductosEmisorindex($emisorId);
        $productoArray = array();
        if($entities != null or $entities != ''){
            $i=0;
            foreach ($entities as $entity) {
                $productoArray[$i] = [$entity->getId(),$entity->getCodigoPrincipal(), $entity->getNombre()];   
                $i++;
            }
            
        }

        $post_data = json_encode($productoArray);
        
        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
        
    }
}
