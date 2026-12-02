<?php
require_once __DIR__ . "/includes/funciones.php";
if (esta_logueado()) {
    header("Location: panel/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistema de Ropa Personalizada</title><link rel="stylesheet" href="assets/estilos.css">
</head>
<body>
<header class="topbar"><span class="marca">Sistema de Ropa Personalizada</span></header>
<div class="contenedor">
 <section class="card" style="text-align:center;padding:55px 25px">
  <h1>Gestión de pedidos de ropa personalizada</h1>
  <p>Administra clientes, pedidos, confección, pagos y entregas desde un solo lugar.</p>
  <p><a class="btn" href="autenticacion/login.php">Iniciar sesión</a>
  <a class="btn sec" href="autenticacion/crear_admin.php">Crear primer administrador</a></p>
 </section>
</div>
</body></html>
