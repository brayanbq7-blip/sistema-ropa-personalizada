<?php
require_once __DIR__ . "/../includes/funciones.php"; exigir_rol(["ADMIN"]);
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $nombre=trim($_POST["nombre"]??""); $apellido=trim($_POST["apellido"]??""); $usuario=trim($_POST["usuario"]??"");
    $correo=trim($_POST["correo"]??""); $password=$_POST["password"]??""; $rol=$_POST["rol"]??"VENDEDOR";
    if($nombre && $apellido && $usuario && filter_var($correo,FILTER_VALIDATE_EMAIL) && strlen($password)>=8 && in_array($rol,["ADMIN","VENDEDOR","CONFECCIONISTA"],true)) {
        try { $q=$pdo->prepare("INSERT INTO usuarios(nombre,apellido,usuario,correo,password,rol) VALUES(?,?,?,?,?,?)"); $q->execute([$nombre,$apellido,$usuario,$correo,password_hash($password,PASSWORD_DEFAULT),$rol]); mensaje("ok","Usuario creado."); }
        catch(PDOException $e) { mensaje("error","Usuario o correo ya registrado."); }
    } else mensaje("error","Completa los campos y usa una contraseña de al menos 8 caracteres.");
    header("Location: index.php"); exit;
}
if(isset($_GET["desactivar"])) { $id=(int)$_GET["desactivar"]; if($id!==(int)$_SESSION["id_usuario"]) { $q=$pdo->prepare("UPDATE usuarios SET activo=0 WHERE id_usuario=?"); $q->execute([$id]); mensaje("ok","Usuario desactivado."); } header("Location: index.php"); exit; }
$lista=$pdo->query("SELECT id_usuario,nombre,apellido,usuario,correo,rol,activo FROM usuarios ORDER BY id_usuario DESC")->fetchAll();
$titulo="Usuarios"; require_once __DIR__ . "/../includes/header.php";
?>
<h1>Administración de usuarios</h1><a class="btn sec" href="../panel/index.php">Volver al panel</a>
<div class="card"><h2>Crear usuario</h2><form method="post"><div class="form-grid">
<div><label>Nombre</label><input name="nombre" required></div><div><label>Apellido</label><input name="apellido" required></div>
<div><label>Usuario</label><input name="usuario" required></div><div><label>Correo</label><input type="email" name="correo" required></div>
<div><label>Contraseña (mínimo 8)</label><input type="password" name="password" minlength="8" required></div>
<div><label>Rol</label><select name="rol"><option>VENDEDOR</option><option>CONFECCIONISTA</option><option>ADMIN</option></select></div>
</div><button>Crear usuario</button></form></div>
<div class="card"><h2>Usuarios</h2><div class="tabla"><table><tr><th>Nombre</th><th>Usuario</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acción</th></tr>
<?php foreach($lista as $u): ?><tr><td><?= e($u["nombre"]." ".$u["apellido"]) ?></td><td><?= e($u["usuario"]) ?></td><td><?= e($u["correo"]) ?></td><td><?= e($u["rol"]) ?></td><td><?= $u["activo"]?"Activo":"Inactivo" ?></td><td><?php if($u["activo"] && $u["id_usuario"]!=$_SESSION["id_usuario"]): ?><a class="btn danger" onclick="return confirm('¿Desactivar usuario?')" href="?desactivar=<?= $u["id_usuario"] ?>">Desactivar</a><?php endif; ?></td></tr><?php endforeach; ?>
</table></div></div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
