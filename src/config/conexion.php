<?php
$host = "db";
$user = "root";
$password = "root";
$database = "escuela_db";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexion = new mysqli($host, $user, $password, $database);
    $conexion->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("No fue posible conectar con la base de datos. Verifica que Docker esté funcionando.");
}
