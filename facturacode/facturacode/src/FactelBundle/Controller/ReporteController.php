<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use FactelBundle\Entity\Cliente;
use FactelBundle\Entity\PagosFactura;
use FactelBundle\Entity\PagosCompra;
use FactelBundle\Form\ClienteType;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpFoundation\JsonResponse;

require('fpdf.php');

/**
 * Cliente controller.
 *
 * @Route("/comprobantes/reporte")
 */
class ReporteController extends Controller {

    /**
     * Lists all Cliente entities.
     *
     * @Route("/", name="reporte")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function indexAction() {
        return array(
        );
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/reporte-ventas", name="reporte_ventas")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function reporteVentasAction() {
        return array(
        );
    }

    /**
     * Lists clientes por fecha.
     *
     * @Route("/reporte-ventascliente", name="reporte_ventascliente")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function reporteVentasclienteAction() {
        return array(
        );
    }

      
   /**
     * Muestra la vista del reporte
     * @Route("/reporte_cuadre_diario", name="reporte_cuadre_diario_view")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reporteCuadreDiarioViewAction() {
        return $this->render('FactelBundle:Reporte:cuadre_diario.html.twig');
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/reporte-clientes", name="reporte_clientes")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function reporteClientesAction() {
        return array(
        );
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/reporte-ventas-detallada", name="reporte_ventas_detallada")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function reporteVentasDetalladaAction() {
        return array(
        );
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/reporte_ventas_detalladaproducto", name="reporte_ventas_detalladaproducto")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function reporteVentasDetalladaproductoAction() {
        return array(
        );
    }
    /**
     * Lists all Cliente entities.
     *
     * @Route("/reporte-ventas-detalladafecha", name="reporte_ventas_detalladafecha")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function reporteVentasDetalladafechaAction() {
        return array(
        );
    }

    /**
     * @Route("/reporte-kardex", name="reporte_kardex")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     */
    public function reporteKardexAction(Request $request) {
        $em = $this->getDoctrine()->getManager();
        $userId = $this->get("security.context")->gettoken()->getuser()->getId();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($userId);
        $idEmisor = $this->get("security.context")->gettoken()->getuser()->getEmisor();
        $idEmisor = $idEmisor ? $idEmisor->getId() : null;

        $fechaInicial = $request->query->get('fechaInicial');
        $fechaFinal = $request->query->get('fechaFinal');
        $establecimientoId = $request->query->get('establecimiento');
        $search = $request->query->get('search');

        $movimientos = $this->obtenerMovimientosKardex($em, $idEmisor, $ptoEmision, $fechaInicial, $fechaFinal, $establecimientoId, $search);
        $rows = $this->normalizarKardex($movimientos);
        $establecimientos = $idEmisor ? $em->getRepository('FactelBundle:Establecimiento')->findBy(array('emisor' => $idEmisor)) : array();

        return $this->render('FactelBundle:Reporte:kardex.html.twig', array(
            'rows' => $rows,
            'establecimientos' => $establecimientos,
            'filtros' => array(
                'fechaInicial' => $fechaInicial,
                'fechaFinal' => $fechaFinal,
                'establecimiento' => $establecimientoId,
                'search' => $search
            )
        ));
    }

    /**
     * @Route("/reporte-kardex/excel", name="reporte_kardex_excel")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     */
    public function reporteKardexExcelAction(Request $request) {
        $em = $this->getDoctrine()->getManager();
        $userId = $this->get("security.context")->gettoken()->getuser()->getId();
        $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($userId);
        $idEmisor = $this->get("security.context")->gettoken()->getuser()->getEmisor();
        $idEmisor = $idEmisor ? $idEmisor->getId() : null;

        $movimientos = $this->obtenerMovimientosKardex(
            $em,
            $idEmisor,
            $ptoEmision,
            $request->query->get('fechaInicial'),
            $request->query->get('fechaFinal'),
            $request->query->get('establecimiento'),
            $request->query->get('search')
        );
        $rows = $this->normalizarKardex($movimientos);

        $content = "Fecha\tDocumento\tTipo\tEstablecimiento\tCodigo\tProducto\tIngreso\tEgreso\tSaldo\tCosto Unitario\tCosto Promedio\tStock Actual\tObservacion\n";
        foreach ($rows as $row) {
            $content .= implode("\t", array(
                $row['fecha'],
                $row['documento'],
                $row['tipo'],
                $row['establecimiento'],
                $row['codigo'],
                $row['producto'],
                number_format($row['ingreso'], 2, '.', ''),
                number_format($row['egreso'], 2, '.', ''),
                number_format($row['saldo'], 2, '.', ''),
                number_format($row['costo'], 4, '.', ''),
                number_format($row['costop'], 4, '.', ''),
                number_format((int) $row['stockActual'], 0, '', ''),
                $row['observacion']
            )) . "\n";
        }

        $response = new Response($content);
        $response->headers->set('Content-Type', 'application/vnd.ms-excel; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="reporte_kardex.xls"');
        return $response;
    }

    private function obtenerMovimientosKardex($em, $idEmisor, $ptoEmision, $fechaInicial, $fechaFinal, $establecimientoId, $search) {
        $qb = $em->createQueryBuilder();
        $qb->select("k.id AS id, k.num AS num, k.observacion AS observacion, k.cantidad AS cantidad, k.costo AS costo, k.costop AS costop, k.stockActual AS stockActual, k.fechaEmision AS fechaEmision, t.tipo AS tipo, p.codigoPrincipal AS codigoPrincipal, p.nombre AS productoNombre, e.codigo AS estabCodigo, e.nombre AS estabNombre")
            ->from("FactelBundle:Kardex", "k")
            ->leftJoin("k.tipo", "t")
            ->leftJoin("k.codigoproducto", "p")
            ->leftJoin("k.establecimiento", "e");

        if ($idEmisor) {
            $qb->join("p.emisor", "emisor")
                ->andWhere("emisor.id = :idEmisor")
                ->setParameter("idEmisor", $idEmisor);
        } elseif (!empty($ptoEmision)) {
            $qb->join("p.ptoEmision", "ptoEmision")
                ->andWhere("ptoEmision.id = :idPtoEmision")
                ->setParameter("idPtoEmision", $ptoEmision[0]->getId());
        }

        if (!empty($fechaInicial) && !empty($fechaFinal)) {
            $qb->andWhere("k.fechaEmision BETWEEN :fechaInicial AND :fechaFinal")
                ->setParameter("fechaInicial", new \DateTime($fechaInicial))
                ->setParameter("fechaFinal", new \DateTime($fechaFinal));
        }

        if (!empty($establecimientoId)) {
            $qb->andWhere("e.id = :establecimientoId")
                ->setParameter("establecimientoId", $establecimientoId);
        }

        if (!empty($search)) {
            $qb->andWhere("p.nombre LIKE :search OR p.codigoPrincipal LIKE :search OR k.observacion LIKE :search")
                ->setParameter("search", "%" . $search . "%");
        }

        $qb->orderBy("k.fechaEmision", "ASC")->addOrderBy("k.id", "ASC");
        return $qb->getQuery()->getArrayResult();
    }

    private function normalizarKardex($movimientos) {
        $rows = array();
        $saldos = array();

        foreach ($movimientos as $movimiento) {
            $claveSaldo = $movimiento['codigoPrincipal'] . '|' . $movimiento['estabCodigo'];
            if (!isset($saldos[$claveSaldo])) {
                $saldos[$claveSaldo] = 0;
            }

            $cantidad = floatval($movimiento['cantidad']);
            $tipo = strtoupper(trim($movimiento['tipo']));
            $esIngreso = (strpos($tipo, 'ENTRADA') !== false || strpos($tipo, 'COMPRA') !== false || strpos($tipo, 'INGRESO') !== false);
            $esEgreso = (strpos($tipo, 'SALIDA') !== false || strpos($tipo, 'VENTA') !== false || strpos($tipo, 'EGRESO') !== false);

            $ingreso = $esIngreso ? $cantidad : 0;
            $egreso = $esEgreso ? $cantidad : 0;
            $saldos[$claveSaldo] += ($ingreso - $egreso);

            $rows[] = array(
                'fecha' => $movimiento['fechaEmision'] instanceof \DateTime ? $movimiento['fechaEmision']->format('Y-m-d') : '',
                'documento' => $movimiento['num'],
                'tipo' => $movimiento['tipo'],
                'establecimiento' => trim($movimiento['estabCodigo'] . ' ' . $movimiento['estabNombre']),
                'codigo' => $movimiento['codigoPrincipal'],
                'producto' => $movimiento['productoNombre'],
                'ingreso' => $ingreso,
                'egreso' => $egreso,
                'saldo' => $saldos[$claveSaldo],
                'costo' => floatval($movimiento['costo']),
                'costop' => floatval($movimiento['costop']),
                'stockActual' => (int) $movimiento['stockActual'],
                'observacion' => $movimiento['observacion']
            );
        }

        return $rows;
    }

    

    

    /**
     * Lists all Cliente entities.
     *
     * @Route("/reporte-ventas-detallada-anual", name="reporte_ventas_detallada-anual")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function reporteVentasDetalladaanualAction() {
        return array(
        );
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/nc", name="all_nc")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function notaCreditoAction() {
        return $this->facturasAction("NC");
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/lq", name="all_lq")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function liquidacionCompraAction() {
        return $this->facturasAction("LQ");
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/nd", name="all_nd")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function notaDebitoAction() {
        return $this->facturasAction("ND");
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/cr", name="all_cr")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function retencionAction() {
        return $this->facturasAction("CR");
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/gr", name="all_gr")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function guiaAction() {
        return $this->facturasAction("GR");
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/reporte_empresas", name="reporte_empresas")
     * @Secure(roles="ROLE_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function reporte_empresasAction() {
        return array(
        );
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/facturasxcobrar", name="facturasxcobrar")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function facturasxcobrarAction() {
        return array(
        );
    }

    /**
     * Lists all reporte entities.
     *
     * @Route("/comprasxpagar", name="comprasxpagar")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function comprasxpagarAction() {
        return array(
        );
    }

    /**
     * Lists all reporte entities.
     *
     * @Route("/reportearqueocajas", name="reportearqueocajas")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function reportearqueocajasAction() {
        return array(
        );
    }

    /**
     * Lists all reporte entities.
     *
     * @Route("/reportemovimientocajas", name="reportemovimientocajas")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function reportemovimientocajasAction() {
        return array(
        );
    }

    /**
     * Lists all reporte entities.
     *
     * @Route("/reporteventasporcajas", name="reporteventasporcajas")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function reporteventasporcajasAction() {
        return array(
        );
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/entrada_inventario", name="entrada_inventario")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function entrada_inventarioAction() {
        return array(
        );
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/salida_inventario", name="salida_inventario")
     * @Secure(roles="ROLE_EMISOR,ROLE_EMISOR_ADMIN")
     * @Method("GET")
     * @Template()
     */
    public function salida_inventarioAction() {
        return array(
        );
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/reporte_almacen_consolidado", name="reporte_almacen_consolidado")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function reportealmacenconsolidadoAction() {
        return array(
        );
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/todo", name="all_reporte")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function facturasAction($comprobante = null, $sSearch = "", $excel = false) {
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

        if (!$excel && isset($_GET['sSearch'])) {
            $sSearch = $_GET['sSearch'];
        }

        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        }
        $ruta = "";
        if ($comprobante == "NC") {
            $ruta = "notacredito_show";
            $count = $em->getRepository('FactelBundle:NotaCredito')->cantidadNotasCredito($idPtoEmision, $emisorId);
            $entities = $em->getRepository('FactelBundle:NotaCredito')->findNotasCredito($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
            $totalDisplayRecords = $count;

            if ($sSearch != "") {
                $totalDisplayRecords = count($em->getRepository('FactelBundle:NotaCredito')->findNotasCredito($sSearch, $iDisplayStart, 1000000, $idPtoEmision, $emisorId));
            }
        } else if ($comprobante == "LQ") {
            $ruta = "liquidacion_show";
            $count = $em->getRepository('FactelBundle:LiquidacionCompra')->cantidadLiquidaciones($idPtoEmision, $emisorId);
            $entities = $em->getRepository('FactelBundle:LiquidacionCompra')->findLiquidaciones($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
            $totalDisplayRecords = $count;

            if ($sSearch != "") {
                $totalDisplayRecords = count($em->getRepository('FactelBundle:LiquidacionCompra')->findLiquidaciones($sSearch, $iDisplayStart, 1000000, $idPtoEmision, $emisorId));
            }
        } else if ($comprobante == "ND") {
            $count = $em->getRepository('FactelBundle:NotaDebito')->cantidadNotasDebito($idPtoEmision, $emisorId);
            $entities = $em->getRepository('FactelBundle:NotaDebito')->findNotasDebito($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
            $totalDisplayRecords = $count;
            $ruta = "notadebito_show";
            if ($sSearch != "") {
                $totalDisplayRecords = count($em->getRepository('FactelBundle:NotaDebito')->findNotasDebito($sSearch, $iDisplayStart, 1000000, $idPtoEmision, $emisorId));
            }
        } else if ($comprobante == "CR") {
            $ruta = "retencion_show";
            $count = $em->getRepository('FactelBundle:Retencion')->cantidadRetenciones($idPtoEmision, $emisorId);
            $entities = $em->getRepository('FactelBundle:Retencion')->findRetenciones($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
            $totalDisplayRecords = $count;

            if ($sSearch != "") {
                $totalDisplayRecords = count($em->getRepository('FactelBundle:Retencion')->findRetenciones($sSearch, $iDisplayStart, 1000000, $idPtoEmision, $emisorId));
            }
        } else if ($comprobante == "GR") {
            $ruta = "guia_show";
            $count = $em->getRepository('FactelBundle:Guia')->cantidadGuias($idPtoEmision, $emisorId);
            $entities = $em->getRepository('FactelBundle:Guia')->findGuias($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
            $totalDisplayRecords = $count;

            if ($sSearch != "") {
                $totalDisplayRecords = count($em->getRepository('FactelBundle:Guia')->findGuias($sSearch, $iDisplayStart, 1000000, $idPtoEmision, $emisorId));
            }
        } else {
            $ruta = "factura_show";
            $count = $em->getRepository('FactelBundle:Factura')->cantidadFacturas($idPtoEmision, $emisorId);
            $entities = $em->getRepository('FactelBundle:Factura')->findFacturas($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
            $totalDisplayRecords = $count;

            if ($sSearch != "") {
                $totalDisplayRecords = count($em->getRepository('FactelBundle:Factura')->findFacturas($sSearch, $iDisplayStart, 1000000, $idPtoEmision, $emisorId));
            }
        }
        if ($excel) {
            return $entities;
        }
        $facturaArray = array();
        $i = 0;
        $router = $this->get("router");
        foreach ($entities as $entity) {
            $fechaAutorizacion = "";
            $fechaAutorizacion = $entity->getFechaAutorizacion() != null ? $entity->getFechaAutorizacion()->format("d/m/Y H:i:s") : "";
            $facturaArray[$i] = [$router->generate($ruta, array('id' => $entity->getId())), $entity->getEstablecimiento()->getCodigo() . "-" . $entity->getPtoEmision()->getCodigo() . "-" . $entity->getSecuencial(), $entity->getCliente()->getNombre(), $entity->getCliente()->getIdentificacion(), $comprobante == "GR" ? $entity->getFechaIniTransporte()->format("d/m/Y") : $entity->getFechaEmision()->format("d/m/Y"), $fechaAutorizacion, $comprobante == "GR" ? 0.00 : $entity->getValorTotal(), $entity->getEstado()];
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
     * Lists all Cliente entities.
     *
     * @Route("/total-retenciones", name="total-retenciones")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function reporteRetencionesTotalizadoAction() {
        return array(
        );
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/reporte-retencion-totalizada", name="reporte_retencion_totalizada")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function retencionTotalizadaAction($sSearch = "", $excel = false) {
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

        $em = $this->getDoctrine()->getManager();
        $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());

        $entities = $em->getRepository('FactelBundle:Retencion')->totalRetencionesPorCodigo($sSearch, $iDisplayStart, $iDisplayLength, $emisorId);

        $count = count($em->getRepository('FactelBundle:Retencion')->totalRetencionesPorCodigo("", 0, 100000, $emisorId));
        $totalDisplayRecords = $count;
        if ($sSearch != "") {
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Retencion')->totalRetencionesPorCodigo($sSearch, $iDisplayStart, 1000000, $emisorId));
        }
        if ($excel) {
            return $entities;
        }
        $retencionArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $tipoRetencion = $entity['tipoRetencion'] == "1" ? "RENTA" : ($entity['tipoRetencion'] == "2" ? "IVA" : "ISD");
            $retencionArray[$i] = [$tipoRetencion, $entity['codigo'], $this->nombreImpuestoRetencion($entity['codigo']), $entity['totalBaseImponible'], $entity['totalRetenido']];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $retencionArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * @Secure(roles="ROLE_EMISOR")
     * @Route("/excel", name="comprobante_excel")
     * @Method("GET")
     */
    public function descargarExcel() {
        $sSearch = isset($_GET['filtro']) ? (string) $_GET['filtro'] : '';
        $comprobante = isset($_GET['tipoComprobante']) ? (string) $_GET['tipoComprobante'] : 'F';

        $result = $this->facturasAction($comprobante, $sSearch, true);
        $phpExcelObject = $this->get('phpexcel')->createPHPExcelObject();

        $phpExcelObject->getProperties()
                ->setCreator("FacilFact")
                ->setLastModifiedBy("FacilFact")
                ->setTitle("Reporte Comprobante")
                ->setSubject("Reporte Comprobante")
                ->setDescription("Reporte Comprobante")
                ->setKeywords("reporte comprobante");

        $phpExcelObject->setActiveSheetIndex(0);
        $phpExcelObject->getActiveSheet()->setTitle($comprobante);

        $phpExcelObject->setActiveSheetIndex(0)
                ->setCellValue('B2', 'No Doc')
                ->setCellValue('C2', 'Cliente')
                ->setCellValue('D2', 'Indentificacion')
                ->setCellValue('E2', 'F. Emision')
                ->setCellValue('F2', 'F. Autorizacion');
        if ($comprobante == "F") {
            $phpExcelObject->setActiveSheetIndex(0)
                    ->setCellValue('G2', 'SubTotal 12%')
                    ->setCellValue('H2', 'SubTotal 0%')
                    ->setCellValue('I2', 'IVA')
                    ->setCellValue('J2', 'Valor Total')
                    ->setCellValue('K2', 'Estado')
                    ->setCellValue('L2', 'Num Autorizacion');
        } else {
            $phpExcelObject->setActiveSheetIndex(0)
                    ->setCellValue('G2', 'Valor')
                    ->setCellValue('H2', 'Estado')
                    ->setCellValue('I2', 'Num Autorizacion');
        }

        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('B')
                ->setWidth(30);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('C')
                ->setWidth(28);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('D')
                ->setWidth(15);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('E')
                ->setWidth(20);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('F')
                ->setWidth(20);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('G')
                ->setWidth(20);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('H')
                ->setWidth(20);
        if ($comprobante == "F") {
            $phpExcelObject->setActiveSheetIndex(0)
                    ->getColumnDimension('I')
                    ->setWidth(20);
            $phpExcelObject->setActiveSheetIndex(0)
                    ->getColumnDimension('J')
                    ->setWidth(20);
            $phpExcelObject->setActiveSheetIndex(0)
                    ->getColumnDimension('K')
                    ->setWidth(20);
            $phpExcelObject->setActiveSheetIndex(0)
                    ->getColumnDimension('L')
                    ->setWidth(30);
        } else {
            $phpExcelObject->setActiveSheetIndex(0)
                    ->getColumnDimension('I')
                    ->setWidth(30);
        }
        $row = 3;
        foreach ($result as $item) {
            $fechaEmision = null;
            if ($comprobante == "GR") {
                $fechaEmision = $item->getFechaIniTransporte() != null && $item->getFechaIniTransporte()->format("Y") != "-0001" ? $item->getFechaIniTransporte()->format("d/m/Y") : "";
            } else {
                $fechaEmision = $item->getFechaEmision() != null && $item->getFechaEmision()->format("Y") != "-0001" ? $item->getFechaEmision()->format("d/m/Y") : "";
            }
            $fechaAutorizacion = $item->getFechaAutorizacion() != null && $item->getFechaAutorizacion()->format("Y") != "-0001" ? $item->getFechaAutorizacion()->format("d/m/Y H:i:s") : "";
            $numeroDoc = $item->getEstablecimiento()->getCodigo() . "-" . $item->getPtoEmision()->getCodigo() . "-" . $item->getSecuencial();
            $numAutorizacion = $item->getNumeroAutorizacion() != null ? $item->getNumeroAutorizacion() : "";

            $phpExcelObject->setActiveSheetIndex(0)
                    ->setCellValue('B' . $row, $numeroDoc)
                    ->setCellValue('C' . $row, $item->getCliente()->getNombre())
                    ->setCellValue('D' . $row, $item->getCliente()->getIdentificacion())
                    ->setCellValue('E' . $row, $fechaEmision)
                    ->setCellValue('F' . $row, $fechaAutorizacion);
            if ($comprobante == "F") {
                $subTotal = 0.00;
                $phpExcelObject->setActiveSheetIndex(0)
                        ->setCellValue('G' . $row, $item->getSubtotal12())
                        ->setCellValue('H' . $row, $item->getSubtotal0())
                        ->setCellValue('I' . $row, $item->getIva12())
                        ->setCellValue('J' . $row, $item->getValorTotal())
                        ->setCellValue('K' . $row, $item->getEstado())
                        ->setCellValue('L' . $row, $numAutorizacion);
            } else {
                $phpExcelObject->setActiveSheetIndex(0)
                        ->setCellValue('G' . $row, $comprobante == "GR" ? 0.00 : $item->getValorTotal())
                        ->setCellValue('H' . $row, $item->getEstado())
                        ->setCellValue('I' . $row, $numAutorizacion);
            }


            $row++;
        }

        $writer = $this->get('phpexcel')->createWriter($phpExcelObject, 'Excel5');
        $response = $this->get('phpexcel')->createStreamedResponse($writer);

        $dispositionHeader = $response->headers->makeDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT, 'comprobantes.xls'
        );
        $response->headers->set('Content-Type', 'text/vnd.ms-excel; charset=utf-8');
        $response->headers->set('Pragma', 'public');
        $response->headers->set('Cache-Control', 'maxage=1');
        $response->headers->set('Content-Disposition', $dispositionHeader);

        return $response;
    }

    /**
     * @Secure(roles="ROLE_EMISOR")
     * @Route("/retencion-totalizada-excel", name="retencion_totalizada_excel")
     * @Method("GET")
     */
    public function retencionTotalizadaExcel() {
        $sSearch = $_GET['filtro'];

        $result = $this->retencionTotalizadaAction($sSearch, true);
        $phpExcelObject = $this->get('phpexcel')->createPHPExcelObject();

        $phpExcelObject->getProperties()
                ->setCreator("FacilFact")
                ->setLastModifiedBy("FacilFact")
                ->setTitle("Reporte Retencion Totalizada")
                ->setSubject("Reporte Retencion Totalizada")
                ->setDescription("Reporte Retencion Totalizada")
                ->setKeywords("Reporte Retencion Totalizada");

        $phpExcelObject->setActiveSheetIndex(0);
        $phpExcelObject->getActiveSheet()->setTitle("Retencion Totalizada");

        $phpExcelObject->setActiveSheetIndex(0)
                ->setCellValue('B2', 'Tipo Retencion')
                ->setCellValue('C2', 'Codigo')
                ->setCellValue('D2', 'Concepto')
                ->setCellValue('E2', 'Base Imponible')
                ->setCellValue('F2', 'Valor Retenido')
        ;

        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('B')
                ->setWidth(15);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('C')
                ->setWidth(8);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('D')
                ->setWidth(150);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('E')
                ->setWidth(15);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('F')
                ->setWidth(15);
        $row = 3;
        foreach ($result as $entity) {
            $tipoRetencion = $entity['tipoRetencion'] == "1" ? "RENTA" : ($entity['tipoRetencion'] == "2" ? "IVA" : "ISD");
            $phpExcelObject->setActiveSheetIndex(0)
                    ->setCellValue('B' . $row, $tipoRetencion)
                    ->setCellValue('C' . $row, $entity['codigo'])
                    ->setCellValue('D' . $row, $this->nombreImpuestoRetencion($entity['codigo']))
                    ->setCellValue('E' . $row, $entity['totalBaseImponible'])
                    ->setCellValue('F' . $row, $entity['totalRetenido']);
            $row++;
        }

        $writer = $this->get('phpexcel')->createWriter($phpExcelObject, 'Excel5');
        $response = $this->get('phpexcel')->createStreamedResponse($writer);

        $dispositionHeader = $response->headers->makeDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT, 'RetencionTotalizada.xls'
        );
        $response->headers->set('Content-Type', 'text/vnd.ms-excel; charset=utf-8');
        $response->headers->set('Pragma', 'public');
        $response->headers->set('Cache-Control', 'maxage=1');
        $response->headers->set('Content-Disposition', $dispositionHeader);

        return $response;
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/retenciones-factura", name="retenciones_factura")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */
    public function reporteRetencionesFacturaAction() {
        return array(
        );
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/reporte-retencion-factura", name="reporte_retencion_factura")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function retencionFacturaAction($sSearch = "", $excel = false) {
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

        $em = $this->getDoctrine()->getManager();
        $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());

        $entities = $em->getRepository('FactelBundle:Retencion')->totalRetencionesPorFactura($sSearch, $iDisplayStart, $iDisplayLength, $emisorId);

        $count = count($em->getRepository('FactelBundle:Retencion')->totalRetencionesPorFactura("", 0, 100000, $emisorId));
        $totalDisplayRecords = $count;
        if ($sSearch != "") {
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Retencion')->totalRetencionesPorFactura($sSearch, $iDisplayStart, 1000000, $emisorId));
        }
        if ($excel) {
            return $entities;
        }
        $retencionArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $tipoRetencion = $entity['tipoRetencion'] == "1" ? "RENTA" : ($entity['tipoRetencion'] == "2" ? "IVA" : "ISD");
            $retencionArray[$i] = [$tipoRetencion, $entity['factura'], $entity['codigo'], $this->nombreImpuestoRetencion($entity['codigo']), $entity['totalBaseImponible'], $entity['totalRetenido']];
            $i++;
        }

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $retencionArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * @Secure(roles="ROLE_EMISOR")
     * @Route("/retencion-factura-excel", name="retencion_factura_excel")
     * @Method("GET")
     */
    public function retencionFacturaExcel() {
        $sSearch = $_GET['filtro'];

        $result = $this->retencionFacturaAction($sSearch, true);
        $phpExcelObject = $this->get('phpexcel')->createPHPExcelObject();

        $phpExcelObject->getProperties()
                ->setCreator("FacilFact")
                ->setLastModifiedBy("FacilFact")
                ->setTitle("Retencion Por Factura")
                ->setSubject("Retencion Por Factura")
                ->setDescription("Retencion Por Factura")
                ->setKeywords("Retencion Por Factura");

        $phpExcelObject->setActiveSheetIndex(0);
        $phpExcelObject->getActiveSheet()->setTitle("Retencion Por Factura");

        $phpExcelObject->setActiveSheetIndex(0)
                ->setCellValue('B2', 'Tipo Retencion')
                ->setCellValue('C2', 'Factura')
                ->setCellValue('D2', 'Codigo')
                ->setCellValue('E2', 'Concepto')
                ->setCellValue('F2', 'Base Imponible')
                ->setCellValue('G2', 'Valor Retenido')
        ;

        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('B')
                ->setWidth(15);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('C')
                ->setWidth(15);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('D')
                ->setWidth(8);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('E')
                ->setWidth(150);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('F')
                ->setWidth(15);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('G')
                ->setWidth(15);
        $row = 3;
        foreach ($result as $entity) {
            $tipoRetencion = $entity['tipoRetencion'] == "1" ? "RENTA" : ($entity['tipoRetencion'] == "2" ? "IVA" : "ISD");
            $phpExcelObject->setActiveSheetIndex(0)
                    ->setCellValue('B' . $row, $tipoRetencion)
                    ->setCellValue('C' . $row, $entity['factura'])
                    ->setCellValue('D' . $row, $entity['codigo'])
                    ->setCellValue('E' . $row, $this->nombreImpuestoRetencion($entity['codigo']))
                    ->setCellValue('F' . $row, $entity['totalBaseImponible'])
                    ->setCellValue('G' . $row, $entity['totalRetenido']);
            $row++;
        }

        $writer = $this->get('phpexcel')->createWriter($phpExcelObject, 'Excel5');
        $response = $this->get('phpexcel')->createStreamedResponse($writer);

        $dispositionHeader = $response->headers->makeDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT, 'RetencionPorFactura.xls'
        );
        $response->headers->set('Content-Type', 'text/vnd.ms-excel; charset=utf-8');
        $response->headers->set('Pragma', 'public');
        $response->headers->set('Cache-Control', 'maxage=1');
        $response->headers->set('Content-Disposition', $dispositionHeader);

        return $response;
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/ventas-fechas", name="reporte_ventas_fechas")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reporteVentasFechasAction($comprobante = null, $sSearch = "", $pdf = false) {
        
        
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

        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        }
        $ruta = "";
        
        $ruta = "factura_show";
        $count = $em->getRepository('FactelBundle:Factura')->cantidadFacturas($idPtoEmision, $emisorId, true);
        $entities = $em->getRepository('FactelBundle:Factura')->resumenventascliente($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId, true);
        
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Factura')->resumenventascliente($sSearch, $iDisplayStart, 1000000, $idPtoEmision, $emisorId, true));
        }

        //dump($entities);die;
        $facturaArray = array();
        $i = 0;
        foreach ($entities as $entity) {
                $facturaArray[$i] = [$entity[1],$entity[2],$entity[3],$entity[4],
                $entity[5]];
                $i++;
        }
        if($pdf){
            return $facturaArray;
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
     * @Secure(roles="ROLE_EMISOR")
     * @Route("/pdf", name="comprobante_pdf")
     * @Method("GET")
     */
    public function descargarPdf() {
        $sSearch = $_GET['filtro'];
        $comprobante = $_GET['tipoComprobante'];
        $em = $this->getDoctrine()->getManager();
        $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        $emisor = $em->getRepository('FactelBundle:Emisor')->findById($emisorId);
        $result = $this->reporteVentasFechasAction($comprobante, $sSearch, true);
        $pdf = new \FPDF();
        $header = array('No. Doc', 'Cliente', 'Forma Pago', 'F. Emision', 'Valor Total');
        $data = $result;
        $pdf->SetFont('Arial', '', 8);
        $pdf->AddPage();
        /*if (count($data) > 0) {
            $emisor = $data[0][5];
        }*/
        setlocale(LC_ALL, 'es_AR');
        $now = date("d/m/Y H:i:s");
        $pdf->Cell(130, 10, "Emisor: " . $emisor[0]->getNombreComercial());
        $pdf->Cell(40, 10, $now, 0, 1, 'C');
        //Anchuras de las columnas
        $w = array(30, 70, 45, 25, 20);
        //Cabeceras
        for ($i = 0; $i < count($header); $i++)
            $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C');
        $pdf->Ln();
        //Datos
        $total = 0;
        foreach ($data as $row) {
            $pdf->Cell($w[0], 6, $row[0], 'LR');
            $pdf->Cell($w[1], 6, $row[1], 'LR');
            $pdf->Cell($w[2], 6, $row[2], 'LR', 0, 'C');
            $pdf->Cell($w[3], 6, $row[3], 'LR', 0, 'C');
            $pdf->Cell($w[4], 6, $row[4], 'LR');
            $pdf->Ln();
            $total += floatval($row[4]);
        }
        $pdf->Cell(array_sum($w), 0, '', 'T');
        $pdf->Ln();
        $pdf->Cell($w[0], 6, '', 'LR');
        $pdf->Cell($w[1], 6, '', 'LR');
        $pdf->Cell($w[2], 6, '', 'LR', 0, 'C');
        $pdf->Cell($w[3], 6, 'Total', 'LR', 0, 'C');
        $pdf->Cell($w[4], 6, $total, 'LR');
        $pdf->Ln();
        //Línea de cierre
        $pdf->Cell(array_sum($w), 0, '', 'T');


        $response = new Response();
        //then send the headers to foce download the zip file
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'attachment; filename="Reporte Ventas PDF.pdf"');
        $response->headers->set('Pragma', "no-cache");
        $response->headers->set('Expires', "0");
        $response->headers->set('Content-Transfer-Encoding', "binary");
        $response->sendHeaders();
        $response->setContent($pdf->Output("Reporte PDF.pdf", "S"));
        return $response;
    }
/**
     * Lists all Factura entities.
     *
     * @Route("/ventas-detalladas-fechas", name="reporte_ventas_detallada_fechas")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reporteVentasDetalladaFechasAction($sSearch = "", $pdf = false) {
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

        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        }
        $ruta = "";

        $ruta = "factura_show";
        $count = $em->getRepository('FactelBundle:Factura')->cantidadFacturas($idPtoEmision, $emisorId, false);
        $entities = $em->getRepository('FactelBundle:Factura')->findFacturas($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId, false);
        
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = $em->getRepository('FactelBundle:Factura')->cantidadFacturasReporte($sSearch, $idPtoEmision, $emisorId, false);
        }
        
        
        $facturaArray = array();
        $i = 0;
        $entity = new \FactelBundle\Entity\Factura();
        foreach ($entities as $entity) {
            
                
                    $numerofac = $entity->getEstablecimiento()->getCodigo() . "-" . $entity->getPtoEmision()->getCodigo();
                
                // Mostrando impuestos Reporte Ventas Detallada

                $subtotalmostrar = json_decode($entity->getSubtotaljson(), true);
                $ivamostrar = json_decode($entity->getIvajson(), true);
                
                $subtotal15 = 0;
                $subtotal5 = 0;
                $subtotal0 = 0;
                $iva15 = 0;
                $iva5 = 0;
                
                if (is_array($subtotalmostrar) && !empty($subtotalmostrar)) {
                        foreach ($subtotalmostrar as $key => $value) {
                            if($value  > 0){
                                $impuiva = $em->getRepository('FactelBundle:ImpuestoIVA')->findOneBy(array('tarifa' => $key));
                                if($impuiva->getTarifa() == '15.00'){
                                    $subtotal15 = number_format($value,2);
                                }
                                if($impuiva->getTarifa() == '5.00'){
                                    $subtotal5 = number_format($value,2);
                                }
            
                                if($impuiva->getTarifa() == 0){
                                    $subtotal0 = number_format($value,2);
                                }
                                
                            }
                            
                        }
                    }else{

                        $impuiva = $em->getRepository('FactelBundle:ImpuestoIVA')->findOneBy(array('tarifa' => $key));
                        if($impuiva->getTarifa() == '15.00'){
                            $subtotal15 = number_format($entity->getSubtotal12(),2);
                        }
                        if($impuiva->getTarifa() == '5.00'){
                            $subtotal5 = number_format($entity->getSubtotal12(),2);
                        }
    
                        if($impuiva->getTarifa() == 0){
                            $subtotal = number_format($entity->getSubtotal0(),2);
                        }
                        
                    }
                
                if (is_array($subtotalmostrar) && !empty($subtotalmostrar)) {
                    foreach ($ivamostrar as $key => $value) {
                        if($value  > 0){
                            $impuiva = $em->getRepository('FactelBundle:ImpuestoIVA')->findOneBy(array('tarifa' => $key));
                            if($impuiva->getTarifa() == '15.00'){
                                $iva15 = number_format($value,2);
                            }
                            if($impuiva->getTarifa() == '5.00'){
                                $iva5 = number_format($value,2);
                            }
        
                            
                            
                        }
                        
                    }
                }else{

                    $impuiva = $em->getRepository('FactelBundle:ImpuestoIVA')->findOneBy(array('tarifa' => $key));
                    if($impuiva->getTarifa() == '15.00'){
                        $iva15 = number_format($entity->getIva12(),2);
                    }
                    if($impuiva->getTarifa() == '5.00'){
                        $iva5 = number_format($entity->getIva12(),2);
                    }

                }
            



                
                $facturaArray[$i] = [$entity->getFechaEmision()->format("d/m/Y"), $numerofac,
                    $entity->getSecuencial(), $entity->getCliente()->getIdentificacion(), $entity->getNumeroAutorizacion(), $entity->getCliente()->getNombre(),
                    $subtotal0 ,$subtotal5 ,$subtotal15, $iva5, $iva15, $entity->getValorTotal(), $entity->getEstado()];
                $i++;
            
        }

        

        if ($pdf) {
            return $facturaArray;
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
     * Lists all Factura entities.
     *
     * @Route("/ventas-detalladas-fechasfecha", name="reporte_ventas_detallada_fechasfecha")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reporteVentasDetalladaFechasfechaAction($sSearch = "", $pdf = false) {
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

        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        }
        $ruta = "";
        
        $ruta = "factura_show";
        $count = $em->getRepository('FactelBundle:Factura')->totalFacturas($idPtoEmision, $emisorId, true);
        $entities = $em->getRepository('FactelBundle:Factura')->mostrarFacturas($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
        //dump("hola",$entities);die;
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Factura')->mostrarFacturas($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId));
        }


        $facturaArray = array();
        $i = 0;
        //$entity = new \FactelBundle\Entity\Factura();
        //dump($entities);die;
  /*      foreach ($entities as $entity) {
        
            $facturaArray[$i] = [$entity->getCliente()->getIdentificacion(), $entity->getNumeroAutorizacion(), $entity->getCliente()->getNombre(),
            $entity->getSubtotal0(), $entity->getSubtotal12(), $entity->getIva12(), $entity->getValorTotal()];
            $i++;
            
        }
*/          
        foreach ($entities as $entity) {
            $facturaArray[$i] = [$entity[1], $entity[2],
                    $entity[3], $entity[4], $entity[5], $entity[6]];
            $i++;        
        }     
        

        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $facturaArray
        );
        //dump($arr);die;
        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }


    /**
     * Lists all Factura entities.
     *
     * @Route("/reporte_compras_detallada", name="reporte_compras_detallada")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reporteVentasDetalladaFechasanualAction($sSearch = "", $pdf = false) {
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
        
        $em = $this->getDoctrine()->getManager();
        $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        $ruta = "";

        $ruta = "factura_show";
        $count = $em->getRepository('FactelBundle:Compra')->cantidadComprasanual($emisorId, "");
        $entities = $em->getRepository('FactelBundle:Compra')->findComprasanual($sSearch, $iDisplayStart, $iDisplayLength, $emisorId);
        
        $totalDisplayRecords = $sSearch != ""
            ? count($em->getRepository('FactelBundle:Compra')->findComprasanual($sSearch, 0, 1000000, $emisorId))
            : $count;
        $i = 0;

        
        
        
        $facturaArray = array();
    
        
        if ($pdf) {
            return $facturaArray;
        }

        
        foreach ($entities as $entity) {
                
                    $facturaArray[$i] = [$entity[1], $entity[2],
                    $entity[3], $entity[4], $entity[5], $entity[6],
                    $entity[7], $entity[1], $entity[1], $entity[1]];
                    $i++;
        }
        
        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $facturaArray
        );
        

        $post_data = json_encode($arr);
        return new Response($post_data, 200,array('Content-Type' => 'application/json'));
    }

    /**
     * @Secure(roles="ROLE_EMISOR")
     * @Route("/pdf-ventas-detallada", name="comprobante_pdf_venta_detallada")
     * @Method("GET")
     */
    public function descargarPdfVentasdetallada() {
        
        $sSearch = $_GET['filtro'];

        $result = $this->reporteVentasDetalladaFechasAction($sSearch, true);
        $pdf = new \FPDF();
        $header = array('No', 'FECHA', 'SERIE', 'FACT', 'RUC', 'AUT SRI', 'CLIENTE', 'SIN IVA', 'CON IVA', 'IVA', 'TOTAL');
        $data = $result;
        $pdf->SetFont('Arial', '', 7);
        $pdf->AddPage('L');
        $emisor = "";
        if (count($data) > 0) {
            $emisor = $data[0][5];
        }
        setlocale(LC_ALL, 'es_AR');
        $now = date("d/m/Y H:i:s");
        $pdf->Cell(220, 10, "Emisor: " . $emisor);
        $pdf->Cell(40, 10, "Fecha Reporte: " . $now, 0, 1, 'C');
        //Anchuras de las columnas
        $w = array(6, 15, 15, 15, 25, 75, 55, 15, 15, 15, 15);
        //Cabeceras
        for ($i = 0; $i < count($header); $i++)
            $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C');
        $pdf->Ln();
        //Datos
        $totalSinIVA = 0;
        $totalConIVA = 0;
        $totalIVA = 0;
        $total = 0;
        $no = 1;
        foreach ($data as $row) {
            $pdf->Cell($w[0], 6, $no, 'LR', 0, 'C');
            $pdf->Cell($w[1], 6, $row[0], 'LR', 0, 'C');
            $pdf->Cell($w[2], 6, $row[1], 'LR', 0, 'C');
            $pdf->Cell($w[3], 6, $row[2], 'LR', 0, 'C');
            $pdf->Cell($w[4], 6, $row[3], 'LR');
            $pdf->Cell($w[5], 6, $row[4], 'LR', 0, 'C');
            $pdf->Cell($w[6], 6, $row[5], 'LR');
            $pdf->Cell($w[7], 6, $row[6], 'LR', 0, 'C');
            $pdf->Cell($w[8], 6, $row[7], 'LR', 0, 'C');
            $pdf->Cell($w[9], 6, $row[8], 'LR', 0, 'C');
            $pdf->Cell($w[10], 6, $row[9], 'LR', 0, 'C');
            $pdf->Ln();

            $totalSinIVA += floatval($row[6]);
            $totalConIVA += floatval($row[7]);
            $totalIVA += floatval($row[8]);
            $total += floatval($row[9]);
            $no++;
        }
        $pdf->Cell(array_sum($w), 0, '', 'T');
        $pdf->Ln();
        $pdf->Cell($w[0], 6, '', 'LR', 0, 'C');
        $pdf->Cell($w[1], 6, '', 'LR', 0, 'C');
        $pdf->Cell($w[2], 6, '', 'LR', 0, 'C');
        $pdf->Cell($w[3], 6, '', 'LR', 0, 'C');
        $pdf->Cell($w[4], 6, '', 'LR', 0, 'C');
        $pdf->Cell($w[5], 6, '', 'LR', 0, 'C');
        $pdf->Cell($w[6], 6, 'Totales', 'LR', 0, 'C');
        $pdf->Cell($w[7], 6, $totalSinIVA, 'LR', 0, 'C');
        $pdf->Cell($w[8], 6, $totalConIVA, 'LR', 0, 'C');
        $pdf->Cell($w[9], 6, $totalIVA, 'LR', 0, 'C');
        $pdf->Cell($w[10], 6, $total, 'LR', 0, 'C');
        $pdf->Ln();
        //Línea de cierre
        $pdf->Cell(array_sum($w), 0, '', 'T');


        $response = new Response();
        //then send the headers to foce download the zip file
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'attachment; filename="Reporte Ventas PDF.pdf"');
        $response->headers->set('Pragma', "no-cache");
        $response->headers->set('Expires', "0");
        $response->headers->set('Content-Transfer-Encoding', "binary");
        $response->sendHeaders();
        $response->setContent($pdf->Output("Reporte PDF.pdf", "S"));
        return $response;
    }

      /**
     * @Secure(roles="ROLE_EMISOR")
     * @Route("/excel-ventas-detallada", name="comprobante_excel_venta_detallada")
     * @Method("GET")
     */
    public function descargarExcelVentasDetallada() {
        $sSearch = $_GET['filtro'];

        $result = $this->reporteVentasDetalladaFechasAction($sSearch, true);
        $phpExcelObject = $this->get('phpexcel')->createPHPExcelObject();

        $phpExcelObject->getProperties()
                ->setCreator("FacilFact")
                ->setLastModifiedBy("FacilFact")
                ->setTitle("Ventas Detalladas")
                ->setSubject("Ventas Detalladas")
                ->setDescription("Ventas Detalladas")
                ->setKeywords("Ventas Detalladas");

        $phpExcelObject->setActiveSheetIndex(0);
        $phpExcelObject->getActiveSheet()->setTitle("Ventas Detalladas");

        $phpExcelObject->setActiveSheetIndex(0)
                ->setCellValue('B2', 'No')
                ->setCellValue('C2', 'FECHA')
                ->setCellValue('D2', 'SERIE')
                ->setCellValue('E2', 'FACT')
                ->setCellValue('F2', 'RUC')
                ->setCellValue('G2', 'AUT SRI')
                ->setCellValue('H2', 'CLIENTE')
                ->setCellValue('I2', 'SIN IVA')
                ->setCellValue('J2', 'CON IVA 5')
                ->setCellValue('K2', 'CON IVA 15')
                ->setCellValue('L2', 'IVA 5')
                ->setCellValue('M2', 'IVA 15')
                ->setCellValue('N2', 'TOTAL')
                ->setCellValue('O2', 'ESTADO')
        ;

        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('B')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('C')
                ->setWidth(12);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('D')
                ->setWidth(8);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('E')
                ->setWidth(11);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('F')
                ->setWidth(15);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('G')
                ->setWidth(55);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('H')
                ->setWidth(30);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('I')
                ->setWidth(10);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('J')
                ->setWidth(10);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('K')
                ->setWidth(10);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('L')
                ->setWidth(10);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('L')
                ->setWidth(11);        

        $row = 3;
        $no = 1;
        foreach ($result as $value) {

            $phpExcelObject->setActiveSheetIndex(0)
                    ->setCellValue('B' . $row, $no)
                    ->setCellValue('C' . $row, $value[0])
                    ->setCellValue('D' . $row, $value[1])
                    ->setCellValue('E' . $row, $value[2])
                    ->setCellValue('F' . $row, $value[3])
                    ->setCellValue('G' . $row, $value[4])
                    ->setCellValue('H' . $row, $value[5])
                    ->setCellValue('I' . $row, $value[6])
                    ->setCellValue('J' . $row, $value[7])
                    ->setCellValue('K' . $row, $value[8])
                    ->setCellValue('L' . $row, $value[9])
                    ->setCellValue('M' . $row, $value[10])
                    ->setCellValue('N' . $row, $value[11])
                    ->setCellValue('O' . $row, $value[12]);
            $row++;
            $no++;
        }

        $writer = $this->get('phpexcel')->createWriter($phpExcelObject, 'Excel5');
        $response = $this->get('phpexcel')->createStreamedResponse($writer);

        $dispositionHeader = $response->headers->makeDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT, 'VentasDetallada.xls'
        );
        $response->headers->set('Content-Type', 'text/vnd.ms-excel; charset=utf-8');
        $response->headers->set('Pragma', 'public');
        $response->headers->set('Cache-Control', 'maxage=1');
        $response->headers->set('Content-Disposition', $dispositionHeader);

        return $response;
    }

    private function FormaPago($cod) {

        $formaDePago = "";
        if ($cod == ("01")) {
            $formaDePago = "EFECTIVO";
        } else if ($cod == ("15")) {
            $formaDePago = "COMPENSACIÓN DE DEUDAS";
        } else if ($cod == ("16")) {
            $formaDePago = "TARJETA DE DÉBITO";
        } else if ($cod == ("17")) {
            $formaDePago = "DINERO ELECTRÓNICO";
        } else if ($cod == ("18")) {
            $formaDePago = "TARJETA PREPAGO";
        } else if ($cod == ("19")) {
            $formaDePago = "TARJETA DE CRÉDITO";
        } else if ($cod == ("20")) {
            $formaDePago = "OTRAS FROMA PAGO";
        } else if ($cod == ("21")) {
            $formaDePago = "ENDOSO DE TÍTULOS";
        }
        return utf8_encode($formaDePago);
    }

    private function nombreImpuestoRetencion($codigo) {
        $codigos = [
            "9" => "Retencion de IVA 10%",
            "10" => "Retencion de IVA 20%",
            "1" => "Retencion de IVA 30%",
            "11" => "Retencion de IVA 50%",
            "2" => "Retencion de IVA 70%",
            "3" => "Retencion de IVA 100%",
            "303" => "Honorarios profesionales y demás pagos por servicios relacionados con el título profesional",
            "304" => "Servicios predomina el intelecto no relacionados con el título profesional",
            "304A" => "Comisiones y demás pagos por servicios predomina intelecto no relacionados con el título profesional",
            "304B" => "Pagos a notarios y registradores de la propiedad y mercantil por sus actividades ejercidas como tales",
            "304C" => "Pagos a deportistas, entrenadores, árbitros, miembros del cuerpo técnico por sus actividades ejercidas como tales",
            "304D" => "Pagos a artistas por sus actividades ejercidas como tales",
            "304E" => "Honorarios y demás pagos por servicios de docencia",
            "307" => "Servicios predomina la mano de obra",
            "308" => "Utilización o aprovechamiento de la imagen o renombre",
            "309" => "Servicios prestados por medios de comunicación y agencias de publicidad",
            "310" => "Servicio de transporte privado de pasajeros o transporte público o privado de carga",
            "311" => "Pagos a través de liquidación de compra (nivel cultural o rusticidad)",
            "312" => "Transferencia de bienes muebles de naturaleza corporal",
            "312A" => "Compra de bienes de origen agrícola, avícola, pecuario, apícola, cunícula, bioacuático, y forestal",
            "312B" => "Impuesto a la Renta único para la actividad de producción y cultivo de palma aceitera",
            "314A" => "Regalías por concepto de franquicias de acuerdo a Ley de Propiedad Intelectual - pago a personas naturales",
            "314B" => "Cánones, derechos de autor,  marcas, patentes y similares de acuerdo a Ley de Propiedad Intelectual – pago a personas naturales",
            "314C" => "Regalías por concepto de franquicias de acuerdo a Ley de Propiedad Intelectual  - pago a sociedades",
            "314D" => "Cánones, derechos de autor,  marcas, patentes y similares de acuerdo a Ley de Propiedad Intelectual – pago a sociedades",
            "319" => "Cuotas de arrendamiento mercantil (prestado por sociedades), inclusive la de opción de compra",
            "320" => "Arrendamiento bienes inmuebles",
            "322" => "Seguros y reaseguros (primas y cesiones)",
            "323" => "Rendimientos financieros pagados a naturales y sociedades  (No a IFIs)",
            "323A" => "Rendimientos financieros: depósitos Cta. Corriente",
            "323B1" => "Rendimientos financieros:  depósitos Cta. Ahorros Sociedades",
            "323E" => "Rendimientos financieros: depósito a plazo fijo  gravados",
            "323E2" => "Rendimientos financieros: depósito a plazo fijo exentos",
            "323F" => "Rendimientos financieros: operaciones de reporto - repos",
            "323G" => "Inversiones (captaciones) rendimientos distintos de aquellos pagados a IFIs",
            "323H" => "Rendimientos financieros: obligaciones",
            "323I" => "Rendimientos financieros: bonos convertible en acciones",
            "323 M" => "Rendimientos financieros: Inversiones en títulos valores en renta fija gravados ",
            "323 N" => "Rendimientos financieros: Inversiones en títulos valores en renta fija exentos",
            "323 O" => "Intereses y demás rendimientos financieros pagados a bancos y otras entidades sometidas al control de la Superintendencia de Bancos y de la Economía Popular y Solidaria",
            "323 P" => "Intereses pagados por entidades del sector público a favor de sujetos pasivos",
            "323Q" => "Otros intereses y rendimientos financieros gravados ",
            "323R" => "Otros intereses y rendimientos financieros exentos",
            "323S" => "Pagos y créditos en cuenta efectuados por el BCE y los depósitos centralizados de valores, en calidad de intermediarios, a instituciones del sistema financiero por cuenta de otras personas naturales y sociedades",
            "323T" => "Rendimientos financieros originados en la deuda pública ecuatoriana",
            "323U" => "Rendimientos financieros originados en títulos valores de obligaciones de 360 días o más para el financiamiento de proyectos públicos en asociación público-privada",
            "324A" => "Intereses y comisiones en operaciones de crédito entre instituciones del sistema financiero y entidades economía popular y solidaria.",
            "324B" => "Inversiones entre instituciones del sistema financiero y entidades economía popular y solidaria",
            "324C" => "Pagos y créditos en cuenta efectuados por el BCE y los depósitos centralizados de valores, en calidad de intermediarios, a instituciones del sistema financiero por cuenta de otras instituciones del sistema financiero",
            "325" => "Anticipo dividendos a residentes o establecidos en el Ecuador",
            "325A" => "Préstamos accionistas, beneficiarios o partícipes residentes o establecidos en el Ecuador",
            "326" => "Dividendos distribuidos que correspondan al impuesto a la renta único establecido en el art. 27 de la LRTI ",
            "327" => "Dividendos distribuidos a personas naturales residentes",
            "328" => "Dividendos distribuidos a sociedades residentes",
            "329" => "Dividendos distribuidos a fideicomisos residentes",
            "330" => "Dividendos gravados distribuidos en acciones (reinversión de utilidades sin derecho a reducción tarifa IR)",
            "331" => "Dividendos exentos distribuidos en acciones (reinversión de utilidades con derecho a reducción tarifa IR) ",
            "332" => "Otras compras de bienes y servicios no sujetas a retención",
            "332B" => "Compra de bienes inmuebles",
            "332C" => "Transporte público de pasajeros",
            "332D" => "Pagos en el país por transporte de pasajeros o transporte internacional de carga, a compañías nacionales o extranjeras de aviación o marítimas",
            "332E" => "Valores entregados por las cooperativas de transporte a sus socios",
            "332F" => "Compraventa de divisas distintas al dólar de los Estados Unidos de América",
            "332G" => "Pagos con tarjeta de crédito ",
            "332H" => "Pago al exterior tarjeta de crédito reportada por la Emisora de tarjeta de crédito, solo RECAP",
            "332I" => "Pago a través de convenio de debito (Clientes IFI`s)",
            "333" => "Enajenación de derechos representativos de capital y otros derechos cotizados en bolsa ecuatoriana",
            "334" => "Enajenación de derechos representativos de capital y otros derechos no cotizados en bolsa ecuatoriana",
            "335" => "Loterías, rifas, apuestas y similares",
            "336" => "Venta de combustibles a comercializadoras",
            "337" => "Venta de combustibles a distribuidores",
            "338" => "Compra local de banano a productor",
            "339" => "Liquidación impuesto único a la venta local de banano de producción propia",
            "340" => "Impuesto único a la exportación de banano de producción propia - componente 1",
            "341" => "Impuesto único a la exportación de banano de producción propia - componente 2",
            "342" => "Impuesto único a la exportación de banano producido por terceros",
            "343" => "Otras retenciones aplicables el 1%",
            "343A" => "Energía eléctrica",
            "343B" => "Actividades de construcción de obra material inmueble, urbanización, lotización o actividades similares",
            "343C" => "Impuesto Redimible a las botellas plásticas - IRBP",
            "344" => "Otras retenciones aplicables el 2%",
            "344A" => "Pago local tarjeta de crédito reportada por la Emisora de tarjeta de crédito, solo RECAP",
            "344B" => "Adquisición de sustancias minerales dentro del territorio nacional",
            "345" => "Otras retenciones aplicables el 8%",
            "346" => "Otras retenciones aplicables a otros porcentajes ",
            "346A" => "Otras ganancias de capital distintas de enajenación de derechos representativos de capital ",
            "346B" => "Donaciones en dinero -Impuesto a la donaciones ",
            "346C" => "Retención a cargo del propio sujeto pasivo por la exportación de concentrados y/o elementos metálicos",
            "346D" => "Retención a cargo del propio sujeto pasivo por la comercialización de productos forestales",
            "500" => "Pago a no residentes - Rentas Inmobiliarias",
            "501" => "Pago a no residentes - Beneficios/Servicios  Empresariales",
            "501A" => "Pago a no residentes - Servicios técnicos, administrativos o de consultoría y regalías",
            "503" => "Pago a no residentes- Navegación Marítima y/o aérea",
            "504" => "Pago a no residentes- Dividendos distribuidos a personas naturales (domicilados o no en paraiso fiscal) o a sociedades sin beneficiario efectivo persona natural residente en Ecuador (ni domiciladas en paraíso fiscal)",
            "504A" => "Pago al exterior - Dividendos a sociedades con beneficiario efectivo persona natural residente en el Ecuador (no domiciliada en paraísos fiscales o regímenes de menor imposición)",
            "504B" => "Pago a no residentes - Dividendos a fideicomisos con beneficiario efectivo persona natural residente en el Ecuador (no domiciliada en paraísos fiscales o regímenes de menor imposición)",
            "504C" => "Pago a no residentes - Dividendos a sociedades domiciladas en paraísos fiscales o regímenes de menor imposición (con o sin beneficiario efectivo persona natural residente en el Ecuador)",
            "504D" => "Pago a no residentes - Dividendos a fideicomisos domiciladas en paraísos fiscales o regímenes de menor imposición (con o sin beneficiario efectivo persona natural residente en el Ecuador)",
            "504E" => "Pago a no residentes - Anticipo dividendos (no domiciliada en paraísos fiscales o regímenes de menor imposición)",
            "504F" => "Pago a no residentes - Anticipo dividendos (domiciliadas en paraísos fiscales o regímenes de menor imposición)",
            "504G" => "Pago a no residentes - Préstamos accionistas, beneficiarios o partìcipes (no domiciladas en paraísos fiscales o regímenes de menor imposición)",
            "504H" => "Pago a no residentes - Préstamos accionistas, beneficiarios o partìcipes (domiciladas en paraísos fiscales o regímenes de menor imposición)",
            "504I" => "Pago a no residentes - Préstamos no comerciales a partes relacionadas  (no domiciladas en paraísos fiscales o regímenes de menor imposición)",
            "504J" => "Pago a no residentes - Préstamos no comerciales a partes relacionadas  (domiciladas en paraísos fiscales o regímenes de menor imposición)",
            "505" => "Pago a no residentes - Rendimientos financieros",
            "505A" => "Pago a no residentes – Intereses de créditos de Instituciones Financieras del exterior",
            "505B" => "Pago a no residentes – Intereses de créditos de gobierno a gobierno",
            "505C" => "Pago a no residentes – Intereses de créditos de organismos multilaterales",
            "505D" => "Pago a no residentes - Intereses por financiamiento de proveedores externos",
            "505E" => "Pago a no residentes - Intereses de otros créditos externos",
            "505F" => "Pago a no residentes - Otros Intereses y Rendimientos Financieros",
            "509" => "Pago a no residentes- Cánones, derechos de autor,  marcas, patentes y similares",
            "509A" => "PPago a no residentes - Regalías por concepto de franquicias",
            "510" => "Pago a no residentes - Otras ganancias de capital distintas de enajenación de derechos representativos de capital ",
            "511" => "Pago a no residentes - Servicios profesionales independientes",
            "512" => "Pago a no residentes - Servicios profesionales dependientes",
            "513" => "Pago a no residentes- Artistas",
            "513A" => "Pago a no residentes - Deportistas",
            "514" => "Pago a no residentes - Participación de consejeros",
            "515" => "Pago a no residentes - Entretenimiento Público",
            "516" => "Pago a no residentes - Pensiones",
            "517" => "Pago a no residentes- Reembolso de Gastos",
            "518" => "Pago a no residentes- Funciones Públicas",
            "519" => "Pago a no residentes - Estudiantes",
            "520A" => "Pago a no residentes - Pago a proveedores de servicios hoteleros y turísticos en el exterior",
            "520B" => "Pago a no residentes - Arrendamientos mercantil internacional",
            "520D" => "Pago a no residentes - Comisiones por exportaciones y por promoción de turismo receptivo",
            "520E" => "Pago a no residentes - Por las empresas de transporte marítimo o aéreo y por empresas pesqueras de alta mar, por su actividad.",
            "520F" => "Pago a no residentes - Por las agencias internacionales de prensa",
            "520G" => "Pago a no residentes - Contratos de fletamento de naves para empresas de transporte aéreo o marítimo internacional",
            "521" => "Pago a no residentes - Enajenación de derechos representativos de capital y otros derechos ",
            "523A" => "Pago a no residentes - Seguros y reaseguros (primas y cesiones)  ",
            "525" => "Pago a no residentes- Donaciones en dinero -Impuesto a la donaciones"
        ];

        return isset($codigos[$codigo]) ? utf8_encode($codigos[$codigo]) : "Codigo no registrado";
    }

    /**
     * Displays a form to edit an existing Cliente entity.
     *
     * @Route("/{id}/filtrar", name="filtrar")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     * @Template()
     */

    public function filtrarAction($id) {

        //dump($this->Ventasdetalladafecha());die;
        $em = $this->getDoctrine()->getManager();
        // aqui necesitamos las fechas
        
        $entity = $em->getRepository('FactelBundle:Cliente')->findClieentenombre($id);
        return $entity;        
    }
    public function reporteVentascliente($sSearch = "", $id) {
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
        
        $em = $this->getDoctrine()->getManager();
        $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        $ruta = "";

        $ruta = "factura_show";
        $count = $em->getRepository('FactelBundle:Compra')->cantidadComprasanual($emisorId, "");
        $entities = $em->getRepository('FactelBundle:Compra')->findComprasanual($sSearch, $iDisplayStart, $iDisplayLength, $emisorId);
        
        $totalDisplayRecords = $sSearch != ""
            ? count($em->getRepository('FactelBundle:Compra')->findComprasanual($sSearch, 0, 1000000, $emisorId))
            : $count;
        $i = 0;

        $facturaArray = array();

        foreach ($entities as $entity) {
                
                    $facturaArray[$i] = [$entity[1], $entity[2],
                    $entity[3], $entity[4], $entity[5], $entity[6],
                    $entity[7], $entity[1], $entity[1], $entity[1]];
                    $i++;
        }
        
        $arr = array(
            "iTotalRecords" => (int) $count,
            "iTotalDisplayRecords" => (int) $totalDisplayRecords,
            'aaData' => $facturaArray
        );
        

        $post_data = json_encode($arr);
        return new Response($post_data, 200,array('Content-Type' => 'application/json'));
    }

   /**
     * @Secure(roles="ROLE_EMISOR")
     * @Route("/filtra", name="filtra")
     * @Method("GET")
     * @Template()
     */
    public function VentasdetalladafechaAction() {

        $id= $_GET['id'];
        $fechaInicial= $_GET['fechaInicial'];
        $fechaFinal= $_GET['fechaFinal'];
        /*
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } 
        $ruta = "";
        
        $ruta = "factura_show";
        $count = $em->getRepository('FactelBundle:Factura')->cantidadFactura($emisorId);
        
        $entities = $em->getRepository('FactelBundle:Factura')->findfacturaFechas($id,$fechaInicial,$fechaFinal, $emisorId);
        
        //dump($entities);die;
        $facturaArray = array();
        $i = 0;
        $entity = new \FactelBundle\Entity\Factura();
        foreach ($entities as $entity) {
                $facturaArray[$i] = [$entity->getEstablecimiento()->getCodigo() . "-" . $entity->getEstablecimiento()->getCodigo() . "-" . $entity->getSecuencial(),
                    $entity->getCliente()->getNombre(), $this->FormaPago($entity->getFormaPago()), $entity->getFechaEmision()->format("d/m/Y"),
                    $entity->getValorTotal(), $entity->getEmisor()->getRazonSocial()];
                $i++;
        }

        $arr = array(
            'aaData' => $facturaArray
        );

        $post_data = json_encode($arr);*/

        $arr = array(
            'identificacion' => $id,
            'fechaInicial' => $fechaInicial,
            'fechaFinal' => $fechaFinal,
        );
        return $arr;
        //return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * @Secure(roles="ROLE_EMISOR")
     * @Route("/filtra2", name="filtra2")
     * @Method("GET")
     */
    public function VentasdetalladafechaAction2() { 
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
        $id= $_GET['ids'];
        $fechaInicial= $_GET['fechaInicial'];
        $fechaFinal= $_GET['fechaFinal'];
        //dump($id,$fechaInicial,$fechaFinal);die;
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } 
        $ruta = "";
        
        $ruta = "factura_show";
        $count = $em->getRepository('FactelBundle:Factura')->cantidadFactura($emisorId);
        $entities = $em->getRepository('FactelBundle:Factura')->buscarFechascliente($id,$fechaInicial,$fechaFinal,$sSearch, $iDisplayStart, $iDisplayLength, $emisorId);
        
        $totalDisplayRecords = $count;
        //dump($entities);die;
        if ($sSearch != "") {
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Factura')->buscarFechascliente($id,$fechaInicial,$fechaFinal,$sSearch, $iDisplayStart, 1000000, $emisorId));
        }

        
        $facturaArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $facturaArray[$i] = [$entity[1], $entity[2]."-".$entity[3]."-".$entity[4],
            $entity[5], $entity[6], $entity[7], $entity[8],
            $entity[9],$entity[10]];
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
     * Lists all Factura entities.
     *
     * @Route("/ventas-detalladas-fechas-producto", name="reporte_ventas_detallada_fechas_producto")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reporteVentasDetalladaFechasproductoAction($sSearch = "", $pdf = false) {

        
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

        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        }
        
        $ruta = "";
        

        $ruta = "factura_show";
        $count = $em->getRepository('FactelBundle:Producto')->cantidadProductos2($idPtoEmision, $emisorId);
        
        $entities = $em->getRepository('FactelBundle:Producto')->findProductos2($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
        //dump("hola",$entities);die;
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Producto')->findProductos2($sSearch, $iDisplayStart, 1000000, $idPtoEmision,$emisorId));
        }


        $facturaArray = array();
        $i = 0;
        
        //dump($entities);die;
        foreach ($entities as $entity) {
            
            $facturaArray[$i] = [$entity[1],$entity[2],$entity[3],$entity[4] = "1" ? $entity[4] = "BIEN": $entity[4] = "SERVICIO",
                                $entity[5],$entity[6],$entity[7],$entity[8]];   
            $i++;
        }
         

        if ($pdf) {
            return $facturaArray;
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
     * @Secure(roles="ROLE_EMISOR")
     * @Route("/excel-ventas-detalladaproducto", name="comprobante_excel_venta_detalladaproducto")
     * @Method("GET")
     */
    public function descargarExcelVentasDetalladaproducto() {
        $sSearch = $_GET['filtro'];
        //dump("entra");die;
        $result = $this->reporteVentasDetalladaFechasproductosAction($sSearch, true);
        $phpExcelObject = $this->get('phpexcel')->createPHPExcelObject();

        $phpExcelObject->getProperties()
                ->setCreator("FacilFact")
                ->setLastModifiedBy("FacilFact")
                ->setTitle("Ventas Detalladas")
                ->setSubject("Ventas Detalladas")
                ->setDescription("Ventas Detalladas")
                ->setKeywords("Ventas Detalladas");

        $phpExcelObject->setActiveSheetIndex(0);
        $phpExcelObject->getActiveSheet()->setTitle("Reporte Productos");

        $phpExcelObject->setActiveSheetIndex(0)
                ->setCellValue('B2', 'Nombre Producto')
                ->setCellValue('C2', 'Codigo Principal')
                ->setCellValue('D2', 'Codigo Auxiliar')
                ->setCellValue('E2', 'BIEN/SERVICIO')
                ->setCellValue('F2', 'Nombre Categoria')
                ->setCellValue('G2', 'Nombre Subcategoria')
                ->setCellValue('H2', 'Stock')
                ->setCellValue('I2', 'Precio unitario')
        ;

        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('B')
                ->setWidth(6);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('C')
                ->setWidth(12);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('D')
                ->setWidth(8);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('E')
                ->setWidth(11);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('F')
                ->setWidth(15);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('G')
                ->setWidth(55);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('H')
                ->setWidth(30);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('I')
                ->setWidth(10);

        $row = 3;
        $no = 0;
        foreach ($result as $value) {

            $phpExcelObject->setActiveSheetIndex(0)
                    ->setCellValue('B' . $row, $no)
                    ->setCellValue('C' . $row, $value[0])
                    ->setCellValue('D' . $row, $value[1])
                    ->setCellValue('E' . $row, $value[2])
                    ->setCellValue('F' . $row, $value[3])
                    ->setCellValue('G' . $row, $value[4])
                    ->setCellValue('H' . $row, $value[5]);
            $row++;
            $no++;
        }

        $writer = $this->get('phpexcel')->createWriter($phpExcelObject, 'Excel5');
        $response = $this->get('phpexcel')->createStreamedResponse($writer);

        $dispositionHeader = $response->headers->makeDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT, 'VentasDetallada.xls'
        );
        $response->headers->set('Content-Type', 'text/vnd.ms-excel; charset=utf-8');
        $response->headers->set('Pragma', 'public');
        $response->headers->set('Cache-Control', 'maxage=1');
        $response->headers->set('Content-Disposition', $dispositionHeader);

        return $response;
    }
    
    /**
     * Lists all Factura entities.
     *
     * @Route("/ventas-detalladas-fechasproducto", name="reporte_ventas_detallada_fechasproducto")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reporteVentasDetalladaFechasproductosAction($sSearch = "", $pdf = false) {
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

        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        }
        $ruta = "";

        $ruta = "factura_show";
        $count = $em->getRepository('FactelBundle:Producto')->cantidadProductos2($idPtoEmision, $emisorId);
        $entities = $em->getRepository('FactelBundle:Producto')->findProductos2($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
        //dump("hola",$entities);die;
        $totalDisplayRecords = $count;

        if ($sSearch != "") {
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Producto')->findProductos2($sSearch, $iDisplayStart, 1000000, $idPtoEmision, $emisorId));
        }


        $facturaArray = array();
        $i = 0;
        
        //dump($entities);die;
        foreach ($entities as $entity) {
            
            $facturaArray[$i] = [$entity[1],$entity[2],$entity[3],$entity[4] = "1" ? $entity[4] = "BIEN": $entity[4] = "SERVICIO",
                                $entity[5],$entity[6],$entity[7],$entity[8]];   
            $i++;
        }
                

        if ($pdf) {
            return $facturaArray;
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
     * Lists all Factura entities.
     *
     * @Route("/reporte_empresa_data", name="reporte_empresa_data")
     * @Secure(roles="ROLE_ADMIN")
     * @Method("GET")
     */
    public function reporte_empresa_dataAction($sSearch = "", $pdf = false) {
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
        $em = $this->getDoctrine()->getManager();
        $count = count($entities = $em->getRepository('FactelBundle:Emisor')->findAll());
        //$count = $em->getRepository('FactelBundle:Producto')->countreporteinventario($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
        //$entities = $em->getRepository('FactelBundle:Producto')->findreporteinventario($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
        $entities = $em->getRepository('FactelBundle:Plan')->findEmisores($sSearch, $iDisplayStart, $iDisplayLength);
        $totalDisplayRecords = $count;
        if ($sSearch != "") {
            //$totalDisplayRecords = count($em->getRepository('FactelBundle:Producto')->findreporteinventario($sSearch, $iDisplayStart, 1000000, $idPtoEmision,$emisorId));
            $totalDisplayRecords = count($em->getRepository('FactelBundle:Plan')->findEmisores($sSearch, $iDisplayStart, 1000000));
        }
        $facturaArray = array();
        $i = 0;
        foreach ($entities as $entity) {
            $ultimafecha = $em->getRepository('FactelBundle:Factura')->findultimafactura($entity->getId());
            if($ultimafecha == null or $ultimafecha == ''){
                $tiemposinfacturar = 'La empresa no ah facturado hasta el momento';
                $tiemposinactividad = 'La empresa no ah tenido actividades actualmente';
            }else{
                $fechaActual = new \DateTime();
                $diferencia = $fechaActual->diff($ultimafecha['fechaEmision']);
                if($diferencia->y > 0){
                    if($diferencia->y == 1){
                        $tiemposinfacturar = $diferencia->y.' año';
                    }else{
                        $tiemposinfacturar = $diferencia->y.' años';
                    }
                }elseif($diferencia->m > 0){
                    if($diferencia->m == 1){
                        $tiemposinfacturar = $diferencia->m.' mes ';
                    }else{
                        $tiemposinfacturar = $diferencia->m.' meses ';
                    }
                }elseif($diferencia->d > 0){
                    if($diferencia->d == 1){
                        $tiemposinfacturar = $diferencia->d.' dia';
                    }else{
                        $tiemposinfacturar = $diferencia->d.' dias';
                    }
                }

                $tiemposinactividad = $diferencia->format('%y años, %m meses, %d días, %h horas, %i minutos, %s segundos');
            }
            if($entity->getActivo()){
                $estadoempresa = '<button disabled="disabled" class="btn btn-success link-boton">Activo</button>';
            }else{
                $estadoempresa = '<button disabled="disabled" class="btn btn-danger link-boton">Inactivo</button>';
            }
            $facturaArray[$i] = [$entity->getRuc(),$entity->getRazonSocial(),$entity->getcreatedAt()->format('Y-m-d'),$tiemposinfacturar,$tiemposinactividad,$estadoempresa];   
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
     * Lists all Factura entities.
     *
     * @Route("/reportefacturasxpagar", name="reportefacturasxpagar")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reportefacturasxpagarAction(Request $request) {
        $sEcho = $request->query->getInt('draw', 1);
        $iDisplayStart = $request->query->getInt('start', 0);
        $iDisplayLength = $request->query->getInt('length', 10);
        $sSearch = $request->query->get('search')['value'] ?? '';

        
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->getUser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->getUser()->getId());
        }

        // Obtener el conteo total de registros
        $totalRecords = count($em->getRepository('FactelBundle:PagosFactura')->findPagosFacturacount($idPtoEmision, $emisorId)); // Método que cuenta el total de registros sin filtros
        
        // Obtener los datos filtrados y paginados
        $entities = $em->getRepository('FactelBundle:PagosFactura')->findPagosFacturaReporte2($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);

        $fechaActual = new \DateTime();

        $facturaArray = [];
        foreach ($entities as $entity) {
            $fechavence = 'sin asignar';
            $estado = 'PENDIENTE';
            if($entity['fechavence']){
                $fechavence = $entity['fechavence'];
                if($fechavence < $fechaActual){
                    $estado = 'VENCIDA';
                }
            }
            if($entity['composAdicValor'] != null){
                if($entity['composAdicValor'] == 'Credito' && $entity['saldo'] == $entity['abono']){
                    $estado = 'PAGADA';
                }
            }
            //if ($entity['abono'] < $entity['saldo']) {
                $fecha = $entity['fecha'] ? $entity['fecha']->format("d/m/Y H:i:s") : "";
                $total = number_format(floatval($entity['saldo']) - floatval($entity['abono']), 2, ',', ' ');
                $facturaArray[] = ['', $entity['id'], $entity['Num'], $fecha, $entity['nombre'], $entity['saldo'], $entity['abono'], $total,$estado];
           //}
        }
        
        // Contar los registros filtrados
        $totalDisplayRecords = count($facturaArray);

        $arr = [
            "draw" => $sEcho,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalDisplayRecords,
            "data" => $facturaArray
        ];

        return new JsonResponse($arr);
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/reportecomprasxpagar", name="reportecomprasxpagar")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reportecomprasxpagarAction(Request $request) {
        $sEcho = $request->query->getInt('draw', 1);
        $iDisplayStart = $request->query->getInt('start', 0);
        $iDisplayLength = $request->query->getInt('length', 10);
        $sSearch = $request->query->get('search')['value'] ?? '';

        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->getUser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->getUser()->getId());
        }

        // Obtener el conteo total de registros
        $totalRecords = count($em->getRepository('FactelBundle:PagosCompra')->findPagosCompracount($idPtoEmision, $emisorId)); // Método que cuenta el total de registros sin filtros
        
        // Obtener los datos filtrados y paginados
        $entities = $em->getRepository('FactelBundle:PagosCompra')->findPagosCompraReporte2($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);
        
        $fechaActual = new \DateTime();

        $facturaArray = [];
        foreach ($entities as $entity) {
            $fechavence = 'sin asignar';
            $estado = 'PENDIENTE';
            if($entity['fechavence']){
                $fechavence = $entity['fechavence'];
                if($fechavence < $fechaActual){
                    $estado = 'VENCIDA';
                }
                $fechavence = $entity['fechavence']->format("d/m/Y H:i:s");
            }
            if($entity['tipopagocompra'] != null){
                if($entity['tipopagocompra'] == 'Credito' || $entity['tipopagocompra'] == 'CREDITO' && $entity['saldo'] == $entity['abono']){
                    $estado = 'PAGADA';
                }
            }
            //if ($entity['abono'] < $entity['saldo']) {
                $fecha = $entity['fecha'] ? $entity['fecha']->format("d/m/Y H:i:s") : "";
                $total = number_format(floatval($entity['saldo']) - floatval($entity['abono']), 2, ',', ' ');
                $facturaArray[] = ['', $entity['id'], $entity['Num'], $fecha, $entity['nombre'], $entity['saldo'], $entity['abono'], $total,$estado];
            //}
        }

        // Contar los registros filtrados
        $totalDisplayRecords = count($facturaArray);

        $arr = [
            "draw" => $sEcho,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalDisplayRecords,
            "data" => $facturaArray
        ];

        return new JsonResponse($arr);
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/reportefacturasxpagarpagototal", name="reportefacturasxpagarpagototal")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reportefacturasxpagarpagototalAction(Request $request) {
        $sEcho = $request->query->getInt('draw', 1);
        $iDisplayStart = $request->query->getInt('start', 0);
        $iDisplayLength = $request->query->getInt('length', 10);
        $sSearch = $request->query->get('search')['value'] ?? '';
        $clienteId = $request->query->get('cliente_id');  // Captura el cliente_id

        
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->getUser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->getUser()->getId());
        }

        // Obtener el conteo total de registros
        $totalRecords = count($em->getRepository('FactelBundle:PagosFactura')->findPagosFacturacount($idPtoEmision, $emisorId)); // Método que cuenta el total de registros sin filtros
        
        // Obtener los datos filtrados y paginados
        $entities = $em->getRepository('FactelBundle:PagosFactura')->findPagosFacturaReportepagototal($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId, $clienteId);

        $fechaActual = new \DateTime();

        $facturaArray = [];
        foreach ($entities as $entity) {
            $fechavence = 'sin asignar';
            $estado = 'PENDIENTE';
            if($entity['fechavence']){
                $fechavence = $entity['fechavence'];
                if($fechavence < $fechaActual){
                    $estado = 'VENCIDA';
                }
                $fechavence = $entity['fechavence']->format("d/m/Y H:i:s");
            }
            if($entity['composAdicValor'] != null){
                if($entity['composAdicValor'] == 'Credito' && $entity['saldo'] == $entity['abono']){
                    $estado = 'PAGADA';
                }
            }
            if ($estado == 'PENDIENTE' || $estado ==  'VENCIDA') {
                $fecha = $entity['fecha'] ? $entity['fecha']->format("d/m/Y H:i:s") : "";
                $total = number_format(floatval($entity['saldo']) - floatval($entity['abono']), 2, ',', ' ');
                $facturaArray[] = [$entity['id'], $entity['Num'], $fecha, $entity['nombre'], $entity['saldo'], $entity['abono'], $total,$estado,$fechavence];
           }
        }
        
        // Contar los registros filtrados
        $totalDisplayRecords = count($facturaArray);

        $arr = [
            "draw" => $sEcho,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalDisplayRecords,
            "data" => $facturaArray
        ];

        return new JsonResponse($arr);
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/reportefacturasxpagarpagototalhistorial", name="reportefacturasxpagarpagototalhistorial")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reportefacturasxpagarpagototalhistorialAction(Request $request) {
        $sEcho = $request->query->getInt('draw', 1);
        $iDisplayStart = $request->query->getInt('start', 0);
        $iDisplayLength = $request->query->getInt('length', 10);
        $sSearch = $request->query->get('search')['value'] ?? '';
        //$clienteId = $request->query->get('cliente_id');  // Captura el cliente_id

        
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->getUser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->getUser()->getId());
        }

        // Obtener el conteo total de registros
        $totalRecords = count($em->getRepository('FactelBundle:PagosTotalesFactura')->findPagosFacturacount($idPtoEmision, $emisorId)); // Método que cuenta el total de registros sin filtros
        // Obtener los datos filtrados y paginados
        $entities = $em->getRepository('FactelBundle:PagosTotalesFactura')->findPagosFacturaReportepagototal($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);

        $fechaActual = new \DateTime();

        $facturaArray = [];
        foreach ($entities as $entity) {
            $sumatotal = 0;
            $totalfac = 0;
        
            $facturas = json_decode($entity->getDatosjson());
            foreach ($facturas as $fac) {
                $totalfac = $totalfac + 1;
                //$cliente = $fac->cliente;
                //$fecha = $fac->fecha;
                $sumatotal = $sumatotal + $fac->saldo;
            }
            
            $fecha = $entity->getFecha()->format("d/m/Y H:i:s");
            //if ($estado == 'PENDIENTE' || $estado ==  'VENCIDA') {
                $facturaArray[] = [$entity->getId(), $fecha, $totalfac, number_format($sumatotal,2)];
            //}
        }
        
        // Contar los registros filtrados
        $totalDisplayRecords = count($facturaArray);

        $arr = [
            "draw" => $sEcho,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalDisplayRecords,
            "data" => $facturaArray
        ];

        return new JsonResponse($arr);
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/reportecomprasxpagarpagototalhistorial", name="reportecomprasxpagarpagototalhistorial")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reportecomprasxpagarpagototalhistorialAction(Request $request) {
        $sEcho = $request->query->getInt('draw', 1);
        $iDisplayStart = $request->query->getInt('start', 0);
        $iDisplayLength = $request->query->getInt('length', 10);
        $sSearch = $request->query->get('search')['value'] ?? '';
        //$clienteId = $request->query->get('cliente_id');  // Captura el cliente_id

        
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->getUser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->getUser()->getId());
        }

        // Obtener el conteo total de registros
        $totalRecords = count($em->getRepository('FactelBundle:PagosTotalesFactura')->findPagosCompracount($idPtoEmision, $emisorId)); // Método que cuenta el total de registros sin filtros
        // Obtener los datos filtrados y paginados
        $entities = $em->getRepository('FactelBundle:PagosTotalesFactura')->findPagosCompraReportepagototal($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId);

        $fechaActual = new \DateTime();

        $facturaArray = [];
        foreach ($entities as $entity) {
            $sumatotal = 0;
            $totalfac = 0;
        
            $facturas = json_decode($entity->getDatosjson());
            foreach ($facturas as $fac) {
                $totalfac = $totalfac + 1;
                //$cliente = $fac->cliente;
                //$fecha = $fac->fecha;
                $sumatotal = $sumatotal + $fac->saldo;
            }
            
            $fecha = $entity->getFecha()->format("d/m/Y H:i:s");
            //if ($estado == 'PENDIENTE' || $estado ==  'VENCIDA') {
                $facturaArray[] = [$entity->getId(), $fecha, $totalfac, number_format($sumatotal,2)];
            //}
        }
        
        // Contar los registros filtrados
        $totalDisplayRecords = count($facturaArray);

        $arr = [
            "draw" => $sEcho,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalDisplayRecords,
            "data" => $facturaArray
        ];

        return new JsonResponse($arr);
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/reportecomprasxpagarpagototal", name="reportecomprasxpagarpagototal")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reportecomprasxpagarpagototalAction(Request $request) {
        $sEcho = $request->query->getInt('draw', 1);
        $iDisplayStart = $request->query->getInt('start', 0);
        $iDisplayLength = $request->query->getInt('length', 10);
        $sSearch = $request->query->get('search')['value'] ?? '';
        $clienteId = $request->query->get('cliente_id');

        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->getUser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->getUser()->getId());
        }

        // Obtener el conteo total de registros
        $totalRecords = count($em->getRepository('FactelBundle:PagosCompra')->findPagosCompracount($idPtoEmision, $emisorId)); // Método que cuenta el total de registros sin filtros
        
        // Obtener los datos filtrados y paginados
        $entities = $em->getRepository('FactelBundle:PagosCompra')->findPagosCompraReportepagototal($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId, $clienteId);
        
        $fechaActual = new \DateTime();

        $facturaArray = [];
        foreach ($entities as $entity) {
            $fechavence = 'sin asignar';
            $estado = 'PENDIENTE';
            if($entity['fechavence']){
                $fechavence = $entity['fechavence'];
                if($fechavence < $fechaActual){
                    $estado = 'VENCIDA';
                }
                $fechavence = $entity['fechavence']->format("d/m/Y H:i:s");
            }
            if($entity['tipopagocompra'] != null){
                if($entity['tipopagocompra'] == 'Credito' || $entity['tipopagocompra'] == 'CREDITO' && $entity['saldo'] == $entity['abono']){
                    $estado = 'PAGADA';
                }
            }
            if ($estado == 'PENDIENTE' || $estado ==  'VENCIDA') {
                $fecha = $entity['fecha'] ? $entity['fecha']->format("d/m/Y H:i:s") : "";
                $total = number_format(floatval($entity['saldo']) - floatval($entity['abono']), 2, ',', ' ');
                $facturaArray[] = [$entity['id'], $entity['Num'], $fecha, $entity['nombre'], $entity['saldo'], $entity['abono'], $total,$estado,$fechavence];
            }
        }

        // Contar los registros filtrados
        $totalDisplayRecords = count($facturaArray);

        $arr = [
            "draw" => $sEcho,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalDisplayRecords,
            "data" => $facturaArray
        ];

        return new JsonResponse($arr);
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/reportefacturasxpagarpagototalguardar", name="reportefacturasxpagarpagototalguardar")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reportefacturasxpagarpagototalguardarAction(Request $request) {
        // Obtener los datos enviados desde el AJAX
        $selectedItems = $_GET['selectedItems'];

        foreach ($selectedItems as $pagototal) {
            if($pagototal['saldo'] != 0){
                $pagosfactura = new PagosFactura();
                $em = $this->getDoctrine()->getManager();
                $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                if ($ptoEmision != null && count($ptoEmision) > 0) {
                    $establecimiento = $ptoEmision[0]->getEstablecimiento();
                    $emisor = $establecimiento->getEmisor();
                }
                $factura = $em->getRepository('FactelBundle:Factura')->findById($pagototal['id']);
                $pagosfactura->setEmisor($emisor);
                $pagosfactura->setFactura($factura[0]);
                $fecha_actual = date("Y-m-d");
                $fechaModificada = str_replace("/", "-", $fecha_actual);
                $fecha = new \DateTime();
                $pagosfactura->setFecha($fecha);
                $pagosfactura->setSaldo($pagototal['saldo']);
                $pagosfactura->setAbono($pagototal['saldo']);
                $pagosfactura->setUltimosaldo(0);
                $pagosfactura->setMediopago('SIN UTILIZACION DEL SISTEMA FINANCIERO');
                $numeroaut = $establecimiento->getCodigo().'-'.$ptoEmision[0]->getCodigo().'-'.$factura[0]->getSecuencial();
                $pagosfactura->setNumeroAutorizacion($numeroaut);
                $em->persist($pagosfactura);
                $em->flush();
            }    
        }
        $arr = [
            "exito" => true
        ];

        return new JsonResponse($arr);
    }

     /**
     * Lists all Factura entities.
     *
     * @Route("/reportecomprasxpagarpagototalguardar", name="reportecomprasxpagarpagototalguardar")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reportecomprasxpagarpagototalguardarAction(Request $request) {
        // Obtener los datos enviados desde el AJAX
        $selectedItems = $_GET['selectedItems'];

        foreach ($selectedItems as $pagototal) {
            if($pagototal['saldo'] != 0){
                $pagoscompra = new PagosCompra();
                $em = $this->getDoctrine()->getManager();
                $ptoEmision = $em->getRepository('FactelBundle:PtoEmision')->findPtoEmisionEstabEmisorByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
                if ($ptoEmision != null && count($ptoEmision) > 0) {
                    $establecimiento = $ptoEmision[0]->getEstablecimiento();
                    $emisor = $establecimiento->getEmisor();
                }
                $compra = $em->getRepository('FactelBundle:Compra')->findById($pagototal['id']);
                $compra[0]->setTipopagocompra('CREDITO');
                $pagoscompra->setEmisor($emisor);
                $pagoscompra->setCompra($compra[0]);
                $fecha = new \DateTime();
                $pagoscompra->setFecha($fecha);
                $pagoscompra->setSaldo($pagototal['saldo']);
                $pagoscompra->setAbono($pagototal['saldo']);
                $pagoscompra->setUltimosaldo(0);
                $pagoscompra->setMediopago('SIN UTILIZACION DEL SISTEMA FINANCIERO');
                $numeroaut = $establecimiento->getCodigo().'-'.$compra[0]->getNumeroFactura();
                $pagoscompra->setNumeroAutorizacion($numeroaut);
                $em->persist($pagoscompra);
                $em->flush();
            }    
        }
        $arr = [
            "exito" => true
        ];

        return new JsonResponse($arr);
    }

       /**
     * Lists all Factura entities.
     *
     * @Route("/reportearqueoventas", name="reportearqueoventas")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reportearqueoventasAction(Request $request) {
        
        $sEcho = $request->query->getInt('draw', 1);
        $iDisplayStart = $request->query->getInt('start', 0);
        $iDisplayLength = $request->query->getInt('length', 10);
        $sSearch = $request->query->get('search')['value'] ?? '';

        
        
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->getUser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->getUser()->getId());
        }
        // Obtener el conteo total de registros
        $totalRecords = count($em->getRepository('FactelBundle:ArqueoCaja')->findCajaventascount($idPtoEmision, $emisorId,$this->getUser()->getId())); // Método que cuenta el total de registros sin filtros
        
        // Obtener los datos filtrados y paginados
        $entities = $em->getRepository('FactelBundle:ArqueoCaja')->findCajaventasReporte2($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId,$this->getUser()->getId());
        
        $facturaArray = [];
        foreach ($entities as $entity) {
        
            if($entity->getHoraapertura()){
                $fechaapertura = $entity->getHoraapertura()->format("Y/m/d");
            }else{
                $fechaapertura = 'sin fecha de apertura';
            }
            if($entity->getHoracierre()){
                $fechacierre = $entity->getHoracierre()->format("Y/m/d");
            }else{
                $fechacierre = 'Arqueo sin Cerrar';
            }

            $dineroefectivo = 0;
            $diferencia = 0;
            $estimado = number_format($entity->getMontoinicial(),2);
            
            if($entity->getEstado() == 'CERRADO'){
                
                $estimado = number_format($entity->getMontoinicial() + $entity->getIngresos() - $entity->getEgresos(),2);
                
                $dineroefectivo = $entity->getEfectivodisponible();
                $diferencia = $entity->getDiferencia();
            }

            
            // ... dentro del foreach ($entities as $entity)
            $idArqueo = $entity->getId(); // Obtenemos el ID del arqueo

            // Creamos el botón (puedes usar un icono de Excel o de reporte)
            /*$acciones = '<a class="btn btn-info btn-xs" href="'.$this->generateUrl('reporte_cuadre_diario_view', array('arqueoId' => $idArqueo)).'" title="Ver Cuadre Diario">
                            <i class="fa fa-calculator"></i> Cuadre
                        </a>';*/

            $facturaArray[] = [
                $entity->getCajas()->getNombre(), 
                $fechaapertura, 
                $fechacierre, 
                $estimado, 
                $dineroefectivo, 
                $diferencia, 
                $entity->getEstado()
            ];
            
        }
        
        // Contar los registros filtrados
        $totalDisplayRecords = count($facturaArray);
        
        $arr = [
            "draw" => $sEcho,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalDisplayRecords,
            "data" => $facturaArray
        ];

        return new JsonResponse($arr);
    }

     /**
     * Lists all Factura entities.
     *
     * @Route("/reportemovimientocajasventas", name="reportemovimientocajasventas")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reportemovimientocajasventasAction(Request $request) {
        $sEcho = $request->query->getInt('draw', 1);
        $iDisplayStart = $request->query->getInt('start', 0);
        $iDisplayLength = $request->query->getInt('length', 10);
        $sSearch = $request->query->get('search')['value'] ?? '';
   
        
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->getUser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->getUser()->getId());
        }
        // Obtener el conteo total de registros
        $totalRecords = count($em->getRepository('FactelBundle:MovimientoCaja')->findMovimientoCajareportecount($idPtoEmision, $emisorId,$this->getUser()->getId())); // Método que cuenta el total de registros sin filtros
        
        // Obtener los datos filtrados y paginados
        $entities = $em->getRepository('FactelBundle:MovimientoCaja')->findCajaventasReporte2($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId,$this->getUser()->getId());
        

        $facturaArray = [];
        $i = 1;
        foreach ($entities as $entity) {
            $TotalIngresos = 0;
            $TotalEgresos = 0;
            $fechamovimiento = $entity->getFechamovimiento()->format("Y/m/d");
            
            if($entity->getTipomovimiento() == 'INGRESO'){
                $TotalIngresos += $entity->getMontomovimiento();
            }else{
                $TotalEgresos += $entity->getMontomovimiento();
            }

            $facturaArray[] = [$i,$entity->getCajas()->getNombre(), $fechamovimiento, $entity->getTipomovimiento(), $entity->getDescripcion(),$entity->getMontomovimiento()];
            $i++;
        }
        
        // Contar los registros filtrados
        $totalDisplayRecords = count($facturaArray);

        $arr = [
            "draw" => $sEcho,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalDisplayRecords,
            "data" => $facturaArray
        ];

        return new JsonResponse($arr);
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/reporteventasporcajasajax", name="reporteventasporcajasajax")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reporteventasporcajasajaxAction(Request $request) {
        $sEcho = $request->query->getInt('draw', 1);
        $iDisplayStart = $request->query->getInt('start', 0);
        $iDisplayLength = $request->query->getInt('length', 10);
        $sSearch = $request->query->get('search')['value'] ?? '';
        
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->getUser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->getUser()->getId());
        }
        // Obtener el conteo total de registros
        $totalRecords = count($em->getRepository('FactelBundle:ArqueoCaja')->findFacturaventasporCaja($idPtoEmision, $emisorId,$this->getUser()->getId())); // Método que cuenta el total de registros sin filtros
        // Obtener los datos filtrados y paginados
        $entities = $em->getRepository('FactelBundle:ArqueoCaja')->findFacturasporCajasajax($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId,$this->getUser()->getId());


        $facturaArray = [];
        $i = 1;
        foreach ($entities as $entity) {
            $tiquetaA = '<a href="/comprobantes/factura/ticket/'.$entity->getId().'" title="Imprimir ticket" target="_blank"><i class="glyphicon glyphicon-print" ></i></a>';
            $numero = $entity->getEstablecimiento()->getCodigo() . '-' . $entity->getPtoEmision()->getCodigo() .  '-' . $entity->getSecuencial();
            $facturaArray[] = [$i,$numero,$entity->getCliente()->getNombre(),$entity->getFechaEmision()->format('Y-m-d'),$entity->getTotalDescuento(), $entity->getTotalSinImpuestos(), $entity->getIva12(), $entity->getValorTotal(),$tiquetaA ];
            $i++;
        }
        
        // Contar los registros filtrados
        //$totalDisplayRecords = count($facturaArray);
        if($sSearch){
            $totalDisplayRecords = count($facturaArray);
        }else{
            $totalDisplayRecords = count($em->getRepository('FactelBundle:ArqueoCaja')->findFacturaventasporCaja($idPtoEmision, $emisorId,$this->getUser()->getId()));
        }

        $arr = [
            "draw" => $sEcho,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalDisplayRecords,
            "data" => $facturaArray
        ];

        return new JsonResponse($arr);
    }



        /**
     * Lists all Factura entities.
     *
     * @Route("/reportepagosporcajasajax", name="reportepagosporcajasajax")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reportepagosporcajasajaxAction(Request $request) {
        $sEcho = $request->query->getInt('draw', 1);
        $iDisplayStart = $request->query->getInt('start', 0);
        $iDisplayLength = $request->query->getInt('length', 10);
        $sSearch = $request->query->get('search')['value'] ?? '';
        
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->getUser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->getUser()->getId());
        }
        // Obtener el conteo total de registros
        $totalRecords = count($em->getRepository('FactelBundle:ArqueoCaja')->findPagosporCaja($idPtoEmision, $emisorId,$this->getUser()->getId())); // Método que cuenta el total de registros sin filtros
        // Obtener los datos filtrados y paginados
        $entities = $em->getRepository('FactelBundle:ArqueoCaja')->findPagosporCajasajax($sSearch, $iDisplayStart, $iDisplayLength, $idPtoEmision, $emisorId,$this->getUser()->getId());


        $facturaArray = [];
        $i = 1;
        foreach ($entities as $entity) {
            $tiquetaA = '<a href="/comprobantes/factura/ticket/'.$entity->getId().'" title="Imprimir ticket" target="_blank"><i class="glyphicon glyphicon-print" ></i></a>';
            $numero = $entity->getEstablecimiento()->getCodigo() . '-' . $entity->getPtoEmision()->getCodigo() .  '-' . $entity->getSecuencial();
            $facturaArray[] = [$i,$numero,$entity->getCliente()->getNombre(),$entity->getFechaEmision()->format('Y-m-d'),$entity->getTotalDescuento(), $entity->getTotalSinImpuestos(), $entity->getIva12(), $entity->getValorTotal(),$tiquetaA ];
            $i++;
        }
        
        // Contar los registros filtrados
        //$totalDisplayRecords = count($facturaArray);
        if($sSearch){
            $totalDisplayRecords = count($facturaArray);
        }else{
            $totalDisplayRecords = count($em->getRepository('FactelBundle:ArqueoCaja')->findPagosporCaja($idPtoEmision, $emisorId,$this->getUser()->getId()));
        }

        $arr = [
            "draw" => $sEcho,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalDisplayRecords,
            "data" => $facturaArray
        ];

        return new JsonResponse($arr);
    }


     /**
     * Obtiene los datos JSON para el reporte de cuadre diario
     *
     * @Route("/datos_cuadre_diario", name="datos_cuadre_diario")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("POST")
     */
    public function datosCuadreDiarioAction(Request $request) {
        $em = $this->getDoctrine()->getManager();
        
        $arqueoId = $request->get('arqueoId');
        $fechaManual = $request->get('fecha'); 
        $idCajaManual = $request->get('caja'); 
        
        $user = $this->getUser();
        $idUsuario = $user->getId();
        
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->isGranted("ROLE_EMISOR_ADMIN")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($idUsuario);
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($idUsuario);
        }

        $fechaBusqueda = $fechaManual;
        $cajaBusqueda = $idCajaManual;
        $montoInicial = 0;
        $nombreCaja = "N/A"; // Valor por defecto

        if ($arqueoId) {
            $arqueo = $em->getRepository('FactelBundle:ArqueoCaja')->find($arqueoId);
            
            if ($arqueo) {
                $fechaBusqueda = $arqueo->getHoraapertura()->format('Y-m-d');
                $cajaBusqueda = $arqueo->getCajas()->getId();
                $montoInicial = $arqueo->getMontoinicial();
                // CAPTURAMOS EL NOMBRE DE LA CAJA AQUÍ
                $nombreCaja = $arqueo->getCajas()->getNombre();
            }
        }

        $dataReporte = $em->getRepository('FactelBundle:Factura')->findDataCuadreDiario(
            $fechaBusqueda, 
            $cajaBusqueda, 
            $idUsuario, 
            $emisorId, 
            $idPtoEmision,
            $arqueoId
        );

        $dataReporte['inicial'] = (float) $montoInicial;
        $dataReporte['fecha'] = $fechaBusqueda;
        $dataReporte['cajaId'] = $cajaBusqueda;
        // ENVIAMOS EL NOMBRE AL JSON
        $dataReporte['nombreCaja'] = $nombreCaja; 

        return new JsonResponse($dataReporte);
    }



    /**
     * Lists all Factura entities.
     *
     * @Route("/reporte_entrada_inventario", name="reporte_entrada_inventario")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reporte_entrada_inventarioAction() {
        
        /*$iDisplayStart = 0;
        if (isset($_GET['iDisplayStart'])) {
            $iDisplayStart = intval($_GET['iDisplayStart']);
        }
        $iDisplayLength = 100000;
        if (isset($_GET['iDisplayLength'])) {
            $iDisplayLength = intval($_GET['iDisplayLength']);
        }*/
       
        
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN") or $this->get("security.context")->isGranted("ROLE_EMISOR")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        }
        
        //$ruta = "";
        //$ruta = "factura_show";
        //dump('aqui llega');die;
        //$entities = $em->getRepository('FactelBundle:Factura')->entrada_inventario($emisorId);
        //var_dump($entities);die;
        $conn = $em->getConnection();

        /*$sql = 'SELECT Compra.id, Compra.numeroAutorizacion "numero", Establecimiento.nombre "establecimiento", Compra.proveedores_id AS "id_proveedor", Proveedores.nombre AS "nombre_proveedor", "null" AS "user_id", "null" AS "nombre_usuario", "COMPRA" AS "Tipo", DetalleCompra.nombre, DetalleCompra.codigoProducto, DetalleCompra.cantidad, DetalleCompra.precioUnitario
        FROM Compra
        INNER JOIN DetalleCompra ON Compra.id = DetalleCompra.compra_id
        INNER JOIN Establecimiento ON Compra.establecimiento_id = Establecimiento.id
        INNER JOIN Proveedores ON Proveedores.id = Compra.proveedores_id
        WHERE Establecimiento.emisor_id =:idemisor
        group BY Compra.id
        UNION ALL

        SELECT EntradaCompra.id, EntradaCompra.numeroFactura "numero", Establecimiento.nombre  "establecimiento","null" AS "id_proveedor", "null" AS "nombre_proveedor", EntradaCompra.user_id AS "user_id", User.nombre AS "nombre_usuario","ENTRADA DE INVENTARIO" AS "Tipo", DetalleEntradaCompra.nombre, DetalleEntradaCompra.codigoProducto,DetalleEntradaCompra.cantidad, DetalleEntradaCompra.precioUnitario
        FROM EntradaCompra
        INNER JOIN DetalleEntradaCompra ON EntradaCompra.id = DetalleEntradaCompra.entradacompra_id
        INNER JOIN Establecimiento ON EntradaCompra.establecimiento_id = Establecimiento.id
        INNER JOIN User ON User.id = EntradaCompra.user_id
        WHERE Establecimiento.emisor_id =:idemisor
        group BY EntradaCompra.id
        ';*/

        $sql = '
        SELECT EntradaCompra.id, EntradaCompra.numeroFactura "numero", "null" AS "nombre_proveedor", User.nombre AS "nombre_usuario","ENTRADA DE INVENTARIO" AS "Tipo", EntradaCompra.fechaEmision, EntradaCompra.valorTotal
        FROM EntradaCompra
        INNER JOIN DetalleEntradaCompra ON EntradaCompra.id = DetalleEntradaCompra.entradacompra_id
        INNER JOIN User ON User.id = EntradaCompra.user_id
        WHERE EntradaCompra.emisor_id =:idemisor
        group BY EntradaCompra.id
        ';

        //try {
            $stmt = $conn->prepare($sql);
            $stmt->bindParam("idemisor",$emisorId);
            $stmt->execute();
            $consulta = $stmt->fetchAll();
           // return $consulta;
        /*} catch (DBALException $e) {
            return $consulta=[];
        }*/
        
        //dump($emisorId);die;
        $facturaArray = array();
        $i = 0;
        
        
        foreach ($consulta as $entity) {
            
            //if ($entity->getFactura()->getEstado() == "AUTORIZADO") {
                $facturaArray[$i] = [$entity['id'],$entity['numero'],$entity['nombre_proveedor'], $entity['nombre_usuario'],$entity['Tipo'],$entity['fechaEmision'], $entity['valorTotal']];
                $i++;
            //}
        }
        //dump("hola",$facturaArray);die;
        
        $arr = array(
            'aaData' => $facturaArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * Lists all Factura entities.
     *
     * @Route("/reporte_salida_inventario", name="reporte_salida_inventario")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("GET")
     */
    public function reporte_salida_inventarioAction() {
        
        /*$iDisplayStart = 0;
        if (isset($_GET['iDisplayStart'])) {
            $iDisplayStart = intval($_GET['iDisplayStart']);
        }
        $iDisplayLength = 100000;
        if (isset($_GET['iDisplayLength'])) {
            $iDisplayLength = intval($_GET['iDisplayLength']);
        }*/


        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN") or $this->get("security.context")->isGranted("ROLE_EMISOR")) {
            $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
        } else {
            $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
        }
        
        //$ruta = "";
        //$ruta = "factura_show";
        //$entities = $em->getRepository('FactelBundle:Factura')->salida_inventario($emisorId);
    
        /*$facturaArray = array();
        $i = 0;
        
        
        foreach ($entities as $entity) {
            
            //if ($entity->getFactura()->getEstado() == "AUTORIZADO") {
                $facturaArray[$i] = [$entity->getFactura()->getId(),$entity->getFactura()->getEstablecimiento()->getCodigo() . "-" . $entity->getFactura()->getEstablecimiento()->getCodigo() . "-" . $entity->getFactura()->getSecuencial(), $entity->getProducto()->getId(),$entity->getProducto()->getCodigoPrincipal(),
                    $entity->getProducto()->getStock(), $entity->getCantidad()];
                $i++;
            //}
        }*/
        //dump("hola",$facturaArray);die;
        $conn = $em->getConnection();

        $sql = '
        SELECT SalidaCompra.id AS "id", SalidaCompra.numeroFactura AS numerofactura, 
        "null" AS "nombre_cliente", User.nombre AS "nombre_usuario",SalidaCompra.fechaEmision AS "fechaEmision", "SALIDA DE INVENTARIO" AS "Tipo",
        SalidaCompra.valorTotal as "valorTotal", "null" as "estado"
        FROM  SalidaCompra
        INNER  JOIN User ON User.id = SalidaCompra.user_id
        WHERE SalidaCompra.emisor_id =:idemisor
        group BY SalidaCompra.id';

        try {
            $stmt = $conn->prepare($sql);
            $stmt->bindParam("idemisor",$emisorId);
            $stmt->execute();
            $consulta = $stmt->fetchAll();
           // return $consulta;
        } catch (DBALException $e) {
            return $consulta=[];
        }
        
        //dump($consulta);die;
        $facturaArray = array();
        $i = 0;
        
        
        foreach ($consulta as $entity) {
            
            //if ($entity->getFactura()->getEstado() == "AUTORIZADO") {
                $facturaArray[$i] = [$entity['id'],$entity['numerofactura'], $entity['nombre_cliente'], $entity['nombre_usuario'], $entity['fechaEmision'],$entity['Tipo'],$entity['valorTotal'],$entity['estado']];
                $i++;
            //}
        }

        $arr = array(
            'aaData' => $facturaArray
        );

        $post_data = json_encode($arr);

        return new Response($post_data, 200, array('Content-Type' => 'application/json'));
    }

    /**
     * @Secure(roles="ROLE_EMISOR")
     * @Route("/excel-consulta-stock", name="excel-consulta-stock")
     * @Method("GET")
     */
    public function descargarExcelConsultaStock() {
        
        $sSearch = $_GET['filtro'] . "&";
        $result = $this->reporteConsultaProductoAction($sSearch, true);
        
        $phpExcelObject = $this->get('phpexcel')->createPHPExcelObject();
        
        $phpExcelObject->getProperties()
                ->setCreator("Facturae")
                ->setLastModifiedBy("Facturae")
                ->setTitle("Factura")
                ->setSubject("Factura ")
                ->setDescription("Facturae")
                ->setKeywords("Factura");

        $phpExcelObject->setActiveSheetIndex(0);
        $phpExcelObject->getActiveSheet()->setTitle("Reporte");

        $phpExcelObject->setActiveSheetIndex(0)
                ->setCellValue('A2', '#')
                ->setCellValue('B2', 'Codigo Prinipal')
                ->setCellValue('C2', 'codigo Auxiliar')
                ->setCellValue('D2', 'descripcion')
                ->setCellValue('E2', 'Precio Unitario')
                ->setCellValue('F2', 'Stock')
        ;

        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('B')
                ->setWidth(65);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('C')
                ->setWidth(30);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('D')
                ->setWidth(30);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('E')
                ->setWidth(20);
        $phpExcelObject->setActiveSheetIndex(0)
                ->getColumnDimension('F')
                ->setWidth(20);        
        $row = 3;
        $no = 0;
        //dump($result,'hola');die;
        foreach ($result as $value) {
            
            $phpExcelObject->setActiveSheetIndex(0)
                    ->setCellValue('A' . $row, $no)
                    ->setCellValue('B' . $row, $value[1])
                    ->setCellValue('C' . $row, $value[2])
                    ->setCellValue('D' . $row, $value[3])
                    ->setCellValue('E' . $row, $value[4])
                    ->setCellValue('F' . $row, $value[5]);

            $row++;
            $no++;
        }

        $writer = $this->get('phpexcel')->createWriter($phpExcelObject, 'Excel5');
        $response = $this->get('phpexcel')->createStreamedResponse($writer);

        $dispositionHeader = $response->headers->makeDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT, 'VentasDetallada.xls'
        );
        $response->headers->set('Content-Type', 'text/vnd.ms-excel; charset=utf-8');
        $response->headers->set('Pragma', 'public');
        $response->headers->set('Cache-Control', 'maxage=1');
        $response->headers->set('Content-Disposition', $dispositionHeader);

        return $response;
    }
}
