<?php
declare(strict_types=1);

$host = "localhost";
$db   = "ropa_personalizada_db";
$user = "root";
$pass = ""; // Cambia esto si configuraste una contraseña en MySQL
$charset = "utf8mb4";

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit("No se pudo conectar con MySQL. Verifica configuracion/conexion.php y que la base de datos exista.");
}
