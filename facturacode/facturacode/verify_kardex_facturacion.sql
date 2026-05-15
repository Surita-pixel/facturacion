USE facturacion;
SELECT COUNT(*) AS kardex_exists FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'kardex';
SELECT COUNT(*) AS tipo_movimiento_exists FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'tipo_movimiento';
SELECT COUNT(*) AS costop_exists FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'Producto' AND column_name = 'costop';
