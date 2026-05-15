-- Limpia datos operativos (facturas, compras, inventario, proformas, ND/NC, retenciones, guías, liquidaciones)
-- en la BD `facturacion` sobre MySQL Linux (nombres de tablas con mayúsculas como en Doctrine por defecto).
--
-- CONSERVA: User, Emisor, Establecimiento, PtoEmision, Cliente, Producto, Proveedores, ImpuestoIVA, Categoria, Subcategoria, Plan, Role, FormaPago, Transportador, Cajas, tipo_movimiento, etc.
--
-- Ejecutar como root MySQL, por ejemplo:
--   mysql -u root facturacion < truncate_operational_facturacion.sql

USE facturacion;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Movimientos de inventario / costos (dependen de Producto y documentos)
TRUNCATE TABLE kardex;

-- Carga masiva XML / errores
TRUNCATE TABLE CargaError;
TRUNCATE TABLE CargaArchivo;

-- Impuestos por línea de detalle (FacturaHasProducto, ProformaHasProducto, LiquidacionCompraHasProducto, NotaCreditoHasProducto, NotaDebito)
TRUNCATE TABLE Impuesto;

-- Detalles adicionales por línea
TRUNCATE TABLE DetalleAdicional;

-- Campos y mensajes ligados a comprobantes
TRUNCATE TABLE CampoAdicional;
TRUNCATE TABLE Mensaje;
TRUNCATE TABLE Motivo;

-- Pagos de facturas y compras
TRUNCATE TABLE PagosFactura;
TRUNCATE TABLE PagosTotalesFactura;
TRUNCATE TABLE PagosCompra;
TRUNCATE TABLE PagosTotalesCompra;

-- Retenciones: detalle de impuestos
TRUNCATE TABLE ImpuestoComprobanteRetencion;

-- Guías (pueden referenciar Factura)
TRUNCATE TABLE GuiaHasProducto;
TRUNCATE TABLE Guia;

-- Facturas
TRUNCATE TABLE FacturaHasProducto;
TRUNCATE TABLE FacturaReembolso;
TRUNCATE TABLE Factura;

TRUNCATE TABLE Retencion;

-- Notas de crédito / débito
TRUNCATE TABLE NotaCreditoHasProducto;
TRUNCATE TABLE NotaCredito;
TRUNCATE TABLE NotaDebito;

-- Proformas
TRUNCATE TABLE ProformaHasProducto;
TRUNCATE TABLE Proforma;

-- Liquidaciones de compra
TRUNCATE TABLE LiquidacionCompraHasProducto;
TRUNCATE TABLE LiquidacionCompraReembolso;
TRUNCATE TABLE LiquidacionCompra;

-- Compras registradas
TRUNCATE TABLE DetalleCompra;
TRUNCATE TABLE Compra;

-- Inventario físico (entradas / salidas)
TRUNCATE TABLE DetalleEntradaCompra;
TRUNCATE TABLE EntradaCompra;
TRUNCATE TABLE DetalleSalidaCompra;
TRUNCATE TABLE SalidaCompra;

SET FOREIGN_KEY_CHECKS = 1;

SELECT 'truncate_operational_facturacion_done' AS status;
