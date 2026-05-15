<?php 
    $servername = "localhost";
    $username = "facturacion_nelson";
    $password = "Facturacion2022*";
    $database = "facturacion_nelson";

    $conn = new mysqli($servername, $username, $password, $database);

    // Verificar la conexión
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }
?>