<?php

require_once '../infrastructure/database/conexion.php';

use Infrastructure\Database\Conexion;

try {

    $conexion = Conexion::getConnection();

    echo "✅ Conexión exitosa a CleanShop";

} catch (Exception $e) {

    echo "❌ Error: " . $e->getMessage();

}