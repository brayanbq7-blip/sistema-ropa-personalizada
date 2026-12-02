<?php
require_once __DIR__ . "/../includes/funciones.php";
exigir_login();
$titulo = "Panel principal";
$clientes = (int)$pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$pedidos = (int)$pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
$pendientes = (int)$pdo->query("SELECT COUNT(*) FROM pedidos WHERE estado_confeccion <> 'TERMINADO'")->fetchColumn();
$pagos = (float)$pdo->query("SELECT COALESCE(SUM(monto),0) FROM pagos")->fetchColumn();
require_once __DIR__ . "/../includes/header.php";
?>
<h1>Panel principal</h1><p>Bienvenido, <?= e($_SESSION["nombre"]) ?>.</p>
<div class="grid">
 <div class="card"><div class="muted">Clientes registrados</div><div class="stat"><?= $clientes ?></div></div>
 <div class="card"><div class="muted">Pedidos registrados</div><div class="stat"><?= $pedidos ?></div></div>
 <div class="card"><div class="muted">Pedidos en proceso</div><div class="stat"><?= $pendientes ?></div></div>
 <div class="card"><div class="muted">Pagos recibidos (Bs)</div><div class="stat"><?= number_format($pagos,2) ?></div></div>
</div>
<div class="card"><h2>Módulos del sistema</h2><div class="menu">
<a class="btn" href="../clientes/index.php">Clientes</a>
<a class="btn" href="../pedidos/index.php">Pedidos</a>
<a class="btn" href="../pagos/index.php">Pagos</a>
<a class="btn" href="../entregas/index.php">Entregas</a>
<?php if (($_SESSION["rol"] ?? "") === "ADMIN"): ?><a class="btn sec" href="../usuarios/index.php">Usuarios</a><?php endif; ?>
</div></div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
