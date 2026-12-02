<?php
require_once __DIR__ . "/../includes/funciones.php";
if (esta_logueado()) { header("Location: ../panel/index.php"); exit; }
$error = $_GET["error"] ?? "";
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Iniciar sesión</title><link rel="stylesheet" href="../assets/estilos.css"></head>
<body><div class="contenedor login"><div class="card">
<h1>Iniciar sesión</h1>
<?php if ($error): ?><div class="alert error">Usuario o contraseña incorrectos, o cuenta inactiva.</div><?php endif; ?>
<form action="verificar.php" method="post">
<label>Usuario</label><input name="usuario" required autocomplete="username">
<label>Contraseña</label><input type="password" name="password" required autocomplete="current-password">
<button type="submit">Ingresar</button>
</form><p><a href="../index.php">Volver al inicio</a></p>
</div></div></body></html>
