<?php
require_once __DIR__ . "/funciones.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo ?? APP_NAME) ?></title>
<link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
<header class="topbar">
    <a class="marca" href="../panel/index.php"><?= e(APP_NAME) ?></a>
    <?php if (esta_logueado()): ?>
    <div class="usuario"><?= e($_SESSION["nombre"] ?? "") ?> · <?= e($_SESSION["rol"] ?? "") ?> |
        <a href="../autenticacion/logout.php">Cerrar sesión</a>
    </div>
    <?php endif; ?>
</header>
<div class="contenedor">
<?php mostrar_mensaje(); ?>
