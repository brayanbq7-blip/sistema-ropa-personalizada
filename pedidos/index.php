<?php
require_once __DIR__ . "/../includes/funciones.php"; exigir_login();
$estados=["PENDIENTE","EN_CORTE","CONFECCIONANDO","TERMINADO"];
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $id=(int)($_POST["id_pedido"]??0);
    if (isset($_POST["cambiar_estado"])) {
        $estado=$_POST["estado_confeccion"]??"PENDIENTE";
        if (in_array($estado,$estados,true)) { $q=$pdo->prepare("UPDATE pedidos SET estado_confeccion=? WHERE id_pedido=?"); $q->execute([$estado,$id]); mensaje("ok","Estado actualizado."); }
    } else {
        $cliente=(int)($_POST["id_cliente"]??0); $tipo=trim($_POST["tipo_prenda"]??"");
        $cantidad=max(1,(int)($_POST["cantidad"]??1)); $precio=(float)($_POST["precio_total"]??0);
        if ($cliente && $tipo && $precio>=0) {
            $codigo=generar_codigo_pedido();
            $q=$pdo->prepare("INSERT INTO pedidos(id_cliente,id_usuario,codigo_seguimiento,tipo_prenda,talla,diseno,color,tipo_tela,medidas_especiales,cantidad,precio_total,fecha_entrega_estimada,observaciones) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $q->execute([$cliente,(int)$_SESSION["id_usuario"],$codigo,$tipo,$_POST["talla"]??"",$_POST["diseno"]??"",$_POST["color"]??"",$_POST["tipo_tela"]??"",$_POST["medidas_especiales"]??"",$cantidad,$precio,$_POST["fecha_entrega_estimada"]?:null,$_POST["observaciones"]??""]);
            mensaje("ok","Pedido creado. Código de seguimiento: ".$codigo);
        } else mensaje("error","Selecciona un cliente e indica el tipo de prenda.");
    }
    header("Location: index.php"); exit;
}
$clientes=$pdo->query("SELECT id_cliente,nombre,apellido FROM clientes ORDER BY nombre")->fetchAll();
$lista=$pdo->query("SELECT p.*,c.nombre,c.apellido FROM pedidos p JOIN clientes c ON c.id_cliente=p.id_cliente ORDER BY p.id_pedido DESC")->fetchAll();
$titulo="Pedidos"; require_once __DIR__ . "/../includes/header.php";
?>
<h1>Gestión de pedidos</h1><a class="btn sec" href="../panel/index.php">Volver al panel</a>
<div class="card"><h2>Registrar nuevo pedido</h2>
<?php if (!$clientes): ?><p>Primero debes <a href="../clientes/index.php">registrar un cliente</a>.</p><?php else: ?>
<form method="post"><div class="form-grid">
<div><label>Cliente *</label><select name="id_cliente" required><option value="">Seleccionar</option><?php foreach($clientes as $c): ?><option value="<?= $c["id_cliente"] ?>"><?= e($c["nombre"]." ".$c["apellido"]) ?></option><?php endforeach; ?></select></div>
<div><label>Tipo de prenda *</label><input name="tipo_prenda" required placeholder="Ej. Camiseta"></div>
<div><label>Talla</label><input name="talla"></div><div><label>Diseño</label><input name="diseno"></div>
<div><label>Color</label><input name="color"></div><div><label>Tipo de tela</label><input name="tipo_tela"></div>
<div><label>Cantidad</label><input type="number" name="cantidad" min="1" value="1"></div>
<div><label>Precio total (Bs)</label><input type="number" name="precio_total" min="0" step="0.01" value="0"></div>
<div><label>Fecha estimada de entrega</label><input type="date" name="fecha_entrega_estimada"></div>
<div><label>Medidas especiales</label><input name="medidas_especiales"></div>
</div><label>Observaciones</label><textarea name="observaciones"></textarea><button>Registrar pedido</button></form><?php endif; ?></div>
<div class="card"><h2>Pedidos registrados</h2><div class="tabla"><table><tr><th>Código</th><th>Cliente</th><th>Prenda</th><th>Fecha entrega</th><th>Total (Bs)</th><th>Estado</th><th>Actualizar</th></tr>
<?php foreach($lista as $p): ?><tr><td><?= e($p["codigo_seguimiento"]) ?></td><td><?= e($p["nombre"]." ".$p["apellido"]) ?></td><td><?= e($p["tipo_prenda"]) ?></td><td><?= e($p["fecha_entrega_estimada"]) ?></td><td><?= number_format((float)$p["precio_total"],2) ?></td><td><?= e($p["estado_confeccion"]) ?></td><td><form method="post" class="acciones"><input type="hidden" name="id_pedido" value="<?= $p["id_pedido"] ?>"><select name="estado_confeccion"><?php foreach($estados as $s): ?><option <?= $s===$p["estado_confeccion"]?"selected":"" ?>><?= $s ?></option><?php endforeach; ?></select><button name="cambiar_estado" value="1">Guardar</button></form></td></tr><?php endforeach; ?>
</table></div></div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
