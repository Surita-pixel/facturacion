<?php

namespace FactelBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use JMS\SecurityExtraBundle\Annotation\Secure;
use Symfony\Component\HttpFoundation\Response;

require_once 'reader.php';

/**
 * Producto controller.
 *
 * @Route("/ats")
 */
class AtsController extends Controller
{

    /**
     * Lists all Producto entities.
     *
     * @Route("/", name="ats")
     * @Method("GET")
     * @Secure(roles="ROLE_EMISOR_ADMIN")
     * @Template()
     */
    public function indexAction()
    {
        return array();
    }

    /**
     * Lists all Cliente entities.
     *
     * @Route("/atsAction", defaults={"_format"="xml"}, name="ats_action")
     * @Secure(roles="ROLE_EMISOR")
     * @Method("POST")
     */
    public function atsAction(Request $request)
    {
        // tipo de declaracion mensual - bimestral

        $declaracion = $request->request->get("declaracion");
        $mes = "";
        $ano = "";

        if ($declaracion == "mensual") {
            $mes = $request->request->get("mes");
            $ano = substr($mes, 0, 4);
            $mes = substr($mes, 5);

            $fechaInicio = $ano . '-' . $mes . '-01';

            // Calcular el ultimo dia del mes
            $input = $fechaInicio . ' + 1 month - 1 day';
            $date = strtotime($input);
            $fechaFin = date('Y-m-d', $date);
        } else {
            $ano = $request->request->get("anual");

            if ($request->request->get("semestre") === '1') {
                $fechaInicio = $ano . '-01-01';
                $fechaFin = $ano . '-06-30';
                $mes = '06';
            } else {
                $fechaInicio = $ano . '-07-01';
                $fechaFin = $ano . '-12-31';
                $mes = '12';
            }
        }

        $user = $this->get("security.context")->getToken()->getUser();

        $domtree = new \DOMDocument('1.0', 'UTF-8');

        /* create the root element of the xml tree */
        $xmlRoot = $domtree->createElement("iva");
        /* append it to the document created */
        $domtree->appendChild($xmlRoot);

        //Informante/---------------
        $emisor = $user->getEmisor();
        $this->createElement($xmlRoot, $domtree, "TipoIDInformante", "R");
        $this->createElement($xmlRoot, $domtree, "IdInformante", $emisor->getRuc());
        $this->createElement($xmlRoot, $domtree, "razonSocial", $emisor->getRazonSocial());
        $this->createElement($xmlRoot, $domtree, "Anio", $ano);
        $this->createElement($xmlRoot, $domtree, "Mes", $mes);

        if ($declaracion === "semestral") {
            $this->createElement($xmlRoot, $domtree, "regimenMicroempresa", "SI");
        }

        $this->createElement($xmlRoot, $domtree, "numEstabRuc", "001");

        $em = $this->getDoctrine()->getManager();
        $soloAutorizadas = true;

        // Falta restringir que sean solo autorizados
        $entities = $em->getRepository('FactelBundle:Factura')->findFacturasAts($fechaInicio, $fechaFin, $emisor->getId(), $soloAutorizadas);
        $entitiesnc = $em->getRepository('FactelBundle:NotaCredito')->findNotasCreditoAts($fechaInicio, $fechaFin, $emisor->getId(), $soloAutorizadas);
        $sum = 0;

        foreach ($entities as $entity) {
            $sum += $entity["baseImpGrav"] + $entity["baseImponible"];
        }

        foreach ($entitiesnc as $entity) {
            $sum -= $entity["baseImpGrav"] + $entity["baseImponible"];
        }

        $this->createElement($xmlRoot, $domtree, "totalVentas", $sum);
        $this->createElement($xmlRoot, $domtree, "codigoOperativo", "IVA");

        // Falta restringir que sean solo autorizados
        $entitiesCompras = $em->getRepository('FactelBundle:Compra')->findComprasATS($fechaInicio, $fechaFin, $emisor->getId(), $soloAutorizadas);

        $compras = $domtree->createElement('compras');
        $xmlRoot->appendChild($compras);

        $this->paraCompras($compras, $domtree, $entitiesCompras);

        if (count($entities) > 0 || count($entitiesnc) > 0) {

            $ventas = $domtree->createElement('ventas');
            $xmlRoot->appendChild($ventas);

            // Facturas
            $this->paraVentas($ventas, $domtree, $entities, '18');
            // Notas de Credito
            $this->paraVentas($ventas, $domtree, $entitiesnc, '04');

            // Ventas establecimiento
            $ventasEstablecimiento = $domtree->createElement('ventasEstablecimiento');
            $xmlRoot->appendChild($ventasEstablecimiento);

            $ventaEst = $domtree->createElement('ventaEst');
            $ventasEstablecimiento->appendChild($ventaEst);

            $this->createElement($ventaEst, $domtree, "codEstab", "001");
            $this->createElement($ventaEst, $domtree, "ventasEstab", $sum);
            $this->createElement($ventaEst, $domtree, "ivaComp", "0");
        }

        $response = new Response();
        $response->headers->set('Content-Type', 'text/xml');
        $response->headers->set('Content-Disposition', 'attachment; filename="ATS-' . $ano . '-' . $mes . '.xml"');
        $response->headers->set('Pragma', "no-cache");
        $response->headers->set('Expires', "0");
        $response->headers->set('Content-Transfer-Encoding', "quoted-printable");
        $response->sendHeaders();
        $response->setContent($domtree->saveXML());
        return $response;
    }

    private function paraCompras(\DOMElement $compras, \DOMDocument $doc, $facturas)
    {
        foreach ($facturas as $factura) {
            $detalleCompras = $doc->createElement('detalleCompras');
            $compras->appendChild($detalleCompras);

            // Ver la siguiente linea
            $this->createElement($detalleCompras, $doc, "codSustento", $factura->getSubTotalIva12() > 0 ? '06' : '01');
            $this->createElement($detalleCompras, $doc, "tpIdProv", strlen($factura->getIdentificacionProveedor()) === 13 ? '01' : '02');
            $this->createElement($detalleCompras, $doc, "idProv", $factura->getIdentificacionProveedor());
            $this->createElement($detalleCompras, $doc, "tipoComprobante", "01"); //Factura
            $this->createElement($detalleCompras, $doc, "tipoProv", substr($factura->getIdentificacionProveedor(), 2, 1) === '6' || substr($factura->getIdentificacionProveedor(), 2, 1) === '9' ? '02' : '01');
            $this->createElement($detalleCompras, $doc, "denoProv", $this->removeOtherCharacter($factura->getRazonSocialProveedor()));
            $this->createElement($detalleCompras, $doc, "parteRel", "NO");
            $this->createElement($detalleCompras, $doc, "fechaRegistro", $factura->getFechaEmision()->format("d/m/Y"));
            $this->createElement($detalleCompras, $doc, "establecimiento", substr($factura->getNumeroFactura(), 0, 3));
            $this->createElement($detalleCompras, $doc, "puntoEmision", substr($factura->getNumeroFactura(), 4, 3));
            $this->createElement($detalleCompras, $doc, "secuencial", substr($factura->getNumeroFactura(), 8, 9));
            $this->createElement($detalleCompras, $doc, "fechaEmision", $factura->getFechaEmision()->format("d/m/Y"));
            $this->createElement($detalleCompras, $doc, "autorizacion", $factura->getNumeroAutorizacion());
            $this->createElement($detalleCompras, $doc, "baseNoGraIva", '0');
            $this->createElement($detalleCompras, $doc, "baseImponible", $factura->getSubTotalIva0());
            $this->createElement($detalleCompras, $doc, "baseImpGrav", $factura->getSubTotalIva12());
            $this->createElement($detalleCompras, $doc, "baseImpExe", "0");
            $this->createElement($detalleCompras, $doc, "montoIce", $factura->getValorICE());
            $this->createElement($detalleCompras, $doc, "montoIva", $factura->getIva12());
            $this->createElement($detalleCompras, $doc, "valRetBien10", "0");
            $this->createElement($detalleCompras, $doc, "valRetServ20", "0");
            $this->createElement($detalleCompras, $doc, "valorRetBienes", "0");
            $this->createElement($detalleCompras, $doc, "valRetServ50", "0");
            $this->createElement($detalleCompras, $doc, "valorRetServicios", "0");
            $this->createElement($detalleCompras, $doc, "valRetServ100", "0");
            $this->createElement($detalleCompras, $doc, "valorRetencionNc", "0");
            $this->createElement($detalleCompras, $doc, "totbasesImpReemb", "0");

            $pagoExterior = $doc->createElement('pagoExterior');
            $detalleCompras->appendChild($pagoExterior);
            $this->createElement($pagoExterior, $doc, "pagoLocExt", "01");
            $this->createElement($pagoExterior, $doc, "paisEfecPago", "NA");
            $this->createElement($pagoExterior, $doc, "aplicConvDobTrib", "NA");
            $this->createElement($pagoExterior, $doc, "pagExtSujRetNorLeg", "NA");

            $formasDePago = $doc->createElement('formasDePago');
            $detalleCompras->appendChild($formasDePago);
            $this->createElement($formasDePago, $doc, "formaPago", ($factura->getSubTotalIva0() + $factura->getSubTotalIva12()) > 999.99 ? '20' : '01');
        }
    }

    private function removeOtherCharacter($deno)
    {
        $permit = array("á", "é", "í", "ó", "ú", "ñ", "&", ".");
        $replace = array("a", "e", "i", "o", "u", "n", "y", "");
        $deno = str_replace($permit, $replace, $deno);

        $permit = array("Á", "É", "Í", "Ó", "Ú", "Ñ", "&", "");
        $deno = str_replace($permit, $replace, $deno);

        $deno = strtoupper($deno);

        $count  = strlen($deno);
        $newc = str_split($deno);

        for ($i = 0; $i < $count; $i++) {
            if (($newc[$i] < 'A' || $newc[$i] > 'Z') && $newc[$i] != ' ') {
                $deno = str_replace($newc[$i], '', $deno);
            }
        }

        return $deno;
    }

    private function paraVentas(\DOMElement $ventas, \DOMDocument $doc, $facturas, $tipoComprobante)
    {
        foreach ($facturas as $factura) {
            $detalleVentas = $doc->createElement('detalleVentas');
            $ventas->appendChild($detalleVentas);

            $this->createElement($detalleVentas, $doc, "tpIdCliente", $factura["tipoIdentificacion"]);
            $this->createElement($detalleVentas, $doc, "idCliente", $factura["identificacion"]);
            if ($factura["tipoIdentificacion"] !== "07") {
                $this->createElement($detalleVentas, $doc, "parteRelVtas", "NO");
            }
            if ($factura["tipoIdentificacion"] === "06") {
                $this->createElement($detalleVentas, $doc, "tipoCliente", "01");
                $this->createElement($detalleVentas, $doc, "denoCli", "PERSONA EXTRANJERAs");
            }
            $this->createElement($detalleVentas, $doc, "tipoComprobante", $tipoComprobante); // 18 solo son facturas
            $this->createElement($detalleVentas, $doc, "tipoEmision", "F"); // Solo son Electronicas
            $this->createElement($detalleVentas, $doc, "numeroComprobantes", $factura["numeroComprobantes"]);
            $this->createElement($detalleVentas, $doc, "baseNoGraIva", $factura["baseNoGraIva"]);
            $this->createElement($detalleVentas, $doc, "baseImponible", $factura["baseImponible"]);
            $this->createElement($detalleVentas, $doc, "baseImpGrav", $factura["baseImpGrav"]);
            $this->createElement($detalleVentas, $doc, "montoIva", $factura["montoIva"]);
            $this->createElement($detalleVentas, $doc, "montoIce", $factura["montoIce"]);
            $this->createElement($detalleVentas, $doc, "valorRetIva", "0.00");
            $this->createElement($detalleVentas, $doc, "valorRetRenta", "0.00");

            if ($tipoComprobante !== '04') {

                $xmlElement = $doc->createElement('formasDePago');
                $detalleVentas->appendChild($xmlElement);

                $this->createElement($xmlElement, $doc, "formaPago", "01");
            }
        }
    }

    private function createElement(\DOMElement $element, \DOMDocument $doc, string $name, string $value)
    {
        $xmlElement = $doc->createElement($name, $value);
        $element->appendChild($xmlElement);
    }
}
