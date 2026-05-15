<?php

ini_set('default_socket_timeout', 600);

class factura2 extends comprobanteGeneral {

    public $detalles; // detalleFactura
    public $guiaRemision; // string
    public $identificacionComprador; // string
    public $importeTotal; // string
    public $infoAdicional; // campoAdicional
    public $moneda; // string
    public $pagos; // pago
    public $propina; // string
    public $razonSocialComprador; // string
    public $tipoIdentificacionComprador; // string
    public $totalConImpuesto; // totalImpuesto
    public $totalDescuento; // string
    public $totalSinImpuestos; // string
    public $totalSubsidio; // string
    public $codDocReemb; // string
    public $totalComprobantesReembolso; // string
    public $totalBaseImponibleReembolso; // string
    public $totalImpuestoReembolso; // string
    public $reembolsos; // reembolsoFactura

}

class proforma2 {

    public $configCorreo;
    public $dirLogo;
    public $dirProformas;
    public $tipoEmision;
    public $razonSocial;
    public $nombreComercial;
    public $ruc;
    public $numero;
    public $dirMatriz;
    public $dirEstablecimiento;
    public $fechaEmision;
    public $razonSocialComprador;
    public $identificacionComprador;
    public $direccionComprador;
    public $subTotal12;
    public $subTotal0;
    public $subTotalSinImpuesto;
    public $iva;
    public $totalDescuento;
    public $importeTotal;
    public $detalles; // detalleProforma
    public $infoAdicional;

}

class detalleProforma2 {

    public $codigo;
    public $descripcion;
    public $cantidad;
    public $precioUnitario;
    public $descuento;
    public $precioTotalSinImpuesto;

}

class liquidacionCompra2 extends comprobanteGeneral {

    public $detalles; // detalleLiquidacionCompra
    public $direccionProveedor; // string
    public $identificacionProveedor; // string
    public $importeTotal; // string
    public $infoAdicional; // campoAdicional
    public $moneda; // string
    public $razonSocialProveedor; // string
    public $tipoIdentificacionProveedor; // string
    public $totalConImpuesto; // totalImpuesto
    public $totalDescuento; // string
    public $totalSinImpuestos; // string
    public $pagos;
    public $codDocReemb; // string
    public $totalComprobantesReembolso; // string
    public $totalBaseImponibleReembolso; // string
    public $totalImpuestoReembolso; // string
    public $reembolsos; // reembolsoLiquidacionCompra

}

class comprobanteGeneral2 {

    public $ambiente; // string
    public $claveAcc; // string
    public $codDoc; // string
    public $configAplicacion; // configAplicacion
    public $configCorreo; // configCorreo
    public $contribuyenteEspecial; // string
    public $dirEstablecimiento; // string
    public $dirMatriz; // string
    public $regimenMicroempresas; // string
    public $agenteRetencion; // string
    public $establecimiento; // string
    public $fechaEmision; // string
    public $nombreComercial; // string
    public $obligadoContabilidad; // string
    public $ptoEmision; // string
    public $razonSocial; // string
    public $ruc; // string
    public $secuencial; // string
    public $tipoDoc; // string
    public $tipoEmision; // string

}

class detalleFactura2 {

    public $cantidad; // string
    public $codigoAuxiliar; // string
    public $codigoPrincipal; // string
    public $descripcion; // string
    public $descuento; // string
    public $precioSinSubsidio; // string
    public $detalleAdicional; // detalleAdicional
    public $impuestos; // impuesto
    public $precioTotalSinImpuesto; // string
    public $precioUnitario; // string

}

class reembolsoFactura2 {

    public $tipoIdentificacionProveedorReembolso;
    public $identificacionProveedorReembolso;
    public $codPaisPagoProveedorReembolso;
    public $tipoProveedorReembolso;
    public $codDocReembolso;
    public $estabDocReembolso;
    public $ptoEmiDocReembolso;
    public $secuencialDocReembolso;
    public $fechaEmisionDocReembolso;
    public $numeroautorizacionDocReemb;
    public $impuestos;

}

class reembolsoLiquidacionCompra2 {

    public $tipoIdentificacionProveedorReembolso;
    public $identificacionProveedorReembolso;
    public $codPaisPagoProveedorReembolso;
    public $tipoProveedorReembolso;
    public $codDocReembolso;
    public $estabDocReembolso;
    public $ptoEmiDocReembolso;
    public $secuencialDocReembolso;
    public $fechaEmisionDocReembolso;
    public $numeroautorizacionDocReemb;
    public $impuestos;

}

class detalleLiquidacionCompra2 {

    public $cantidad; // string
    public $codigoAuxiliar; // string
    public $codigoPrincipal; // string
    public $descripcion; // string
    public $descuento; // string
    public $detalleAdicional; // detalleAdicional
    public $impuestos; // impuesto
    public $precioTotalSinImpuesto; // string
    public $precioUnitario; // string

}

class detalleAdicional2 {

    public $nombre; // string
    public $valor; // string

}

class pago2 {

    public $formaPago; // string
    public $total; // string
    public $plazo; // string
    public $unidadTiempo; // string

}

class impuesto2 {

    public $baseImponible; // string
    public $codigo; // string
    public $codigoPorcentaje; // string
    public $tarifa; // string
    public $valor; // string

}

class campoAdicional2 {

    public $nombre; // string
    public $valor; // string

}

class totalImpuesto2 {

    public $baseImponible; // string
    public $codigo; // string
    public $codigoPorcentaje; // string
    public $descuentoAdicional; // string
    public $tarifa; // string
    public $valor; // string

}

class configAplicacion2 {

    public $dirAutorizados; // string
    public $dirFirma; // string
    public $dirLogo; // string
    public $passFirma; // string

}

class configCorreo2 {

    public $correoAsunto; // string
    public $correoHost; // string
    public $correoPass; // string
    public $correoPort; // string
    public $correoRemitente; // string
    public $sslHabilitado; // boolean
    public $BBC; // string
    public $CC; // string

}

class guiaRemision2 {

    public $destinatarios; // destinatario
    public $dirPartida; // string
    public $fechaFinTransporte; // string
    public $fechaIniTransporte; // string
    public $infoAdicional; // campoAdicional
    public $placa; // string
    public $razonSocialTransportista; // string
    public $rise; // string
    public $rucTransportista; // string
    public $tipoIdentificacionTransportista; // string

}

class destinatario2 {

    public $codDocSustento; // string
    public $codEstabDestino; // string
    public $detalles; // detalleGuiaRemision
    public $dirDestinatario; // string
    public $docAduaneroUnico; // string
    public $fechaEmisionDocSustento; // string
    public $identificacionDestinatario; // string
    public $motivoTraslado; // string
    public $numAutDocSustento; // string
    public $numDocSustento; // string
    public $razonSocialDestinatario; // string
    public $ruta; // string

}

class detalleGuiaRemision2 {

    public $cantidad; // string
    public $codigoAdicional; // string
    public $codigoInterno; // string
    public $descripcion; // string
    public $detallesAdicionales; // detalleAdicional

}

class comprobanteRetencion2 extends comprobanteGeneral {

    public $identificacionSujetoRetenido; // string
    public $impuestos; // impuestoComprobanteRetencion
    public $infoAdicional; // campoAdicional
    public $periodoFiscal; // string
    public $razonSocialSujetoRetenido; // string
    public $tipoIdentificacionSujetoRetenido; // string

}

class impuestoComprobanteRetencion2 {

    public $baseImponible; // string
    public $codDocSustento; // string
    public $codigo; // string
    public $codigoRetencion; // string
    public $fechaEmisionDocSustento; // string
    public $numDocSustento; // string
    public $porcentajeRetener; // string
    public $valorRetenido; // string

}

class notaDebito2 extends comprobanteGeneral {

    public $codDocModificado; // string
    public $fechaEmisionDocSustento; // string
    public $identificacionComprador; // string
    public $impuestos; // impuesto
    public $infoAdicional; // campoAdicional
    public $motivos; // motivo
    public $numDocModificado; // string
    public $razonSocialComprador; // string
    public $rise; // string
    public $tipoIdentificacionComprador; // string
    public $totalSinImpuestos; // string
    public $valorTotal; // string

}

class motivo2 {

    public $razon; // string
    public $valor; // string

}

class notaCredito2 extends comprobanteGeneral {

    public $codDocModificado; // string
    public $detalles; // detalleNotaCredito
    public $fechaEmisionDocSustento; // string
    public $identificacionComprador; // string
    public $infoAdicional; // campoAdicional
    public $moneda; // string
    public $motivo; // string
    public $numDocModificado; // string
    public $razonSocialComprador; // string
    public $rise; // string
    public $tipoIdentificacionComprador; // string
    public $totalConImpuesto; // totalImpuesto
    public $totalSinImpuestos; // string
    public $valorModificacion; // string

}

class detalleNotaCredito2 {

    public $cantidad; // string
    public $codigoAdicional; // string
    public $codigoInterno; // string
    public $descripcion; // string
    public $descuento; // string
    public $detallesAdicionales; // detalleAdicional
    public $impuestos; // impuesto
    public $precioTotalSinImpuesto; // string
    public $precioUnitario; // string

}

class comprobantePendiente2 {

    public $ambiente; // string
    public $codDoc; // string
    public $configAplicacion; // configAplicacion
    public $configCorreo; // configCorreo
    public $establecimiento; // string
    public $fechaEmision; // string
    public $ptoEmision; // string
    public $ruc; // string
    public $secuencial; // string
    public $tipoEmision; // string
    public $clavAcc;
    public $enviarEmail; // string
    public $otrosDestinatarios;

}

class procesarComprobanteLote2 {

    public $comprobanteLote; // comprobanteLote

}

class comprobanteLote2 {

    public $ambiente; // string
    public $claveAcceso; // string
    public $codDoc; // string
    public $comprobantes; // comprobanteGeneral
    public $configAplicacion; // configAplicacion
    public $configCorreo; // configCorreo
    public $establecimiento; // string
    public $fechaEmision; // string
    public $idUnico; // string
    public $ptoEmision; // string
    public $ruc; // string
    public $secuencial; // string
    public $tipoEmision; // string

}

class procesarComprobanteLoteResponse2 {

    public $return; // respuestaComprobanteLote

}

class respuestaComprobanteLote2 {

    public $claveAccesoConsultada; // string
    public $error; // boolean
    public $mensajeGeneral; // mensajeGenerado
    public $respuestas; // respuesta

}

class mensajeGenerado2 {

    public $identificador; // string
    public $informacionAdicional; // string
    public $mensaje; // string
    public $tipo; // string

}

class respuesta2 {

    public $claveAcceso; // string
    public $comprobanteID; // string
    public $estadoComprobante; // string
    public $mensajes; // mensajeGenerado
    public $numeroAutorizacion; // string
    public $fechaAutorizacion;

}

class reenvioEmailParam2 {

    public $configCorreo; // configCorreo
    public $dirDocAutorizados; // string
    public $identificacionComprador; // string
    public $nombreArchivo; // string
    public $otrosDestinatarios; // string

}

class reenviarEmail2 {

    public $reenvioEmailParam; // comprobantePendiente

}

class reenviarEmailResponse2 {

    public $return; // respuesta

}

class procesarComprobantePendiente2 {

    public $comprobantePendiente; // comprobantePendiente

}

class procesarComprobantePendienteResponse2 {

    public $return; // respuesta

}

class procesarComprobante2 {

    public $comprobante; // comprobanteGeneral
    public $envioSRI;

}

class obtenerComprobante {

    public $claveAcceso; // comprobanteGeneral
    public $ambiente;

}

class procesarComprobanteResponse2 {

    public $return; // respuesta

}

class procesarProforma2 {

    public $proforma; // proforma

}

class procesarProformaResponse2 {

    public $return; // respuesta

}

/**
 * ProcesarComprobanteElectronico2 class
 * 
 *  
 * 
 * @author    {author}
 * @copyright {copyright}
 * @package   {package}
 */
class ProcesarComprobanteElectronico2 extends SoapClient {

    private static $classmap = array(
        'factura' => 'factura',
        'proforma' => 'proforma',
        'liquidacionCompra' => 'liquidacionCompra',
        'comprobanteGeneral' => 'comprobanteGeneral',
        'detalleFactura' => 'detalleFactura',
        'detalleProforma' => 'detalleProforma',
        'reembolsoFactura' => 'reembolsoFactura',
        'reembolsoLiquidacionCompra' => 'reembolsoLiquidacionCompra',
        'detalleLiquidacionCompra' => 'detalleLiquidacionCompra',
        'detalleAdicional' => 'detalleAdicional',
        'impuesto' => 'impuesto',
        'pagos' => 'pagos',
        'campoAdicional' => 'campoAdicional',
        'totalImpuesto' => 'totalImpuesto',
        'configAplicacion' => 'configAplicacion',
        'configCorreo' => 'configCorreo',
        'guiaRemision' => 'guiaRemision',
        'destinatario' => 'destinatario',
        'detalleGuiaRemision' => 'detalleGuiaRemision',
        'comprobanteRetencion' => 'comprobanteRetencion',
        'impuestoComprobanteRetencion' => 'impuestoComprobanteRetencion',
        'notaDebito' => 'notaDebito',
        'motivo' => 'motivo',
        'notaCredito' => 'notaCredito',
        'detalleNotaCredito' => 'detalleNotaCredito',
        'comprobantePendiente' => 'comprobantePendiente',
        'procesarComprobanteLote' => 'procesarComprobanteLote',
        'comprobanteLote' => 'comprobanteLote',
        'procesarComprobanteLoteResponse' => 'procesarComprobanteLoteResponse',
        'respuestaComprobanteLote' => 'respuestaComprobanteLote',
        'mensajeGenerado' => 'mensajeGenerado',
        'respuesta' => 'respuesta',
        'procesarComprobantePendiente' => 'procesarComprobantePendiente',
        'procesarComprobantePendienteResponse' => 'procesarComprobantePendienteResponse',
        'procesarComprobante' => 'procesarComprobante',
        'procesarComprobanteResponse' => 'procesarComprobanteResponse',
        'reenvioEmailParam' => 'reenvioEmailParam',
        'reenviarEmail' => 'reenviarEmail',
        'reenviarEmailResponse' => 'reenviarEmailResponse'
    );

    public function ProcesarComprobanteElectronico2($wsdl = "http://localhost:8080/MasterOffline2/ProcesarComprobanteElectronico?wsdl", $options = array('trace' => 1)) {
        foreach (self::$classmap as $key => $value) {
            if (!isset($options['classmap'][$key])) {
                $options['classmap'][$key] = $value;
            }
        }
        parent::__construct($wsdl, $options);
    }

    /**
     *  
     *
     * @param obtenerComprobante $parameters
     * @return obtenerComprobanteResponse
     */
    public function obtenerComprobante(obtenerComprobante $parameters) {
		
        /* $this->__soapCall('obtenerComprobante', array($parameters),       array(
               'uri' => 'http://Servicio/',
               'soapaction' => ''
              )
         );
            echo "REQUEST:\n" . htmlentities($this->__getLastRequest()) . "\n"; die;*/
           return $this->__soapCall('obtenerComprobante', array($parameters), array(
                       'uri' => 'http://Servicio/',
                       'soapaction' => ''
                           )
           ); 
    }


       /**
     *  
     *
     * @param procesarComprobante2 $parameters
     * @return procesarComprobanteResponse
     */
    public function procesarComprobante2(procesarComprobante2 $parameters) {
                
      /*  $this->__soapCall('procesarComprobante', array($parameters),       array(
            'uri' => 'http://Servicio/',
            'soapaction' => ''
           )
      );
         echo "REQUEST:\n" . htmlentities($this->__getLastRequest()) . "\n"; die; */
        return $this->__soapCall('procesarComprobante', array($parameters), array(
                    'uri' => 'http://Servicio/',
                    'soapaction' => ''
                        )
        ); 
    }

    /**
     *  
     *
     * @param procesarXML $parameters
     * @return procesarXMLResponse
     */
    public function procesarProforma(procesarProforma $parameters) {

        /*$this->__soapCall('procesarProforma', array($parameters), array(
                    'uri' => 'http://Servicio/',
                    'soapaction' => ''
                        )
        );

         echo "REQUEST:\n" . htmlentities($this->__getLastRequest()) . "\n"; die; */



        return $this->__soapCall('procesarProforma', array($parameters), array(
                    'uri' => 'http://Servicio/',
                    'soapaction' => ''
                        )
        );
    }

}

?>
