<?php

namespace FactelBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use FactelBundle\Entity\Emisor;
use FactelBundle\Entity\Categoria;
use FactelBundle\Entity\Subcategoria;

class InicioController extends Controller {

    /**
     * @Route("/", name="home")
     */
    public function inicioAction() {
        $em = $this->getDoctrine()->getManager();
        $emisorId = null;
        $idPtoEmision = null;
        $user = $this->get("security.context")->getToken()->getUser();
        if ($this->get("security.context")->isGranted("ROLE_EMISOR")) {
            if ($this->get("security.context")->isGranted("ROLE_EMISOR_ADMIN")) {
                $emisorId = $em->getRepository('FactelBundle:User')->findEmisorId($this->get("security.context")->gettoken()->getuser()->getId());
            } else {
                $idPtoEmision = $em->getRepository('FactelBundle:PtoEmision')->findIdPtoEmisionByUsuario($this->get("security.context")->gettoken()->getuser()->getId());
            }
            if ($emisorId === null && $user && $user->getEmisor()) {
                $emisorId = $user->getEmisor()->getId();
            }
            $emisoractualziar = $em->getRepository('FactelBundle:Emisor')->findById($emisorId);
            $pto = $this->get("security.context")->gettoken()->getuser()->getPtoEmision();
            
            if ($pto && !empty($emisoractualziar) && $emisoractualziar[0]->getDatosAnteriores() == false) {

                $entityCategoria = new Categoria();
                $entityCategoria->setNombre('GENERAL');
                $entityCategoria->setDescripcion('GENERAL');
                $entityCategoria->setEmisor($user->getEmisor());
                $em->persist($entityCategoria);
                $em->flush();


                $entitySubCategoria = new Subcategoria();
                $entitySubCategoria->setNombre('GENERAL');
                $entitySubCategoria->setDescripcion('GENERAL');
                $entitySubCategoria->setEmisor($user->getEmisor());
                $entitySubCategoria->setCategoria($entityCategoria);
                $em->persist($entitySubCategoria);
                $em->flush();

                $estab = $pto->getEstablecimiento();
                
                $productos = $em->getRepository('FactelBundle:Producto')->findProductosEmisorDatosAnteriores($emisorId);
                
                foreach ($productos as $producto) {
                    if($producto->getEstablecimiento() == null){
                        $producto->setEstablecimiento($estab);
                        $producto->setCategoria($entityCategoria);
                        $producto->setSubcategoria($entitySubCategoria);
                        $producto->setBien(0);
                        $em->persist($producto);
                        $em->flush();
                    }
                }
                
                $emisoractualziar[0]->setDatosAnteriores(1);
                $em->persist($emisoractualziar[0]);
                $em->flush();
            }

            $registrados = 0;
            $autorizados = 0;
            $procesandose = 0;
            $noAutorizados = 0;
            $anuladas = 0;


            $facturaRepository = $em->getRepository('FactelBundle:Factura');
            $facturas = $facturaRepository->cantidadFacturasEstados($idPtoEmision, $emisorId);
            $currentYear = intval(date("Y"));
            $previousYear = $currentYear - 1;
            $ventasActual = $facturaRepository->ventaTotal($idPtoEmision, $emisorId, $currentYear);

            $ventaTotalActual = array(0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);
            foreach ($ventasActual as $venta) {
                $ventaTotalActual[intval($venta['mes']) - 1] = floatval($venta['ventaTotal']);
            }

            $ventaAnnoAnterior = $facturaRepository->ventaTotal($idPtoEmision, $emisorId, $previousYear);
 
            $ventaTotalAnnoAnterior = array(0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);
            foreach ($ventaAnnoAnterior as $venta) {
                $ventaTotalAnnoAnterior[intval($venta['mes']) - 1] = floatval($venta['ventaTotal']);
            }
           
            $ventasXDia = $facturaRepository->ventaTotalXDia($idPtoEmision, $emisorId);
            $ventaXDiaTotal = array(0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);
            foreach ($ventasXDia as $venta) {
                $ventaXDiaTotal[intval($venta['dia']) - 1] = floatval($venta['ventaTotal']);
            }

            $currentMonth = intval(date("n"));
            $ventasMesActual = floatval($ventaTotalActual[$currentMonth - 1]);
            $ventasAnioActual = floatval(array_sum($ventaTotalActual));
            $ventasAnioAnterior = floatval(array_sum($ventaTotalAnnoAnterior));
            $ticketPromedio = 0;

            $topClientesMes = $em->createQueryBuilder()
                    ->select("cliente.nombre AS nombreCliente, SUM(factura.valorTotal) AS totalCliente")
                    ->from("FactelBundle:Factura", "factura")
                    ->join("factura.cliente", "cliente")
                    ->join("factura.emisor", "emisor")
                    ->where("YEAR(factura.fechaEmision) = :anno")
                    ->andWhere("MONTH(factura.fechaEmision) = :mes")
                    ->andWhere("factura.estado = :estado")
                    ->setParameter("anno", $currentYear)
                    ->setParameter("mes", $currentMonth)
                    ->setParameter("estado", "AUTORIZADO");

            if (!empty($emisorId)) {
                $topClientesMes->andWhere("emisor.id = :idEmisor")
                        ->setParameter("idEmisor", $emisorId);
            } else if (!empty($idPtoEmision)) {
                $topClientesMes->join("factura.ptoEmision", "ptoEmision")
                        ->andWhere("ptoEmision.id = :idPtoEmision")
                        ->setParameter("idPtoEmision", $idPtoEmision);
            }

            $topClientesMes = $topClientesMes
                    ->groupBy("cliente.id, cliente.nombre")
                    ->orderBy("totalCliente", "DESC")
                    ->setMaxResults(5)
                    ->getQuery()
                    ->getResult();

            $topClientesNombres = array();
            $topClientesTotales = array();
            foreach ($topClientesMes as $cliente) {
                $topClientesNombres[] = $cliente['nombreCliente'];
                $topClientesTotales[] = floatval($cliente['totalCliente']);
            }
            
            foreach ($facturas as $obj) {
                $registrados += intval($obj['cantidad']);
                if ($obj['estado'] == "AUTORIZADO") {
                    $autorizados += intval($obj['cantidad']);
                } else if ($obj['estado'] == "PORCESANDOSE") {
                    $procesandose += intval($obj['cantidad']);
                } else if ($obj['estado'] == "DEVUELTA" || $obj['estado'] == "NO AUTORIZADO") {
                    $noAutorizados += intval($obj['cantidad']);
                }else if ($obj['estado'] == "ANULADA" ) {
                    $anuladas += intval($obj['cantidad']);
                }
            }
            $notaCredito = $em->getRepository('FactelBundle:NotaCredito')->cantidadNotasCreditoEstados($idPtoEmision, $emisorId);
            foreach ($notaCredito as $obj) {
                $registrados += intval($obj['cantidad']);
                if ($obj['estado'] == "AUTORIZADO") {
                    $autorizados += intval($obj['cantidad']);
                } else if ($obj['estado'] == "PORCESANDOSE") {
                    $procesandose += intval($obj['cantidad']);
                } else if ($obj['estado'] == "DEVUELTA" || $obj['estado'] == "NO AUTORIZADO") {
                    $noAutorizados += intval($obj['cantidad']);
                }else if ($obj['estado'] == "ANULADA" ) {
                    $anuladas += intval($obj['cantidad']);
                }
            }

            $notaDebito = $em->getRepository('FactelBundle:NotaDebito')->cantidadNotasDebitoEstados($idPtoEmision, $emisorId);
            foreach ($notaDebito as $obj) {
                $registrados += intval($obj['cantidad']);
                if ($obj['estado'] == "AUTORIZADO") {
                    $autorizados += intval($obj['cantidad']);
                } else if ($obj['estado'] == "PORCESANDOSE") {
                    $procesandose += intval($obj['cantidad']);
                } else if ($obj['estado'] == "DEVUELTA" || $obj['estado'] == "NO AUTORIZADO") {
                    $noAutorizados += intval($obj['cantidad']);
                }else if ($obj['estado'] == "ANULADA" ) {
                    $anuladas += intval($obj['cantidad']);
                }
            }

            $retenciones = $em->getRepository('FactelBundle:Retencion')->cantidadRetencionesEstados($idPtoEmision, $emisorId);
            foreach ($retenciones as $obj) {
                $registrados += intval($obj['cantidad']);
                if ($obj['estado'] == "AUTORIZADO") {
                    $autorizados += intval($obj['cantidad']);
                } else if ($obj['estado'] == "PORCESANDOSE") {
                    $procesandose += intval($obj['cantidad']);
                } else if ($obj['estado'] == "DEVUELTA" || $obj['estado'] == "NO AUTORIZADO") {
                    $noAutorizados += intval($obj['cantidad']);
                }else if ($obj['estado'] == "ANULADA" ) {
                    $anuladas += intval($obj['cantidad']);
                }
            }
            $guias = $em->getRepository('FactelBundle:Guia')->cantidadGuiasEstados($idPtoEmision, $emisorId);
            foreach ($guias as $obj) {
                $registrados += intval($obj['cantidad']);
                if ($obj['estado'] == "AUTORIZADO") {
                    $autorizados += intval($obj['cantidad']);
                } else if ($obj['estado'] == "PORCESANDOSE") {
                    $procesandose += intval($obj['cantidad']);
                } else if ($obj['estado'] == "DEVUELTA" || $obj['estado'] == "NO AUTORIZADO") {
                    $noAutorizados += intval($obj['cantidad']);
                }else if ($obj['estado'] == "ANULADA" ) {
                    $anuladas += intval($obj['cantidad']);
                }
            }
            $liquidaciones = $em->getRepository('FactelBundle:LiquidacionCompra')->cantidadLiquidacionesEstados($idPtoEmision, $emisorId);
            foreach ($liquidaciones as $obj) {
                $registrados += intval($obj['cantidad']);
                if ($obj['estado'] == "AUTORIZADO") {
                    $autorizados += intval($obj['cantidad']);
                } else if ($obj['estado'] == "PORCESANDOSE") {
                    $procesandose += intval($obj['cantidad']);
                } else if ($obj['estado'] == "DEVUELTA" || $obj['estado'] == "NO AUTORIZADO") {
                    $noAutorizados += intval($obj['cantidad']);
                }else if ($obj['estado'] == "ANULADA" ) {
                    $anuladas += intval($obj['cantidad']);
                }
            }

            $cantidadAutorizadas = max(1, intval($autorizados));
            $ticketPromedio = $ventasAnioActual / $cantidadAutorizadas;
            
            return $this->render("FactelBundle:Inicio:inicio.html.twig", array(
                        'registrados' => $registrados,
                        'autorizados' => $autorizados,
                        'procesandose' => $procesandose,
                        'noAutorizados' => $noAutorizados,
                        'anuladas' => $anuladas,
                        'currentYear' => $currentYear,
                        'previousYear' => $previousYear,
                        'ventasMesActual' => number_format($ventasMesActual, 2, '.', ''),
                        'ventasAnioActual' => number_format($ventasAnioActual, 2, '.', ''),
                        'ventasAnioAnterior' => number_format($ventasAnioAnterior, 2, '.', ''),
                        'ticketPromedio' => number_format($ticketPromedio, 2, '.', ''),
                        'ventaTotalActual' => implode(",", $ventaTotalActual),
                        'ventaTotalAnnoAnterior' => implode(",", $ventaTotalAnnoAnterior),
                        'ventaXDiaTotal' =>implode(",", $ventaXDiaTotal),
                        'topClientesNombres' => json_encode($topClientesNombres),
                        'topClientesTotales' => json_encode($topClientesTotales)
            ));
        } else {
            return $this->render("FactelBundle:Inicio:inicio.html.twig", array()
            );
        }
    }

}
