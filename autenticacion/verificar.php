<?php
require_once __DIR__ . "/../includes/funciones.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: login.php"); exit; }
$usuario = trim($_POST["usuario"] ?? "");
$password = $_POST["password"] ?? "";
$stmt = $pdo->prepare("SELECT id_usuario,nombre,apellido,usuario,password,rol,activo FROM usuarios WHERE usuario = ? LIMIT 1");
$stmt->execute([$usuario]);
$fila = $stmt->fetch();
if ($fila && (int)$fila["activo"] === 1 && password_verify($password, $fila["password"])) {
    session_regenerate_id(true);
    $_SESSION["id_usuario"] = (int)$fila["id_usuario"];
    $_SESSION["nombre"] = $fila["nombre"];
    $_SESSION["apellido"] = $fila["apellido"];
    $_SESSION["rol"] = $fila["rol"];
    header("Location: ../panel/index.php");
    exit;
}
header("Location: login.php?error=1");
exit;
