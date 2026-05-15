-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         10.1.37-MariaDB - mariadb.org binary distribution
-- SO del servidor:              Win32
-- HeidiSQL Versión:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Volcando estructura para tabla facturacode.arqueocaja
CREATE TABLE IF NOT EXISTS `arqueocaja` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `horaapertura` timestamp NULL DEFAULT NULL,
  `horacierre` timestamp NULL DEFAULT NULL,
  `montoinicial` decimal(10,2) NOT NULL DEFAULT '0.00',
  `ingresos` decimal(10,2) DEFAULT '0.00',
  `egresos` decimal(10,2) DEFAULT '0.00',
  `estimadocaja` decimal(10,2) DEFAULT '0.00',
  `efectivodisponible` decimal(10,2) DEFAULT '0.00',
  `diferencia` decimal(10,2) DEFAULT '0.00',
  `comentario` text COLLATE utf8_unicode_ci,
  `caja_id` int(11) NOT NULL,
  `emisor_id` int(11) NOT NULL,
  `estado` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;

-- Volcando datos para la tabla facturacode.arqueocaja: ~13 rows (aproximadamente)
INSERT INTO `arqueocaja` (`id`, `horaapertura`, `horacierre`, `montoinicial`, `ingresos`, `egresos`, `estimadocaja`, `efectivodisponible`, `diferencia`, `comentario`, `caja_id`, `emisor_id`, `estado`, `createdAt`, `updatedAt`, `createdBy_id`, `updatedBy_id`, `deletedBy_id`) VALUES
	(7, '2024-09-28 15:47:12', '2024-09-28 15:52:32', 100.00, 0.00, 0.00, 100.00, 150.00, 50.00, 'Pago Domicilio', 3, 2, 'CERRADO', '2024-09-28 17:47:13', '2024-09-28 17:52:32', 2, 2, NULL),
	(8, '2024-10-03 10:37:03', '2024-10-24 08:37:04', 20000.00, 16.15, 0.00, 20016.15, 15.00, 20001.15, '', 3, 2, 'CERRADO', '2024-10-03 12:37:04', '2024-10-24 10:37:04', 2, 2, NULL),
	(9, '2024-10-24 08:37:42', '2024-11-01 11:59:28', 100.00, 3926.20, 0.00, 4026.20, 200.00, 3826.20, 'Test', 3, 2, 'CERRADO', '2024-10-24 10:37:43', '2024-11-01 12:59:28', 2, 2, NULL),
	(10, '2024-11-01 11:59:43', '2024-11-01 12:00:25', 200.00, 100.00, 0.00, 300.00, 200.00, 100.00, 'Test', 3, 2, 'CERRADO', '2024-11-01 12:59:44', '2024-11-01 13:00:25', 2, 2, NULL),
	(11, '2024-11-01 12:01:36', '2024-12-06 11:21:01', 20000.00, 110.65, 0.00, 20110.65, 300000.00, 279889.35, '', 3, 2, 'CERRADO', '2024-11-01 13:01:37', '2024-12-06 06:21:01', 2, 2, NULL),
	(12, '2024-12-06 11:14:44', '2025-03-18 22:21:03', 200.00, 1.15, 0.00, 201.15, 2000.00, 1798.85, '112', 4, 2, 'CERRADO', '2024-12-06 06:14:46', '2025-03-18 17:21:03', 33, 2, NULL),
	(13, '2025-03-18 22:21:57', '2025-04-22 15:12:51', 50000.00, 2637.31, 0.00, 52637.31, 0.00, 52637.31, '', 3, 2, 'CERRADO', '2025-03-18 17:21:59', '2025-04-22 17:12:51', 2, 2, NULL),
	(14, '2025-04-22 15:13:13', '2025-04-22 15:20:49', 100.00, 0.00, 0.00, 100.00, 100.00, 0.00, '', 3, 2, 'CERRADO', '2025-04-22 17:13:16', '2025-04-22 17:20:49', 2, 2, NULL),
	(15, '2025-04-22 15:21:38', '2025-06-13 19:46:07', 200.00, 4159.14, 0.00, 4359.14, 4359.14, 0.00, '', 3, 2, 'CERRADO', '2025-04-22 17:21:41', '2025-06-13 21:46:07', 2, 2, NULL),
	(16, '2025-06-13 19:46:50', '2025-06-14 08:53:07', 10.00, 14.19, 0.00, 24.19, 25.00, 0.81, '', 3, 2, 'CERRADO', '2025-06-13 21:46:52', '2025-06-14 10:53:07', 2, 2, NULL),
	(17, '2025-07-04 09:23:37', '2025-09-19 09:24:00', 0.00, 34.45, 0.00, 34.45, 20.00, 14.45, '', 3, 2, 'CERRADO', '2025-07-04 11:23:37', '2025-09-19 11:24:00', 2, 2, NULL),
	(18, '2025-09-19 09:42:13', '2025-12-01 22:50:18', 1000000.00, 1189.80, 0.00, 1001189.80, 0.00, 0.00, '', 3, 2, 'CERRADO', '2025-09-19 11:42:16', '2025-12-01 17:50:18', 2, 2, NULL),
	(19, '2026-05-09 08:04:35', '2026-05-09 08:10:36', 1000.00, 1.15, 0.00, 1001.15, 0.00, 0.00, '', 3, 2, 'CERRADO', '2026-05-09 03:04:47', '2026-05-09 03:10:36', 2, 2, NULL);

-- Volcando estructura para tabla facturacode.cajas
CREATE TABLE IF NOT EXISTS `cajas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `emisor_id` int(11) NOT NULL,
  `establecimiento_id` int(11) DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `numero` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;

-- Volcando datos para la tabla facturacode.cajas: ~1 rows (aproximadamente)
INSERT INTO `cajas` (`id`, `user_id`, `emisor_id`, `establecimiento_id`, `nombre`, `numero`, `createdAt`, `updatedAt`, `createdBy_id`, `updatedBy_id`, `deletedBy_id`) VALUES
	(3, 2, 2, NULL, 'Caja 1', '001', '2024-09-28 17:46:52', '2024-09-28 17:46:52', 2, 2, NULL);

-- Volcando estructura para tabla facturacode.campoadicional
CREATE TABLE IF NOT EXISTS `campoadicional` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `liquidacioncompra_id` int(11) DEFAULT NULL,
  `nombre` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `valor` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `Factura_id` int(11) DEFAULT NULL,
  `Proforma_id` int(11) DEFAULT NULL,
  `NotaCredito_id` int(11) DEFAULT NULL,
  `NotaDebito_id` int(11) DEFAULT NULL,
  `Retencion_id` int(11) DEFAULT NULL,
  `Guia_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_D7FF66CFBF127A8F` (`Factura_id`),
  KEY `IDX_D7FF66CF34F7715A` (`Proforma_id`),
  KEY `IDX_D7FF66CFD38C3A07` (`liquidacioncompra_id`),
  KEY `IDX_D7FF66CF51CA559D` (`NotaCredito_id`),
  KEY `IDX_D7FF66CFBCB7242D` (`NotaDebito_id`),
  KEY `IDX_D7FF66CF6A1F1F62` (`Retencion_id`),
  KEY `IDX_D7FF66CFC9979183` (`Guia_id`),
  CONSTRAINT `FK_D7FF66CF34F7715A` FOREIGN KEY (`Proforma_id`) REFERENCES `proforma` (`id`),
  CONSTRAINT `FK_D7FF66CF51CA559D` FOREIGN KEY (`NotaCredito_id`) REFERENCES `notacredito` (`id`),
  CONSTRAINT `FK_D7FF66CF6A1F1F62` FOREIGN KEY (`Retencion_id`) REFERENCES `retencion` (`id`),
  CONSTRAINT `FK_D7FF66CFBCB7242D` FOREIGN KEY (`NotaDebito_id`) REFERENCES `notadebito` (`id`),
  CONSTRAINT `FK_D7FF66CFBF127A8F` FOREIGN KEY (`Factura_id`) REFERENCES `factura` (`id`),
  CONSTRAINT `FK_D7FF66CFC9979183` FOREIGN KEY (`Guia_id`) REFERENCES `guia` (`id`),
  CONSTRAINT `FK_D7FF66CFD38C3A07` FOREIGN KEY (`liquidacioncompra_id`) REFERENCES `liquidacioncompra` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=185 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.campoadicional: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.cargaarchivo
CREATE TABLE IF NOT EXISTS `cargaarchivo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `dirArchivo` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `estado` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `procesoAutomatico` tinyint(1) DEFAULT NULL,
  `inicioProcesamiento` datetime DEFAULT NULL,
  `finProcesamiento` datetime DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_1C75A11A6BDF87DF` (`emisor_id`),
  KEY `IDX_1C75A11A3174800F` (`createdBy_id`),
  KEY `IDX_1C75A11A65FF1AEC` (`updatedBy_id`),
  KEY `IDX_1C75A11A63D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_1C75A11A3174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_1C75A11A63D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_1C75A11A65FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_1C75A11A6BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.cargaarchivo: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.cargaerror
CREATE TABLE IF NOT EXISTS `cargaerror` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `carga_archivo_id` int(11) NOT NULL,
  `message` varchar(400) COLLATE utf8_unicode_ci DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_E4ED1D2382A6DF0D` (`carga_archivo_id`),
  KEY `IDX_E4ED1D233174800F` (`createdBy_id`),
  KEY `IDX_E4ED1D2365FF1AEC` (`updatedBy_id`),
  KEY `IDX_E4ED1D2363D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_E4ED1D233174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_E4ED1D2363D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_E4ED1D2365FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_E4ED1D2382A6DF0D` FOREIGN KEY (`carga_archivo_id`) REFERENCES `cargaarchivo` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.cargaerror: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.categoria
CREATE TABLE IF NOT EXISTS `categoria` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) DEFAULT NULL,
  `descripcion` varchar(50) DEFAULT NULL,
  `emisor_id` int(11) DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  `createdAt` date DEFAULT NULL,
  `updatedAt` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla facturacode.categoria: ~2 rows (aproximadamente)
INSERT INTO `categoria` (`id`, `nombre`, `descripcion`, `emisor_id`, `createdBy_id`, `updatedBy_id`, `deletedBy_id`, `createdAt`, `updatedAt`) VALUES
	(1, 'Categoria prueba', 'Categoria prueba', 2, 2, 2, NULL, '2024-04-02', '2024-04-02'),
	(2, 'gasolina', 'subido desde excel', 2, 2, 2, NULL, '2025-03-24', '2025-03-24');

-- Volcando estructura para tabla facturacode.cliente
CREATE TABLE IF NOT EXISTS `cliente` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `nombre` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tipoIdentificacion` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `identificacion` varchar(25) COLLATE utf8_unicode_ci NOT NULL,
  `direccion` longtext COLLATE utf8_unicode_ci,
  `celular` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `correoElectronico` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_3BA1A2B96BDF87DF` (`emisor_id`),
  KEY `IDX_3BA1A2B93174800F` (`createdBy_id`),
  KEY `IDX_3BA1A2B965FF1AEC` (`updatedBy_id`),
  KEY `IDX_3BA1A2B963D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_3BA1A2B93174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_3BA1A2B963D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_3BA1A2B965FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_3BA1A2B96BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.cliente: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.compra
CREATE TABLE IF NOT EXISTS `compra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `establecimiento_id` int(11) NOT NULL,
  `proveedores_id` int(11) NOT NULL,
  `claveAcceso` varchar(49) COLLATE utf8_unicode_ci NOT NULL,
  `numeroAutorizacion` varchar(49) COLLATE utf8_unicode_ci DEFAULT NULL,
  `formaPago` varchar(4) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fechaAutorizacion` datetime DEFAULT NULL,
  `fechavence` datetime DEFAULT NULL,
  `numeroFactura` varchar(40) COLLATE utf8_unicode_ci NOT NULL,
  `fechaEmision` date NOT NULL,
  `razonSocialProveedor` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `nombreComercialProveedor` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `identificacionProveedor` varchar(25) COLLATE utf8_unicode_ci NOT NULL,
  `direccionMatrizProveedor` longtext COLLATE utf8_unicode_ci NOT NULL,
  `direccionEstabProveedor` longtext COLLATE utf8_unicode_ci,
  `tipopagocompra` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `subtotaljson` longtext COLLATE utf8_unicode_ci,
  `ivajson` longtext COLLATE utf8_unicode_ci,
  `totalSinImpuestos` decimal(10,2) NOT NULL,
  `totalDescuento` decimal(10,2) NOT NULL,
  `valorICE` decimal(10,2) NOT NULL,
  `subTotalIva0` decimal(10,2) NOT NULL,
  `subTotalIva12` decimal(10,2) NOT NULL,
  `iva12` decimal(10,2) NOT NULL,
  `propina` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  `retencionCreadaId` int(11) DEFAULT NULL,
  `facturaFisica` tinyint(1) DEFAULT NULL,
  `tarifacompra` decimal(10,2) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `IDX_996D34C96BDF87DF` (`emisor_id`) USING BTREE,
  KEY `IDX_996D34C971B61351` (`establecimiento_id`) USING BTREE,
  KEY `IDX_996D34C93174800F` (`createdBy_id`) USING BTREE,
  KEY `IDX_996D34C965FF1AEC` (`updatedBy_id`) USING BTREE,
  KEY `IDX_996D34C963D8C20E` (`deletedBy_id`) USING BTREE,
  CONSTRAINT `FK_996D34C93174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_996D34C963D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_996D34C965FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_996D34C96BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`),
  CONSTRAINT `FK_996D34C971B61351` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimiento` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.compra: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.detalleadicional
CREATE TABLE IF NOT EXISTS `detalleadicional` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `valor` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `facturaHasProducto_id` int(11) DEFAULT NULL,
  `notaCreditoHasProducto_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_87797196CE7FF8C7` (`facturaHasProducto_id`),
  KEY `IDX_8779719698D062E6` (`notaCreditoHasProducto_id`),
  CONSTRAINT `FK_8779719698D062E6` FOREIGN KEY (`notaCreditoHasProducto_id`) REFERENCES `notacreditohasproducto` (`id`),
  CONSTRAINT `FK_87797196CE7FF8C7` FOREIGN KEY (`facturaHasProducto_id`) REFERENCES `facturahasproducto` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=155 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.detalleadicional: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.detallecompra
CREATE TABLE IF NOT EXISTS `detallecompra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `compra_id` int(11) NOT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `codigoimpuesto` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `nombre` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `codigoProducto` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `precioUnitario` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) NOT NULL,
  `subTotal` decimal(10,2) NOT NULL,
  `iva12` decimal(10,2) NOT NULL,
  `ice` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `IDX_7E5DD9F4F2E704D7` (`compra_id`) USING BTREE,
  CONSTRAINT `FK_7E5DD9F4F2E704D7` FOREIGN KEY (`compra_id`) REFERENCES `compra` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=169 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.detallecompra: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.detalleentradacompra
CREATE TABLE IF NOT EXISTS `detalleentradacompra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entradacompra_id` int(11) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `nombre` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `codigoProducto` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `precioUnitario` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) NOT NULL,
  `subTotal` decimal(10,2) NOT NULL,
  `iva12` decimal(10,2) NOT NULL,
  `ice` decimal(10,2) NOT NULL,
  `costoUnitario` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `entradacompra_id` (`entradacompra_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.detalleentradacompra: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.detallesalidacompra
CREATE TABLE IF NOT EXISTS `detallesalidacompra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `salidacompra_id` int(11) NOT NULL,
  `establecimiento_id` int(11) DEFAULT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `nombre` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `codigoProducto` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `precioUnitario` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) NOT NULL,
  `subTotal` decimal(10,2) NOT NULL,
  `iva12` decimal(10,2) NOT NULL,
  `ice` decimal(10,2) NOT NULL,
  `costoUnitario` decimal(10,2) DEFAULT '0.00',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `salidacompra_id` (`salidacompra_id`) USING BTREE,
  CONSTRAINT `DetalleSalidaCompra_ibfk_1` FOREIGN KEY (`salidacompra_id`) REFERENCES `salidacompra` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.detallesalidacompra: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.emisor
CREATE TABLE IF NOT EXISTS `emisor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `plan_id` int(11) DEFAULT NULL,
  `ruc` varchar(13) COLLATE utf8_unicode_ci NOT NULL,
  `ambiente` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
  `tipoEmision` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
  `razonSocial` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `nombreComercial` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  `direccionMatriz` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `contribuyenteEspecial` varchar(13) COLLATE utf8_unicode_ci DEFAULT NULL,
  `obligadoContabilidad` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `dirLogo` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `dirFirma` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `dirDocAutorizados` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `passFirma` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `servidorCorreo` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `correoRemitente` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `passCorreo` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tipoContribuyente` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `puerto` int(11) NOT NULL,
  `SSLHabilitado` tinyint(1) DEFAULT NULL,
  `artesanocalificado` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `numeroartesanocalificado` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) DEFAULT NULL,
  `datos_anteriores` tinyint(1) DEFAULT '0',
  `cantComprobante` int(11) NOT NULL,
  `fechaInicio` date DEFAULT NULL,
  `fechaFin` date DEFAULT NULL,
  `cantidadFactura` int(11) DEFAULT NULL,
  `regimenMicroempresa` tinyint(1) DEFAULT NULL,
  `resolucionAgenteRetencion` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_C3028078E899029B` (`plan_id`),
  KEY `IDX_C30280783174800F` (`createdBy_id`),
  KEY `IDX_C302807865FF1AEC` (`updatedBy_id`),
  KEY `IDX_C302807863D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_C30280783174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_C302807863D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_C302807865FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_C3028078E899029B` FOREIGN KEY (`plan_id`) REFERENCES `plan` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.emisor: ~2 rows (aproximadamente)
INSERT INTO `emisor` (`id`, `plan_id`, `ruc`, `ambiente`, `tipoEmision`, `razonSocial`, `nombreComercial`, `direccionMatriz`, `contribuyenteEspecial`, `obligadoContabilidad`, `dirLogo`, `dirFirma`, `dirDocAutorizados`, `passFirma`, `servidorCorreo`, `correoRemitente`, `passCorreo`, `tipoContribuyente`, `puerto`, `SSLHabilitado`, `artesanocalificado`, `numeroartesanocalificado`, `activo`, `datos_anteriores`, `cantComprobante`, `fechaInicio`, `fechaFin`, `cantidadFactura`, `regimenMicroempresa`, `resolucionAgenteRetencion`, `createdAt`, `updatedAt`, `createdBy_id`, `updatedBy_id`, `deletedBy_id`) VALUES
	(1, 1, '1713683801001', '1', '1', 'Prueba Fabia', 'Prueba Fabia', 'Prueba Fabia', NULL, 'NO', '/var/www/html/facturacode/web/DTOS/sinlogo.jpg', '/var/www/html/facturacode/web/DTOS/prueba (3).p12', '/var/www/html/facturacode/web/DTOS', 'fabosw2304', 'smtp.gmail.com', 'facturacionelectronica2714@gmail.com', 'tvhm shly jiap ndra', NULL, 465, 1, 'NO', NULL, 1, 0, 0, '2022-12-08', '2030-12-08', 0, 0, NULL, '2016-08-16 00:13:22', '2025-03-19 20:32:14', NULL, NULL, NULL),
	(2, NULL, '0927115170001', '1', '1', 'FACTURADOR DE PRUEBA', 'FACTURADOR DE PRUEBA', 'FACTURADOR DE PRUEBA', 'admin', 'NO', '/home/Facturacion/Empresas/contabo.jpeg', '/home/Facturacion/Empresas/15742910_identity_0927115170.p12', '/home/Facturacion/Empresas', 'Erick2025', 'smtp.gmail.com', 'alexander2714@gmail.com', '123', NULL, 465, 1, 'NO', '', 1, NULL, 0, NULL, NULL, NULL, 0, NULL, '2026-05-13 02:52:40', '2026-05-13 02:52:40', 1, 1, NULL);

-- Volcando estructura para tabla facturacode.entradacompra
CREATE TABLE IF NOT EXISTS `entradacompra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `establecimiento_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `numeroFactura` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
  `secuencial` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `observacion` longtext COLLATE utf8_unicode_ci,
  `fechaEmision` date NOT NULL,
  `totalSinImpuestos` decimal(10,2) NOT NULL,
  `totalDescuento` decimal(10,2) NOT NULL,
  `valorICE` decimal(10,2) NOT NULL,
  `subTotalIva0` decimal(10,2) NOT NULL,
  `subTotalIva12` decimal(10,2) NOT NULL,
  `iva12` decimal(10,2) NOT NULL,
  `propina` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  `retencionCreadaId` int(11) DEFAULT NULL,
  `facturaFisica` tinyint(1) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  `costoUnitario` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `IDX_996D34C96BDF87DF` (`emisor_id`) USING BTREE,
  KEY `IDX_996D34C93174800F` (`createdBy_id`) USING BTREE,
  KEY `IDX_996D34C965FF1AEC` (`updatedBy_id`) USING BTREE,
  KEY `IDX_996D34C963D8C20E` (`deletedBy_id`) USING BTREE,
  KEY `user_id` (`user_id`),
  CONSTRAINT `EntradaCompra_ibfk_1` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `EntradaCompra_ibfk_2` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `EntradaCompra_ibfk_3` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `EntradaCompra_ibfk_4` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`),
  CONSTRAINT `EntradaCompra_ibfk_6` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;

-- Volcando datos para la tabla facturacode.entradacompra: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.establecimiento
CREATE TABLE IF NOT EXISTS `establecimiento` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `nombre` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `codigo` varchar(3) COLLATE utf8_unicode_ci NOT NULL,
  `urlweb` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `nombreComercial` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `direccion` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  `emailCopia` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) DEFAULT NULL,
  `dirLogo` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `secuencialProforma` int(11) NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_1C61EFE06BDF87DF` (`emisor_id`),
  KEY `IDX_1C61EFE03174800F` (`createdBy_id`),
  KEY `IDX_1C61EFE065FF1AEC` (`updatedBy_id`),
  KEY `IDX_1C61EFE063D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_1C61EFE03174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_1C61EFE063D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_1C61EFE065FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_1C61EFE06BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.establecimiento: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.factura
CREATE TABLE IF NOT EXISTS `factura` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `emisor_id` int(11) NOT NULL,
  `establecimiento_id` int(11) NOT NULL,
  `idformapago` int(11) DEFAULT NULL,
  `arqueocaja_id` int(11) DEFAULT NULL,
  `claveAcceso` varchar(49) COLLATE utf8_unicode_ci NOT NULL,
  `numeroAutorizacion` varchar(49) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fechaAutorizacion` datetime DEFAULT NULL,
  `fechavence` datetime DEFAULT NULL,
  `estado` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `ambiente` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
  `tipoEmision` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `secuencial` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `formaPago` varchar(4) COLLATE utf8_unicode_ci NOT NULL,
  `plazo` varchar(6) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fechaEmision` date NOT NULL,
  `nombreArchivo` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `totalSinImpuestos` decimal(10,2) NOT NULL,
  `subtotal12` decimal(10,2) NOT NULL,
  `ivajson` text COLLATE utf8_unicode_ci NOT NULL,
  `subtotaljson` text COLLATE utf8_unicode_ci NOT NULL,
  `subtotal0` decimal(10,2) NOT NULL,
  `subtotalNoIVA` decimal(10,2) NOT NULL,
  `subtotalExentoIVA` decimal(10,2) NOT NULL,
  `valorICE` decimal(10,2) NOT NULL,
  `valorIRBPNR` decimal(10,2) NOT NULL,
  `iva12` decimal(10,2) NOT NULL,
  `totalDescuento` decimal(10,2) NOT NULL,
  `propina` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  `totalSubsidio` decimal(10,2) DEFAULT NULL,
  `totalSinSubsidio` decimal(10,2) DEFAULT NULL,
  `totalSubsidioSinIva` decimal(10,2) DEFAULT NULL,
  `firmado` tinyint(1) NOT NULL,
  `enviarSiAutorizado` tinyint(1) NOT NULL,
  `observacion` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  `facturaexpress` tinyint(4) DEFAULT NULL,
  `carga_automatica` tinyint(1) NOT NULL,
  `id_factura_carga` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  `pago` tinyint(4) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `ptoEmision_id` int(11) NOT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_36569995DE734E51` (`cliente_id`),
  KEY `IDX_365699956BDF87DF` (`emisor_id`),
  KEY `IDX_3656999571B61351` (`establecimiento_id`),
  KEY `IDX_36569995E01B1B5E` (`ptoEmision_id`),
  KEY `IDX_365699953174800F` (`createdBy_id`),
  KEY `IDX_3656999565FF1AEC` (`updatedBy_id`),
  KEY `IDX_3656999563D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_365699953174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_3656999563D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_3656999565FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_365699956BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`),
  CONSTRAINT `FK_3656999571B61351` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimiento` (`id`),
  CONSTRAINT `FK_36569995DE734E51` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`),
  CONSTRAINT `FK_36569995E01B1B5E` FOREIGN KEY (`ptoEmision_id`) REFERENCES `ptoemision` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.factura: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.facturahasproducto
CREATE TABLE IF NOT EXISTS `facturahasproducto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `producto_id` int(11) NOT NULL,
  `factura_id` int(11) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `nombre` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `codigoProducto` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `precioUnitario` decimal(10,5) NOT NULL,
  `descuento` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  `precioSinSubsidio` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_1CFCFE017645698E` (`producto_id`),
  KEY `IDX_1CFCFE01F04F795F` (`factura_id`),
  CONSTRAINT `FK_1CFCFE017645698E` FOREIGN KEY (`producto_id`) REFERENCES `producto` (`id`),
  CONSTRAINT `FK_1CFCFE01F04F795F` FOREIGN KEY (`factura_id`) REFERENCES `factura` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.facturahasproducto: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.facturareembolso
CREATE TABLE IF NOT EXISTS `facturareembolso` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `factura_id` int(11) NOT NULL,
  `tipoProveedorReembolso` varchar(4) COLLATE utf8_unicode_ci NOT NULL,
  `tipoIdentificacionProveedorReembolso` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `identificacionProveedorReembolso` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `estabDocReembolso` varchar(3) COLLATE utf8_unicode_ci NOT NULL,
  `ptoEmiDocReembolso` varchar(3) COLLATE utf8_unicode_ci NOT NULL,
  `secuencialDocReembolso` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `fechaEmisionDocReembolso` date NOT NULL,
  `numeroautorizacionDocReemb` varchar(49) COLLATE utf8_unicode_ci NOT NULL,
  `codDocReembolso` varchar(4) COLLATE utf8_unicode_ci NOT NULL,
  `baseImponibleReembolso` decimal(10,2) NOT NULL,
  `impuestoReembolso` decimal(10,2) NOT NULL,
  `baseImponibleSinIvaReembolso` decimal(10,2) NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_75CC9B11F04F795F` (`factura_id`),
  KEY `IDX_75CC9B113174800F` (`createdBy_id`),
  KEY `IDX_75CC9B1165FF1AEC` (`updatedBy_id`),
  KEY `IDX_75CC9B1163D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_75CC9B113174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_75CC9B1163D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_75CC9B1165FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_75CC9B11F04F795F` FOREIGN KEY (`factura_id`) REFERENCES `factura` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.facturareembolso: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.formapago
CREATE TABLE IF NOT EXISTS `formapago` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` longtext NOT NULL,
  `tipoperiodo` varchar(50) DEFAULT NULL,
  `cantidadperiodo` int(11) DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `afectacaja` varchar(2) DEFAULT NULL,
  `idformapagosri` longtext,
  `createdAt` date DEFAULT NULL,
  `updatedAt` date DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

-- Volcando datos para la tabla facturacode.formapago: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.guia
CREATE TABLE IF NOT EXISTS `guia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `emisor_id` int(11) NOT NULL,
  `transportador_id` int(11) DEFAULT NULL,
  `establecimiento_id` int(11) NOT NULL,
  `factura_id` int(11) NOT NULL,
  `claveAcceso` varchar(49) COLLATE utf8_unicode_ci NOT NULL,
  `numeroAutorizacion` varchar(49) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fechaAutorizacion` datetime DEFAULT NULL,
  `estado` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `ambiente` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
  `tipoEmision` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `secuencial` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `nombreArchivo` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `dirPartida` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `razonSocialTransportista` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `rucTransportista` varchar(13) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fechaIniTransporte` date NOT NULL,
  `fechaFinTransporte` date NOT NULL,
  `placa` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `motivoTraslado` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `firmado` tinyint(1) NOT NULL,
  `enviarSiAutorizado` tinyint(1) NOT NULL,
  `observacionguia` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `ptoEmision_id` int(11) NOT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_FB379403DE734E51` (`cliente_id`),
  KEY `IDX_FB3794036BDF87DF` (`emisor_id`),
  KEY `IDX_FB37940371B61351` (`establecimiento_id`),
  KEY `IDX_FB379403E01B1B5E` (`ptoEmision_id`),
  KEY `IDX_FB3794033174800F` (`createdBy_id`),
  KEY `IDX_FB37940365FF1AEC` (`updatedBy_id`),
  KEY `IDX_FB37940363D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_FB3794033174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_FB37940363D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_FB37940365FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_FB3794036BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`),
  CONSTRAINT `FK_FB37940371B61351` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimiento` (`id`),
  CONSTRAINT `FK_FB379403DE734E51` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`),
  CONSTRAINT `FK_FB379403E01B1B5E` FOREIGN KEY (`ptoEmision_id`) REFERENCES `ptoemision` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.guia: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.guiahasproducto
CREATE TABLE IF NOT EXISTS `guiahasproducto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `producto_id` int(11) NOT NULL,
  `guia_id` int(11) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `nombre` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `codigoProducto` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_721B89A77645698E` (`producto_id`),
  KEY `IDX_721B89A762AA81F` (`guia_id`),
  CONSTRAINT `FK_721B89A762AA81F` FOREIGN KEY (`guia_id`) REFERENCES `guia` (`id`),
  CONSTRAINT `FK_721B89A77645698E` FOREIGN KEY (`producto_id`) REFERENCES `producto` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.guiahasproducto: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.impuesto
CREATE TABLE IF NOT EXISTS `impuesto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
  `codigoPorcentaje` varchar(4) COLLATE utf8_unicode_ci NOT NULL,
  `tarifa` varchar(5) COLLATE utf8_unicode_ci DEFAULT NULL,
  `baseImponible` decimal(10,2) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `facturaHasProducto_id` int(11) DEFAULT NULL,
  `proformaHasProducto_id` int(11) DEFAULT NULL,
  `liquidacionHasProducto_id` int(11) DEFAULT NULL,
  `notaCreditoHasProducto_id` int(11) DEFAULT NULL,
  `notaDebito_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_4F9058F7CE7FF8C7` (`facturaHasProducto_id`),
  KEY `IDX_4F9058F72930ADFA` (`proformaHasProducto_id`),
  KEY `IDX_4F9058F7E9A85683` (`liquidacionHasProducto_id`),
  KEY `IDX_4F9058F798D062E6` (`notaCreditoHasProducto_id`),
  KEY `IDX_4F9058F7FC96FD8` (`notaDebito_id`),
  CONSTRAINT `FK_4F9058F72930ADFA` FOREIGN KEY (`proformaHasProducto_id`) REFERENCES `proformahasproducto` (`id`),
  CONSTRAINT `FK_4F9058F798D062E6` FOREIGN KEY (`notaCreditoHasProducto_id`) REFERENCES `notacreditohasproducto` (`id`),
  CONSTRAINT `FK_4F9058F7CE7FF8C7` FOREIGN KEY (`facturaHasProducto_id`) REFERENCES `facturahasproducto` (`id`),
  CONSTRAINT `FK_4F9058F7E9A85683` FOREIGN KEY (`liquidacionHasProducto_id`) REFERENCES `liquidacioncomprahasproducto` (`id`),
  CONSTRAINT `FK_4F9058F7FC96FD8` FOREIGN KEY (`notaDebito_id`) REFERENCES `notadebito` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.impuesto: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.impuestocomprobanteretencion
CREATE TABLE IF NOT EXISTS `impuestocomprobanteretencion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `retencion_id` int(11) NOT NULL,
  `codigo` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
  `codigoRetencion` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `baseImponible` decimal(10,2) NOT NULL,
  `porcentajeRetener` decimal(10,2) NOT NULL,
  `valorRetenido` decimal(10,2) NOT NULL,
  `codDocSustento` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `numDocSustento` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
  `fechaEmisionDocSustento` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_86AD65C722EC49A` (`retencion_id`),
  CONSTRAINT `FK_86AD65C722EC49A` FOREIGN KEY (`retencion_id`) REFERENCES `retencion` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.impuestocomprobanteretencion: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.impuestoice
CREATE TABLE IF NOT EXISTS `impuestoice` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigoPorcentaje` varchar(4) COLLATE utf8_unicode_ci NOT NULL,
  `nombre` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_6F0EE7863174800F` (`createdBy_id`),
  KEY `IDX_6F0EE78665FF1AEC` (`updatedBy_id`),
  KEY `IDX_6F0EE78663D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_6F0EE7863174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_6F0EE78663D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_6F0EE78665FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.impuestoice: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.impuestoirbpnr
CREATE TABLE IF NOT EXISTS `impuestoirbpnr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigoPorcentaje` varchar(4) COLLATE utf8_unicode_ci NOT NULL,
  `nombre` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_AB0A0C0B3174800F` (`createdBy_id`),
  KEY `IDX_AB0A0C0B65FF1AEC` (`updatedBy_id`),
  KEY `IDX_AB0A0C0B63D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_AB0A0C0B3174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_AB0A0C0B63D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_AB0A0C0B65FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.impuestoirbpnr: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.impuestoiva
CREATE TABLE IF NOT EXISTS `impuestoiva` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigoPorcentaje` varchar(4) COLLATE utf8_unicode_ci NOT NULL,
  `nombre` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tarifa` decimal(10,2) NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT '0',
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_5FD6C58B3174800F` (`createdBy_id`),
  KEY `IDX_5FD6C58B65FF1AEC` (`updatedBy_id`),
  KEY `IDX_5FD6C58B63D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_5FD6C58B3174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_5FD6C58B63D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_5FD6C58B65FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.impuestoiva: ~3 rows (aproximadamente)
INSERT INTO `impuestoiva` (`id`, `codigoPorcentaje`, `nombre`, `tarifa`, `estado`, `createdAt`, `updatedAt`, `createdBy_id`, `updatedBy_id`, `deletedBy_id`) VALUES
	(1, '4', 'IVA 15%', 15.00, 1, '2018-08-29 05:48:05', '2018-08-29 05:48:05', NULL, NULL, NULL),
	(2, '0', 'IVA 0%', 0.00, 1, '2018-08-29 05:48:26', '2018-08-29 05:48:26', NULL, NULL, NULL),
	(3, '5', 'IVA 5%', 5.00, 1, '2024-08-28 09:43:38', '2024-08-28 09:44:38', NULL, NULL, NULL);

-- Volcando estructura para tabla facturacode.liquidacioncompra
CREATE TABLE IF NOT EXISTS `liquidacioncompra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `emisor_id` int(11) NOT NULL,
  `establecimiento_id` int(11) NOT NULL,
  `claveAcceso` varchar(49) COLLATE utf8_unicode_ci NOT NULL,
  `numeroAutorizacion` varchar(49) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fechaAutorizacion` datetime DEFAULT NULL,
  `estado` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `ambiente` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
  `tipoEmision` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `secuencial` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `formaPago` varchar(4) COLLATE utf8_unicode_ci NOT NULL,
  `plazo` varchar(6) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fechaEmision` date NOT NULL,
  `nombreArchivo` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `totalSinImpuestos` decimal(10,2) NOT NULL,
  `subtotal12` decimal(10,2) NOT NULL,
  `subtotal0` decimal(10,2) NOT NULL,
  `subtotalNoIVA` decimal(10,2) NOT NULL,
  `subtotalExentoIVA` decimal(10,2) NOT NULL,
  `valorICE` decimal(10,2) NOT NULL,
  `valorIRBPNR` decimal(10,2) NOT NULL,
  `iva12` decimal(10,2) NOT NULL,
  `totalDescuento` decimal(10,2) NOT NULL,
  `propina` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  `firmado` tinyint(1) NOT NULL,
  `enviarSiAutorizado` tinyint(1) NOT NULL,
  `observacion` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `ptoEmision_id` int(11) NOT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_3775F55DDE734E51` (`cliente_id`),
  KEY `IDX_3775F55D6BDF87DF` (`emisor_id`),
  KEY `IDX_3775F55D71B61351` (`establecimiento_id`),
  KEY `IDX_3775F55DE01B1B5E` (`ptoEmision_id`),
  KEY `IDX_3775F55D3174800F` (`createdBy_id`),
  KEY `IDX_3775F55D65FF1AEC` (`updatedBy_id`),
  KEY `IDX_3775F55D63D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_3775F55D3174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_3775F55D63D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_3775F55D65FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_3775F55D6BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`),
  CONSTRAINT `FK_3775F55D71B61351` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimiento` (`id`),
  CONSTRAINT `FK_3775F55DDE734E51` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`),
  CONSTRAINT `FK_3775F55DE01B1B5E` FOREIGN KEY (`ptoEmision_id`) REFERENCES `ptoemision` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.liquidacioncompra: ~4 rows (aproximadamente)
INSERT INTO `liquidacioncompra` (`id`, `cliente_id`, `emisor_id`, `establecimiento_id`, `claveAcceso`, `numeroAutorizacion`, `fechaAutorizacion`, `estado`, `ambiente`, `tipoEmision`, `secuencial`, `formaPago`, `plazo`, `fechaEmision`, `nombreArchivo`, `totalSinImpuestos`, `subtotal12`, `subtotal0`, `subtotalNoIVA`, `subtotalExentoIVA`, `valorICE`, `valorIRBPNR`, `iva12`, `totalDescuento`, `propina`, `valorTotal`, `firmado`, `enviarSiAutorizado`, `observacion`, `createdAt`, `updatedAt`, `ptoEmision_id`, `createdBy_id`, `updatedBy_id`, `deletedBy_id`) VALUES
	(1, 1, 2, 1, '0304202403171368380100110020420000005001234567812', '0304202403171368380100110020420000005001234567812', '2024-04-04 03:21:15', 'AUTORIZADO', '1', '1', '000000500', '01', NULL, '2024-04-03', 'LIQ002-042-000000500', 60.50, 0.00, 60.50, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 60.50, 1, 0, '', '2024-04-03 22:20:57', '2024-04-03 22:21:19', 1, 2, 2, NULL),
	(2, 1, 2, 1, '1909202503092711517000110010010000005011234567811', '1909202503092711517000110010010000005011234567811', '2025-09-19 06:18:19', 'AUTORIZADO', '1', '1', '000000501', '01', NULL, '2025-09-19', 'LIQ001-001-000000501', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.15, 0.00, 0.00, 1.15, 1, 0, '', '2025-09-19 11:18:10', '2025-09-19 11:18:51', 1, 2, 2, NULL),
	(3, 2, 2, 1, '1909202503092711517000110010010000005021234567815', '1909202503092711517000110010010000005021234567815', '2025-09-19 08:28:52', 'AUTORIZADO', '1', '1', '000000502', '01', NULL, '2025-09-19', 'LIQ001-001-000000502', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.15, 0.00, 0.00, 1.15, 1, 0, '', '2025-09-19 13:28:49', '2025-09-19 13:28:55', 1, 2, 2, NULL),
	(4, 2, 2, 1, '1909202503092711517000110010010000005031234567810', '1909202503092711517000110010010000005031234567810', '2025-09-19 08:31:50', 'AUTORIZADO', '1', '1', '000000503', '01', NULL, '2025-09-19', 'LIQ001-001-000000503', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.15, 0.00, 0.00, 1.15, 1, 0, '', '2025-09-19 13:31:47', '2025-09-19 13:31:53', 1, 2, 2, NULL);

-- Volcando estructura para tabla facturacode.liquidacioncomprahasproducto
CREATE TABLE IF NOT EXISTS `liquidacioncomprahasproducto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `producto_id` int(11) NOT NULL,
  `liquidacioncompra_id` int(11) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `nombre` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `codigoProducto` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `precioUnitario` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_BB9B69327645698E` (`producto_id`),
  KEY `IDX_BB9B6932D38C3A07` (`liquidacioncompra_id`),
  CONSTRAINT `FK_BB9B69327645698E` FOREIGN KEY (`producto_id`) REFERENCES `producto` (`id`),
  CONSTRAINT `FK_BB9B6932D38C3A07` FOREIGN KEY (`liquidacioncompra_id`) REFERENCES `liquidacioncompra` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.liquidacioncomprahasproducto: ~4 rows (aproximadamente)
INSERT INTO `liquidacioncomprahasproducto` (`id`, `producto_id`, `liquidacioncompra_id`, `cantidad`, `nombre`, `codigoProducto`, `precioUnitario`, `descuento`, `valorTotal`) VALUES
	(1, 2, 1, 8.00, 'DOCUMENTOS 1/4 DE OFICIO UNA COPIA EN PAPEL QUÃƒÆ’MICO', 'L001', 7.56, 0.00, 60.50),
	(2, 1, 2, 1.00, 'producto prueba', '123222', 1.00, 0.00, 1.00),
	(3, 1, 3, 1.00, 'producto prueba', '123222', 1.00, 0.00, 1.00),
	(4, 1, 4, 1.00, 'producto prueba', '123222', 1.00, 0.00, 1.00);

-- Volcando estructura para tabla facturacode.liquidacioncomprareembolso
CREATE TABLE IF NOT EXISTS `liquidacioncomprareembolso` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipoProveedorReembolso` varchar(4) COLLATE utf8_unicode_ci NOT NULL,
  `tipoIdentificacionProveedorReembolso` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `identificacionProveedorReembolso` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `estabDocReembolso` varchar(3) COLLATE utf8_unicode_ci NOT NULL,
  `ptoEmiDocReembolso` varchar(3) COLLATE utf8_unicode_ci NOT NULL,
  `secuencialDocReembolso` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `fechaEmisionDocReembolso` date NOT NULL,
  `numeroautorizacionDocReemb` varchar(49) COLLATE utf8_unicode_ci NOT NULL,
  `codDocReembolso` varchar(4) COLLATE utf8_unicode_ci NOT NULL,
  `baseImponibleReembolso` decimal(10,2) NOT NULL,
  `impuestoReembolso` decimal(10,2) NOT NULL,
  `baseImponibleSinIvaReembolso` decimal(10,2) NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `liquidacionCompra_id` int(11) NOT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_C49E7F11517DB8A4` (`liquidacionCompra_id`),
  KEY `IDX_C49E7F113174800F` (`createdBy_id`),
  KEY `IDX_C49E7F1165FF1AEC` (`updatedBy_id`),
  KEY `IDX_C49E7F1163D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_C49E7F113174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_C49E7F11517DB8A4` FOREIGN KEY (`liquidacionCompra_id`) REFERENCES `liquidacioncompra` (`id`),
  CONSTRAINT `FK_C49E7F1163D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_C49E7F1165FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.liquidacioncomprareembolso: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.mensaje
CREATE TABLE IF NOT EXISTS `mensaje` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `liquidacioncompra_id` int(11) DEFAULT NULL,
  `identificador` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `mensaje` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `informacionAdicional` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tipo` varchar(40) COLLATE utf8_unicode_ci NOT NULL,
  `Factura_id` int(11) DEFAULT NULL,
  `Proforma_id` int(11) DEFAULT NULL,
  `NotaCredito_id` int(11) DEFAULT NULL,
  `NotaDebito_id` int(11) DEFAULT NULL,
  `Retencion_id` int(11) DEFAULT NULL,
  `Guia_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_54DE249DBF127A8F` (`Factura_id`),
  KEY `IDX_54DE249D34F7715A` (`Proforma_id`),
  KEY `IDX_54DE249DD38C3A07` (`liquidacioncompra_id`),
  KEY `IDX_54DE249D51CA559D` (`NotaCredito_id`),
  KEY `IDX_54DE249DBCB7242D` (`NotaDebito_id`),
  KEY `IDX_54DE249D6A1F1F62` (`Retencion_id`),
  KEY `IDX_54DE249DC9979183` (`Guia_id`),
  CONSTRAINT `FK_54DE249D34F7715A` FOREIGN KEY (`Proforma_id`) REFERENCES `proforma` (`id`),
  CONSTRAINT `FK_54DE249D51CA559D` FOREIGN KEY (`NotaCredito_id`) REFERENCES `notacredito` (`id`),
  CONSTRAINT `FK_54DE249D6A1F1F62` FOREIGN KEY (`Retencion_id`) REFERENCES `retencion` (`id`),
  CONSTRAINT `FK_54DE249DBCB7242D` FOREIGN KEY (`NotaDebito_id`) REFERENCES `notadebito` (`id`),
  CONSTRAINT `FK_54DE249DBF127A8F` FOREIGN KEY (`Factura_id`) REFERENCES `factura` (`id`),
  CONSTRAINT `FK_54DE249DC9979183` FOREIGN KEY (`Guia_id`) REFERENCES `guia` (`id`),
  CONSTRAINT `FK_54DE249DD38C3A07` FOREIGN KEY (`liquidacioncompra_id`) REFERENCES `liquidacioncompra` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.mensaje: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.motivo
CREATE TABLE IF NOT EXISTS `motivo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `dotaDebito_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_1E553D50359609FE` (`dotaDebito_id`),
  CONSTRAINT `FK_1E553D50359609FE` FOREIGN KEY (`dotaDebito_id`) REFERENCES `notadebito` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.motivo: ~10 rows (aproximadamente)
INSERT INTO `motivo` (`id`, `nombre`, `valor`, `dotaDebito_id`) VALUES
	(2, 'Test', 1.00, 1),
	(3, 'test', 1.00, 2),
	(4, 'tes', 1.00, 3),
	(5, 'test', 1.00, 4),
	(7, 'test', 1.00, 5),
	(8, 'test', 1.00, 6),
	(9, 'ts', 1.00, 7),
	(10, 'tes', 1.00, 8),
	(11, 'test', 1.00, 9),
	(12, 'Test', 1.00, 10);

-- Volcando estructura para tabla facturacode.movimientocaja
CREATE TABLE IF NOT EXISTS `movimientocaja` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipomovimiento` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `caja_id` int(11) NOT NULL,
  `arqueo_id` int(11) DEFAULT NULL,
  `estado` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `montomovimiento` decimal(10,2) NOT NULL DEFAULT '0.00',
  `formapago_id` int(11) NOT NULL,
  `descripcion` longtext COLLATE utf8_unicode_ci,
  `fechamovimiento` timestamp NULL DEFAULT NULL,
  `emisor_id` int(11) NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;

-- Volcando datos para la tabla facturacode.movimientocaja: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.notacredito
CREATE TABLE IF NOT EXISTS `notacredito` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) DEFAULT NULL,
  `factura_id` int(11) DEFAULT NULL,
  `emisor_id` int(11) NOT NULL,
  `establecimiento_id` int(11) NOT NULL,
  `claveAcceso` varchar(49) COLLATE utf8_unicode_ci NOT NULL,
  `numeroAutorizacion` varchar(49) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fechaAutorizacion` datetime DEFAULT NULL,
  `estado` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `ambiente` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
  `formaPago` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tipoEmision` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `secuencial` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `fechaEmision` date NOT NULL,
  `tipoDocMod` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `fechaEmisionDocMod` date NOT NULL,
  `nroDocMod` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `motivo` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `nombreArchivo` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `totalSinImpuestos` decimal(10,2) NOT NULL,
  `subtotal12` decimal(10,2) NOT NULL,
  `subtotaljson` text COLLATE utf8_unicode_ci NOT NULL,
  `subtotal0` decimal(10,2) NOT NULL,
  `subtotalNoIVA` decimal(10,2) NOT NULL,
  `subtotalExentoIVA` decimal(10,2) NOT NULL,
  `valorICE` decimal(10,2) NOT NULL,
  `valorIRBPNR` decimal(10,2) NOT NULL,
  `iva12` decimal(10,2) NOT NULL,
  `ivajson` text COLLATE utf8_unicode_ci NOT NULL,
  `totalDescuento` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  `firmado` tinyint(1) NOT NULL,
  `enviarSiAutorizado` tinyint(1) NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `ptoEmision_id` int(11) NOT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  `observacion` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `IDX_799C85D7DE734E51` (`cliente_id`) USING BTREE,
  KEY `IDX_799C85D76BDF87DF` (`emisor_id`) USING BTREE,
  KEY `IDX_799C85D771B61351` (`establecimiento_id`) USING BTREE,
  KEY `IDX_799C85D7E01B1B5E` (`ptoEmision_id`) USING BTREE,
  KEY `IDX_799C85D73174800F` (`createdBy_id`) USING BTREE,
  KEY `IDX_799C85D765FF1AEC` (`updatedBy_id`) USING BTREE,
  KEY `IDX_799C85D763D8C20E` (`deletedBy_id`) USING BTREE,
  CONSTRAINT `FK_799C85D73174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_799C85D763D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_799C85D765FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_799C85D76BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`),
  CONSTRAINT `FK_799C85D771B61351` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimiento` (`id`),
  CONSTRAINT `FK_799C85D7DE734E51` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`),
  CONSTRAINT `FK_799C85D7E01B1B5E` FOREIGN KEY (`ptoEmision_id`) REFERENCES `ptoemision` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.notacredito: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.notacreditohasproducto
CREATE TABLE IF NOT EXISTS `notacreditohasproducto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `producto_id` int(11) NOT NULL,
  `cantidad` decimal(40,6) NOT NULL,
  `nombre` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `codigoProducto` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `precioUnitario` decimal(10,6) NOT NULL,
  `descuento` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  `notaCredito_id` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `IDX_721E66DE7645698E` (`producto_id`) USING BTREE,
  KEY `IDX_721E66DE9CAE2D45` (`notaCredito_id`) USING BTREE,
  CONSTRAINT `FK_721E66DE7645698E` FOREIGN KEY (`producto_id`) REFERENCES `producto` (`id`),
  CONSTRAINT `FK_721E66DE9CAE2D45` FOREIGN KEY (`notaCredito_id`) REFERENCES `notacredito` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.notacreditohasproducto: ~20 rows (aproximadamente)
INSERT INTO `notacreditohasproducto` (`id`, `producto_id`, `cantidad`, `nombre`, `codigoProducto`, `precioUnitario`, `descuento`, `valorTotal`, `notaCredito_id`) VALUES
	(1, 1, 1.000000, 'producto prueba', '123222', 1.000000, 0.00, 1.00, 1),
	(2, 524, 1.000000, 'Producto 5', 'p03', 1.000000, 0.00, 1.00, 1),
	(3, 525, 1.000000, 'Producto 0', 'P00', 1.000000, 0.00, 1.00, 1),
	(4, 1, 1.000000, 'producto prueba', '123222', 1.000000, 0.00, 1.00, 2),
	(5, 524, 1.000000, 'Producto 5', 'p03', 1.000000, 0.00, 1.00, 2),
	(6, 525, 1.000000, 'Producto 0', 'P00', 1.000000, 0.00, 1.00, 2),
	(7, 1, 1.000000, 'producto prueba', '123222', 1.000000, 0.00, 1.00, 3),
	(8, 524, 1.000000, 'Producto 5', 'p03', 1.000000, 0.00, 1.00, 3),
	(9, 525, 1.000000, 'Producto 0', 'P00', 1.000000, 0.00, 1.00, 3),
	(10, 1, 1.000000, 'producto prueba', '123222', 1.000000, 0.00, 1.00, 4),
	(11, 524, 1.000000, 'Producto 5', 'p03', 1.000000, 0.00, 1.00, 4),
	(12, 525, 1.000000, 'Producto 0', 'P00', 1.000000, 0.00, 1.00, 4),
	(13, 1, 1.000000, 'producto prueba', '123222', 1.000000, 0.00, 1.00, 5),
	(14, 524, 1.000000, 'Producto 5', 'p03', 1.000000, 0.00, 1.00, 5),
	(15, 525, 1.000000, 'Producto 0', 'P00', 1.000000, 0.00, 1.00, 5),
	(16, 1, 1.000000, 'producto prueba', '123222', 1.000000, 0.00, 1.00, 6),
	(17, 524, 1.000000, 'Producto 5', 'p03', 1.000000, 0.00, 1.00, 6),
	(18, 525, 1.000000, 'Producto 0', 'P00', 1.000000, 0.00, 1.00, 6),
	(20, 1, 1.000000, 'producto prueba', '123222', 1.000000, 0.00, 1.00, 7),
	(21, 1, 1.000000, 'producto prueba', '123222', 1.000000, 0.00, 1.00, 8);

-- Volcando estructura para tabla facturacode.notadebito
CREATE TABLE IF NOT EXISTS `notadebito` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `emisor_id` int(11) NOT NULL,
  `establecimiento_id` int(11) NOT NULL,
  `claveAcceso` varchar(49) COLLATE utf8_unicode_ci NOT NULL,
  `numeroAutorizacion` varchar(49) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fechaAutorizacion` datetime DEFAULT NULL,
  `estado` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `ambiente` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
  `tipoEmision` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `secuencial` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `fechaEmision` date NOT NULL,
  `tipoDocMod` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `fechaEmisionDocMod` date NOT NULL,
  `nroDocMod` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `nombreArchivo` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `totalSinImpuestos` decimal(10,2) NOT NULL,
  `subtotal12` decimal(10,2) NOT NULL,
  `subtotal0` decimal(10,2) NOT NULL,
  `subtotalNoIVA` decimal(10,2) NOT NULL,
  `subtotalExentoIVA` decimal(10,2) NOT NULL,
  `valorICE` decimal(10,2) NOT NULL,
  `iva12` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  `firmado` tinyint(1) NOT NULL,
  `enviarSiAutorizado` tinyint(1) NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `ptoEmision_id` int(11) NOT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_60947670DE734E51` (`cliente_id`),
  KEY `IDX_609476706BDF87DF` (`emisor_id`),
  KEY `IDX_6094767071B61351` (`establecimiento_id`),
  KEY `IDX_60947670E01B1B5E` (`ptoEmision_id`),
  KEY `IDX_609476703174800F` (`createdBy_id`),
  KEY `IDX_6094767065FF1AEC` (`updatedBy_id`),
  KEY `IDX_6094767063D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_609476703174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_6094767063D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_6094767065FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_609476706BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`),
  CONSTRAINT `FK_6094767071B61351` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimiento` (`id`),
  CONSTRAINT `FK_60947670DE734E51` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`),
  CONSTRAINT `FK_60947670E01B1B5E` FOREIGN KEY (`ptoEmision_id`) REFERENCES `ptoemision` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.notadebito: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.pagoscompra
CREATE TABLE IF NOT EXISTS `pagoscompra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL DEFAULT '0',
  `compra_id` int(11) NOT NULL DEFAULT '0',
  `fecha` datetime DEFAULT NULL,
  `fechavence` datetime DEFAULT NULL,
  `saldo` decimal(10,2) NOT NULL DEFAULT '0.00',
  `abono` decimal(10,2) NOT NULL DEFAULT '0.00',
  `ultimosaldo` decimal(10,2) NOT NULL DEFAULT '0.00',
  `mediopago` varchar(50) NOT NULL DEFAULT '0',
  `referencia` varchar(50) DEFAULT '0',
  `numeroAutorizacion` varchar(50) DEFAULT '0',
  `numeroRetencion` varchar(50) DEFAULT '0',
  `estado` varchar(50) DEFAULT '0',
  `createdAt` date DEFAULT NULL,
  `updatedAt` date DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

-- Volcando datos para la tabla facturacode.pagoscompra: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.pagosfactura
CREATE TABLE IF NOT EXISTS `pagosfactura` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL DEFAULT '0',
  `factura_id` int(11) NOT NULL DEFAULT '0',
  `fecha` datetime DEFAULT NULL,
  `fechavence` datetime DEFAULT NULL,
  `saldo` decimal(10,2) NOT NULL DEFAULT '0.00',
  `abono` decimal(10,2) NOT NULL DEFAULT '0.00',
  `ultimosaldo` decimal(10,2) NOT NULL DEFAULT '0.00',
  `mediopago` varchar(50) NOT NULL DEFAULT '0',
  `referencia` varchar(50) DEFAULT '0',
  `numeroAutorizacion` varchar(50) DEFAULT '0',
  `numeroRetencion` varchar(50) DEFAULT '0',
  `estado` varchar(50) DEFAULT '0',
  `createdAt` date DEFAULT NULL,
  `updatedAt` date DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla facturacode.pagosfactura: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.pagostotalescompra
CREATE TABLE IF NOT EXISTS `pagostotalescompra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `datosJson` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha` datetime DEFAULT NULL,
  `saldoTotal` decimal(10,2) NOT NULL,
  `abono` decimal(10,2) DEFAULT NULL,
  `createdAt` datetime DEFAULT CURRENT_TIMESTAMP,
  `updatedAt` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `createdBy_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updatedBy_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deletedBy_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `emisor_id` (`emisor_id`),
  CONSTRAINT `PagosTotalesCompra_ibfk_1` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacode.pagostotalescompra: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.pagostotalesfactura
CREATE TABLE IF NOT EXISTS `pagostotalesfactura` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `datosJson` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha` datetime DEFAULT NULL,
  `saldoTotal` decimal(10,2) NOT NULL,
  `abono` decimal(10,2) DEFAULT NULL,
  `createdAt` datetime DEFAULT CURRENT_TIMESTAMP,
  `updatedAt` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `createdBy_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updatedBy_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deletedBy_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `emisor_id` (`emisor_id`),
  CONSTRAINT `PagosTotalesFactura_ibfk_1` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacode.pagostotalesfactura: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.plan
CREATE TABLE IF NOT EXISTS `plan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cantComprobante` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `periodo` varchar(49) COLLATE utf8_unicode_ci NOT NULL,
  `observaciones` longtext COLLATE utf8_unicode_ci NOT NULL,
  `activo` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.plan: ~37 rows (aproximadamente)
INSERT INTO `plan` (`id`, `cantComprobante`, `precio`, `periodo`, `observaciones`, `activo`) VALUES
	(1, 100000, 10000.00, 'Mensual', 'sdfsdfsdfds', 1),
	(2, 60, 15.00, 'Anual', 'Plan Personal 60', 1),
	(3, 150, 25.00, 'Anual', 'Plan emprendedor 150', 1),
	(4, 320, 45.00, 'Anual', 'Plan pequeÃƒÆ’Ã‚Â±o Negocio 320', 1),
	(5, 550, 75.00, 'Anual', 'Plan mediano Negocio 550', 1),
	(6, 1200, 135.00, 'Anual', 'Plan Plus 1200', 1),
	(7, 2400, 180.00, 'Anual', 'Plan Platino 2400', 1),
	(8, 15, 10.00, 'Anual', 'Plan emprendedor 15', 1),
	(9, 900, 100.00, 'Anual', 'Plan emprendedor 900', 1),
	(10, 18, 8.50, 'Anual', 'Plan por cambio de plataforma', 1),
	(11, 22, 8.50, 'Anual', 'Plan por cambio de plataforma 2', 1),
	(12, 250, 13.00, 'Anual', 'Plan por cambio de plataforma 3', 1),
	(13, 76, 6.00, 'Anual', 'Plan por cambio de plataforma 4', 1),
	(14, 20, 4.00, 'Anual', 'Plan por cambio de plataforma 5', 1),
	(15, 63, 5.00, 'Anual', 'Plan por cambio de plataforma 6', 1),
	(16, 38, 5.00, 'Anual', 'Plan por cambio de plataforma 7', 1),
	(17, 74, 6.00, 'Anual', 'Plan por cambio de plataforma 8', 1),
	(18, 24, 4.00, 'Anual', 'Plan por cambio de plataforma 9', 1),
	(19, 177, 9.00, 'Anual', 'Plan por cambio de plataforma 10', 1),
	(20, 48, 5.00, 'Anual', 'Plan por cambio de plataforma 10', 1),
	(21, 100, 6.00, 'Anual', 'PLAN PYME', 1),
	(22, 78, 6.00, 'Anual', 'Plan por cambio de plataforma 11', 1),
	(23, 15, 5.00, 'Anual', 'PLAN BÃƒÆ’SICO', 1),
	(24, 63, 6.00, 'Anual', 'Plan por cambio de plataforma 12', 1),
	(25, 98, 6.00, 'Anual', 'Plan por cambio de plataforma 13', 1),
	(26, 49, 5.00, 'Anual', 'Plan por cambio de plataforma 14', 1),
	(27, 50, 6.00, 'Anual', 'PLAN BÃƒÆ’SICO', 1),
	(28, 25, 5.00, 'Anual', 'PLAN BÃƒÆ’SICO', 1),
	(29, 200, 9.00, 'Anual', 'PLAN PYME', 1),
	(30, 300, 13.00, 'Anual', 'PLAN PYME', 1),
	(31, 500, 15.00, 'Anual', 'PLAN PRO', 1),
	(32, 1000, 18.00, 'Anual', 'PLAN PRO', 1),
	(33, 2000, 22.00, 'Anual', 'PLAN PRO', 1),
	(34, 5000, 30.00, 'Anual', 'PLAN PREMIUM', 1),
	(35, 100000, 40.00, 'Anual', 'PLAN PREMIUM ILIMITADO', 1),
	(36, 1, 5.00, 'Anual', 'PLAN EMERGENTE', 1),
	(37, 999999, 19.99, 'Anual', 'PLAN BASICO', 1);

-- Volcando estructura para tabla facturacode.producto
CREATE TABLE IF NOT EXISTS `producto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `subcategoria_id` int(11) NOT NULL,
  `impuesto_iva_id` int(11) NOT NULL,
  `impuesto_ice_id` int(11) DEFAULT NULL,
  `impuesto_irbpnr_id` int(11) DEFAULT NULL,
  `establecimiento_id` int(11) DEFAULT NULL,
  `codigoPrincipal` varchar(25) COLLATE utf8_unicode_ci NOT NULL,
  `codigoAuxiliar` varchar(25) COLLATE utf8_unicode_ci DEFAULT NULL,
  `nombre` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `stock` int(11) NOT NULL DEFAULT '0',
  `precioUnitario` decimal(10,5) NOT NULL,
  `bien` tinyint(1) DEFAULT NULL,
  `tieneSubsidio` tinyint(1) DEFAULT NULL,
  `precioSinSubsidio` decimal(10,2) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  `costop` decimal(12,4) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_5ECD64436BDF87DF` (`emisor_id`),
  KEY `IDX_5ECD6443D0B25EB1` (`impuesto_iva_id`),
  KEY `IDX_5ECD6443F7D0D114` (`impuesto_ice_id`),
  KEY `IDX_5ECD64432780846A` (`impuesto_irbpnr_id`),
  KEY `IDX_5ECD64433174800F` (`createdBy_id`),
  KEY `IDX_5ECD644365FF1AEC` (`updatedBy_id`),
  KEY `IDX_5ECD644363D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_5ECD64432780846A` FOREIGN KEY (`impuesto_irbpnr_id`) REFERENCES `impuestoirbpnr` (`id`),
  CONSTRAINT `FK_5ECD64433174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_5ECD644363D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_5ECD644365FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_5ECD64436BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`),
  CONSTRAINT `FK_5ECD6443D0B25EB1` FOREIGN KEY (`impuesto_iva_id`) REFERENCES `impuestoiva` (`id`),
  CONSTRAINT `FK_5ECD6443F7D0D114` FOREIGN KEY (`impuesto_ice_id`) REFERENCES `impuestoice` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.producto: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.proforma
CREATE TABLE IF NOT EXISTS `proforma` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `emisor_id` int(11) NOT NULL,
  `establecimiento_id` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `estado` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `fechaEmision` date NOT NULL,
  `nombreArchivo` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `totalSinImpuestos` decimal(10,2) NOT NULL,
  `subtotal12` decimal(10,2) NOT NULL,
  `subtotaljson` text COLLATE utf8_unicode_ci NOT NULL,
  `subtotal0` decimal(10,2) NOT NULL,
  `iva12` decimal(10,2) NOT NULL,
  `ivajson` text COLLATE utf8_unicode_ci NOT NULL,
  `totalDescuento` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  `observacion` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `IDX_7AF5CD80DE734E51` (`cliente_id`) USING BTREE,
  KEY `IDX_7AF5CD806BDF87DF` (`emisor_id`) USING BTREE,
  KEY `IDX_7AF5CD8071B61351` (`establecimiento_id`) USING BTREE,
  KEY `IDX_7AF5CD803174800F` (`createdBy_id`) USING BTREE,
  KEY `IDX_7AF5CD8065FF1AEC` (`updatedBy_id`) USING BTREE,
  KEY `IDX_7AF5CD8063D8C20E` (`deletedBy_id`) USING BTREE,
  CONSTRAINT `FK_7AF5CD803174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_7AF5CD8063D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_7AF5CD8065FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_7AF5CD806BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`),
  CONSTRAINT `FK_7AF5CD8071B61351` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimiento` (`id`),
  CONSTRAINT `FK_7AF5CD80DE734E51` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.proforma: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.proformahasproducto
CREATE TABLE IF NOT EXISTS `proformahasproducto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `producto_id` int(11) NOT NULL,
  `proforma_id` int(11) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `nombre` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `codigoProducto` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `precioUnitario` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  `precioSinSubsidio` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `IDX_D0B9D9317645698E` (`producto_id`) USING BTREE,
  KEY `IDX_D0B9D931B26BFE8D` (`proforma_id`) USING BTREE,
  CONSTRAINT `FK_D0B9D9317645698E` FOREIGN KEY (`producto_id`) REFERENCES `producto` (`id`),
  CONSTRAINT `FK_D0B9D931B26BFE8D` FOREIGN KEY (`proforma_id`) REFERENCES `proforma` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.proformahasproducto: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.proveedores
CREATE TABLE IF NOT EXISTS `proveedores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL DEFAULT '',
  `tipoIdentificacion` varchar(2) NOT NULL DEFAULT '',
  `direccion` longtext,
  `celular` varchar(255) DEFAULT NULL,
  `correoElectronico` varchar(255) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  `identificacion` varchar(25) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla facturacode.proveedores: ~3 rows (aproximadamente)
INSERT INTO `proveedores` (`id`, `emisor_id`, `nombre`, `tipoIdentificacion`, `direccion`, `celular`, `correoElectronico`, `createdAt`, `updatedAt`, `createdBy_id`, `updatedBy_id`, `deletedBy_id`, `identificacion`) VALUES
	(1, 2, 'REYES VILLOTA FABIAN OSWALDO', '04', 'Subido por xml', 'Subido por xml', 'Subido por xml', '2024-04-03 22:52:04', '2024-04-03 22:52:04', 2, 2, NULL, '1102502356001'),
	(2, 2, 'IBAÃƒÆ’Ã¢â‚¬ËœEZ MEDINA MILTON ELISEO', '04', 'LA MANA', 'Subido por xml', 'Subido por xml', '2024-08-19 17:43:59', '2024-08-19 17:43:59', 2, 2, NULL, '0503974313001'),
	(3, 2, 'DARWIN TIPANLUISA', '05', 'VALLE', '0984345380', 'drt@hotmail.com', '2025-05-06 17:52:59', '2025-05-06 17:52:59', 2, 2, NULL, '1713224069');

-- Volcando estructura para tabla facturacode.ptoemision
CREATE TABLE IF NOT EXISTS `ptoemision` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `establecimiento_id` int(11) NOT NULL,
  `nombre` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `codigo` varchar(3) COLLATE utf8_unicode_ci NOT NULL,
  `secuencialFactura` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `secuencialLiquidacionCompra` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `secuencialNotaCredito` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `secuencialNotaDebito` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `secuencialGuiaRemision` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `secuencialRetencion` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `secuencialSalidaInventario` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `secuencialEntradaInventario` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_BE82597CA76ED395` (`user_id`),
  KEY `IDX_BE82597C71B61351` (`establecimiento_id`),
  KEY `IDX_BE82597C3174800F` (`createdBy_id`),
  KEY `IDX_BE82597C65FF1AEC` (`updatedBy_id`),
  KEY `IDX_BE82597C63D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_BE82597C3174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_BE82597C63D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_BE82597C65FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_BE82597C71B61351` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimiento` (`id`),
  CONSTRAINT `FK_BE82597CA76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.ptoemision: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.retencion
CREATE TABLE IF NOT EXISTS `retencion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `emisor_id` int(11) NOT NULL,
  `establecimiento_id` int(11) NOT NULL,
  `claveAcceso` varchar(49) COLLATE utf8_unicode_ci NOT NULL,
  `numeroAutorizacion` varchar(49) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fechaAutorizacion` datetime DEFAULT NULL,
  `estado` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `ambiente` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
  `tipoEmision` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `secuencial` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `fechaEmision` date NOT NULL,
  `periodoFiscal` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `nombreArchivo` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `firmado` tinyint(1) NOT NULL,
  `enviarSiAutorizado` tinyint(1) NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `ptoEmision_id` int(11) NOT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_6240E309DE734E51` (`cliente_id`),
  KEY `IDX_6240E3096BDF87DF` (`emisor_id`),
  KEY `IDX_6240E30971B61351` (`establecimiento_id`),
  KEY `IDX_6240E309E01B1B5E` (`ptoEmision_id`),
  KEY `IDX_6240E3093174800F` (`createdBy_id`),
  KEY `IDX_6240E30965FF1AEC` (`updatedBy_id`),
  KEY `IDX_6240E30963D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_6240E3093174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_6240E30963D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_6240E30965FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_6240E3096BDF87DF` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`),
  CONSTRAINT `FK_6240E30971B61351` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimiento` (`id`),
  CONSTRAINT `FK_6240E309DE734E51` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`),
  CONSTRAINT `FK_6240E309E01B1B5E` FOREIGN KEY (`ptoEmision_id`) REFERENCES `ptoemision` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.retencion: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.role
CREATE TABLE IF NOT EXISTS `role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_F75B25543174800F` (`createdBy_id`),
  KEY `IDX_F75B255465FF1AEC` (`updatedBy_id`),
  KEY `IDX_F75B255463D8C20E` (`deletedBy_id`),
  CONSTRAINT `FK_F75B25543174800F` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_F75B255463D8C20E` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_F75B255465FF1AEC` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.role: ~4 rows (aproximadamente)
INSERT INTO `role` (`id`, `nombre`, `createdAt`, `updatedAt`, `createdBy_id`, `updatedBy_id`, `deletedBy_id`) VALUES
	(1, 'ROLE_ADMIN', '2018-08-29 05:28:37', '2018-08-29 05:28:37', NULL, NULL, NULL),
	(2, 'ROLE_EMISOR_ADMIN', '2018-08-29 05:28:57', '2018-08-29 05:28:57', NULL, NULL, NULL),
	(3, 'ROLE_EMISOR', '2018-08-29 05:29:25', '2018-08-29 05:29:25', NULL, NULL, NULL),
	(4, 'VENDEDOR', '2024-10-11 23:41:20', '2024-10-11 23:41:20', NULL, NULL, NULL);

-- Volcando estructura para tabla facturacode.salidacompra
CREATE TABLE IF NOT EXISTS `salidacompra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `numeroFactura` varchar(40) COLLATE utf8_unicode_ci NOT NULL,
  `secuencial` varchar(9) COLLATE utf8_unicode_ci NOT NULL,
  `observacion` longtext COLLATE utf8_unicode_ci,
  `fechaEmision` date NOT NULL,
  `totalSinImpuestos` decimal(10,2) NOT NULL,
  `totalDescuento` decimal(10,2) NOT NULL,
  `valorICE` decimal(10,2) NOT NULL,
  `subTotalIva0` decimal(10,2) NOT NULL,
  `subTotalIva12` decimal(10,2) NOT NULL,
  `iva12` decimal(10,2) NOT NULL,
  `propina` decimal(10,2) NOT NULL,
  `valorTotal` decimal(10,2) NOT NULL,
  `retencionCreadaId` int(11) DEFAULT NULL,
  `facturaFisica` tinyint(1) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  `costoUnitario` decimal(10,2) DEFAULT '0.00',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `IDX_996D34C96BDF87DF` (`emisor_id`) USING BTREE,
  KEY `IDX_996D34C93174800F` (`createdBy_id`) USING BTREE,
  KEY `IDX_996D34C965FF1AEC` (`updatedBy_id`) USING BTREE,
  KEY `IDX_996D34C963D8C20E` (`deletedBy_id`) USING BTREE,
  KEY `user_id` (`user_id`) USING BTREE,
  CONSTRAINT `SalidaCompra_ibfk_1` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `SalidaCompra_ibfk_2` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `SalidaCompra_ibfk_3` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `SalidaCompra_ibfk_4` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`),
  CONSTRAINT `SalidaCompra_ibfk_6` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;

-- Volcando datos para la tabla facturacode.salidacompra: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.subcategoria
CREATE TABLE IF NOT EXISTS `subcategoria` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) DEFAULT NULL,
  `descripcion` varchar(50) DEFAULT NULL,
  `emisor_id` int(11) DEFAULT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `subcategoria_id` int(11) DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  `createdAt` date DEFAULT NULL,
  `updatedAt` date DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla facturacode.subcategoria: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.transportador
CREATE TABLE IF NOT EXISTS `transportador` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `nombre` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tipoIdentificacion` varchar(2) COLLATE utf8_unicode_ci NOT NULL,
  `identificacion` varchar(25) COLLATE utf8_unicode_ci NOT NULL,
  `placa` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `direccion` longtext COLLATE utf8_unicode_ci,
  `celular` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `correoElectronico` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `referencia` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `IDX_3BA1A2B96BDF87DF` (`emisor_id`) USING BTREE,
  KEY `IDX_3BA1A2B93174800F` (`createdBy_id`) USING BTREE,
  KEY `IDX_3BA1A2B965FF1AEC` (`updatedBy_id`) USING BTREE,
  KEY `IDX_3BA1A2B963D8C20E` (`deletedBy_id`) USING BTREE,
  CONSTRAINT `Transportador_ibfk_1` FOREIGN KEY (`createdBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `Transportador_ibfk_2` FOREIGN KEY (`deletedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `Transportador_ibfk_3` FOREIGN KEY (`updatedBy_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `Transportador_ibfk_4` FOREIGN KEY (`emisor_id`) REFERENCES `emisor` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;

-- Volcando datos para la tabla facturacode.transportador: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacode.user
CREATE TABLE IF NOT EXISTS `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emisor_id` int(11) NOT NULL,
  `cuentasxpagar` varchar(2) COLLATE utf8_unicode_ci DEFAULT '',
  `rol_id` int(11) NOT NULL,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `nombre` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `apellidos` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `salt` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `copiar_email` tinyint(1) NOT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `createdBy_id` int(11) DEFAULT NULL,
  `updatedBy_id` int(11) DEFAULT NULL,
  `deletedBy_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_2DA179776BDF87DF` (`emisor_id`),
  KEY `IDX_2DA179774BAB96C` (`rol_id`),
  KEY `IDX_2DA179773174800F` (`createdBy_id`),
  KEY `IDX_2DA1797765FF1AEC` (`updatedBy_id`),
  KEY `IDX_2DA1797763D8C20E` (`deletedBy_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Volcando datos para la tabla facturacode.user: ~2 rows (aproximadamente)
INSERT INTO `user` (`id`, `emisor_id`, `cuentasxpagar`, `rol_id`, `username`, `password`, `email`, `nombre`, `apellidos`, `salt`, `is_active`, `copiar_email`, `createdAt`, `updatedAt`, `createdBy_id`, `updatedBy_id`, `deletedBy_id`) VALUES
	(1, 1, '1', 1, 'admin', '6d3boV11aDfcA/JxMB/iIKB+jkuztmLmmM3RKdQ0Jd4L5S/pmeVsT0hMVS/4t6aSRIKi63gGVZd2DJEVudoycA==', 'system_sac@hotmail.com', 'Leo', 'Vera', 'c8707d55c1cc64fdc3cfcfb143aa558e', 1, 1, '2024-11-01 11:19:56', '2025-04-17 19:31:54', 1, 36, NULL),
	(2, 2, '0', 2, 'demo', 'CSD9JBPJ42pUiLoHGGtqKxbHn+yNWVowi3TSo3+HiiTHROwbcGlffaZCG6lMnOvfwi9SrIXDzneEfOUXv75vkQ==', 'demo@gmail.com', 'demo', 'demo', '9c6e0253822f32f87af11f86723202c0', 1, 0, '2026-05-13 02:53:32', '2026-05-13 02:53:32', 1, 1, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
