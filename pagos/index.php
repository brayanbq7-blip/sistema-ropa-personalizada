<?php
require_once __DIR__ . "/../includes/funciones.php"; exigir_login();
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $id=(int)($_POST["id_pedido"]??0); $monto=(float)($_POST["monto"]??0); $metodo=$_POST["metodo_pago"]??"EFECTIVO";
    if ($id>0 && $monto>0 && in_array($metodo,["EFECTIVO","TRANSFERENCIA","QR","OTRO"],true)) {
        $q=$pdo->prepare("INSERT INTO pagos(id_pedido,monto,metodo_pago,observaciones) VALUES(?,?,?,?)");
        $q->execute([$id,$monto,$metodo,trim($_POST["observaciones"]??"")]); mensaje("ok","Pago registrado.");
    } else mensaje("error","Verifica el pedido y el monto.");
    header("Location: index.php"); exit;
}
$pedidos=$pdo->query("SELECT id_pedido,codigo_seguimiento,precio_total FROM pedidos ORDER BY id_pedido DESC")->fetchAll();
$pagos=$pdo->query("SELECT pg.*,p.codigo_seguimiento FROM pagos pg JOIN pedidos p ON p.id_pedido=pg.id_pedido ORDER BY pg.id_pago DESC")->fetchAll();
$titulo="Pagos"; require_once __DIR__ . "/../includes/header.php";
?>
<h1>Registro de pagos y abonos</h1><a class="btn sec" href="../panel/index.php">Volver al panel</a>
<div class="card"><h2>Registrar pago</h2><?php if($pedidos): ?><form method="post"><div class="form-grid"><div><label>Pedido</label><select name="id_pedido" required><?php foreach($pedidos as $p): ?><option value="<?= $p["id_pedido"] ?>"><?= e($p["codigo_seguimiento"]) ?> — Bs <?= number_format($p["precio_total"],2) ?></option><?php endforeach; ?></select></div>
<div><label>Monto (Bs)</label><input type="number" name="monto" step="0.01" min="0.01" required></div><div><label>Método</label><select name="metodo_pago"><option>EFECTIVO</option><option>TRANSFERENCIA</option><option>QR</option><option>OTRO</option></select></div></div><label>Observaciones</label><input name="observaciones"><button>Guardar pago</button></form><?php else: ?><p>Primero registra un pedido.</p><?php endif; ?></div>
<div class="card"><h2>Pagos registrados</h2><div class="tabla"><table><tr><th>Pedido</th><th>Monto (Bs)</th><th>Método</th><th>Fecha</th></tr><?php foreach($pagos as $p): ?><tr><td><?= e($p["codigo_seguimiento"]) ?></td><td><?= number_format($p["monto"],2) ?></td><td><?= e($p["metodo_pago"]) ?></td><td><?= e($p["fecha_pago"]) ?></td></tr><?php endforeach; ?></table></div></div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
