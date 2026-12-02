<?php
require_once __DIR__ . "/../includes/funciones.php"; exigir_login();
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $id=(int)($_POST["id_pedido"]??0);
    $q=$pdo->prepare("SELECT id_pedido FROM pedidos WHERE id_pedido=? AND estado_confeccion='TERMINADO'"); $q->execute([$id]);
    if ($q->fetch()) {
        try {
            $ins=$pdo->prepare("INSERT INTO entregas(id_pedido,id_usuario,persona_recibe,observaciones) VALUES(?,?,?,?)");
            $ins->execute([$id,(int)$_SESSION["id_usuario"],trim($_POST["persona_recibe"]??""),trim($_POST["observaciones"]??"")]);
            mensaje("ok","Entrega registrada.");
        } catch(PDOException $e) { mensaje("error","Este pedido ya tiene una entrega registrada."); }
    } else mensaje("error","Solo se pueden entregar pedidos con estado TERMINADO.");
    header("Location: index.php"); exit;
}
$pedidos=$pdo->query("SELECT p.id_pedido,p.codigo_seguimiento,c.nombre,c.apellido FROM pedidos p JOIN clientes c ON c.id_cliente=p.id_cliente LEFT JOIN entregas e ON e.id_pedido=p.id_pedido WHERE p.estado_confeccion='TERMINADO' AND e.id_entrega IS NULL")->fetchAll();
$lista=$pdo->query("SELECT e.*,p.codigo_seguimiento FROM entregas e JOIN pedidos p ON p.id_pedido=e.id_pedido ORDER BY e.id_entrega DESC")->fetchAll();
$titulo="Entregas"; require_once __DIR__ . "/../includes/header.php";
?>
<h1>Registro de entregas</h1><a class="btn sec" href="../panel/index.php">Volver al panel</a>
<div class="card"><h2>Registrar entrega</h2><?php if($pedidos): ?><form method="post"><label>Pedido terminado</label><select name="id_pedido" required><?php foreach($pedidos as $p): ?><option value="<?= $p["id_pedido"] ?>"><?= e($p["codigo_seguimiento"]." — ".$p["nombre"]." ".$p["apellido"]) ?></option><?php endforeach; ?></select><label>Persona que recibe</label><input name="persona_recibe" required><label>Observaciones</label><input name="observaciones"><button>Confirmar entrega</button></form><?php else: ?><p>No hay pedidos terminados pendientes de entrega.</p><?php endif; ?></div>
<div class="card"><h2>Entregas registradas</h2><div class="tabla"><table><tr><th>Pedido</th><th>Recibido por</th><th>Fecha</th><th>Observaciones</th></tr><?php foreach($lista as $e): ?><tr><td><?= e($e["codigo_seguimiento"]) ?></td><td><?= e($e["persona_recibe"]) ?></td><td><?= e($e["fecha_entrega"]) ?></td><td><?= e($e["observaciones"]) ?></td></tr><?php endforeach; ?></table></div></div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
