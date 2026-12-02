<?php
require_once __DIR__ . "/../includes/funciones.php"; exigir_login();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id_cliente"] ?? 0);
    $datos = [trim($_POST["nombre"]??""),trim($_POST["apellido"]??""),trim($_POST["ci"]??""),trim($_POST["telefono"]??""),trim($_POST["correo"]??""),trim($_POST["direccion"]??"")];
    if ($datos[0] && $datos[1] && $datos[2]) {
        try {
            if ($id) { $datos[]=$id; $q=$pdo->prepare("UPDATE clientes SET nombre=?,apellido=?,ci=?,telefono=?,correo=?,direccion=? WHERE id_cliente=?"); }
            else { $q=$pdo->prepare("INSERT INTO clientes(nombre,apellido,ci,telefono,correo,direccion) VALUES(?,?,?,?,?,?)"); }
            $q->execute($datos); mensaje("ok","Cliente guardado correctamente.");
        } catch(PDOException $e) { mensaje("error","No se pudo guardar. Verifica que el CI no esté duplicado."); }
    } else mensaje("error","Nombre, apellido y CI son obligatorios.");
    header("Location: index.php"); exit;
}
if (isset($_GET["eliminar"])) {
    try { $q=$pdo->prepare("DELETE FROM clientes WHERE id_cliente=?"); $q->execute([(int)$_GET["eliminar"]]); mensaje("ok","Cliente eliminado."); }
    catch(PDOException $e) { mensaje("error","No se puede eliminar porque tiene pedidos asociados."); }
    header("Location: index.php"); exit;
}
$editar = null;
if (isset($_GET["editar"])) { $q=$pdo->prepare("SELECT * FROM clientes WHERE id_cliente=?"); $q->execute([(int)$_GET["editar"]]); $editar=$q->fetch(); }
$lista=$pdo->query("SELECT * FROM clientes ORDER BY id_cliente DESC")->fetchAll();
$titulo="Clientes"; require_once __DIR__ . "/../includes/header.php";
?>
<h1>Administración de clientes</h1><a class="btn sec" href="../panel/index.php">Volver al panel</a>
<div class="card"><h2><?= $editar ? "Editar cliente" : "Registrar cliente" ?></h2>
<form method="post"><input type="hidden" name="id_cliente" value="<?= e($editar["id_cliente"]??"") ?>">
<div class="form-grid">
<div><label>Nombre *</label><input name="nombre" required value="<?= e($editar["nombre"]??"") ?>"></div>
<div><label>Apellido *</label><input name="apellido" required value="<?= e($editar["apellido"]??"") ?>"></div>
<div><label>CI *</label><input name="ci" required value="<?= e($editar["ci"]??"") ?>"></div>
<div><label>Teléfono</label><input name="telefono" value="<?= e($editar["telefono"]??"") ?>"></div>
<div><label>Correo</label><input type="email" name="correo" value="<?= e($editar["correo"]??"") ?>"></div>
<div><label>Dirección</label><input name="direccion" value="<?= e($editar["direccion"]??"") ?>"></div>
</div><button>Guardar cliente</button> <a class="btn sec" href="index.php">Limpiar</a></form></div>
<div class="card"><h2>Clientes registrados</h2><div class="tabla"><table><tr><th>Nombre</th><th>CI</th><th>Teléfono</th><th>Acciones</th></tr>
<?php foreach($lista as $c): ?><tr><td><?= e($c["nombre"]." ".$c["apellido"]) ?></td><td><?= e($c["ci"]) ?></td><td><?= e($c["telefono"]) ?></td><td class="acciones"><a class="btn" href="?editar=<?= $c["id_cliente"] ?>">Editar</a><a class="btn danger" onclick="return confirm('¿Eliminar cliente?')" href="?eliminar=<?= $c["id_cliente"] ?>">Eliminar</a></td></tr><?php endforeach; ?>
</table></div></div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
