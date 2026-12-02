<?php
require_once __DIR__ . "/../includes/funciones.php";
$total = (int)$pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
$error = "";
if ($total > 0) {
    $error = "Ya existe al menos un usuario. El registro inicial está cerrado.";
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $usuario = trim($_POST["usuario"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";
    if (!$nombre || !$apellido || !$usuario || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = "Completa todos los campos. La contraseña debe tener al menos 8 caracteres.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios(nombre,apellido,usuario,correo,password,rol) VALUES(?,?,?,?,?,'ADMIN')");
        try {
            $stmt->execute([$nombre,$apellido,$usuario,$correo,$hash]);
            mensaje("ok", "Administrador creado. Ya puedes iniciar sesión.");
            header("Location: login.php"); exit;
        } catch (PDOException $e) { $error = "No se pudo crear. Verifica que usuario y correo no estén registrados."; }
    }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Crear administrador</title><link rel="stylesheet" href="../assets/estilos.css"></head><body>
<div class="contenedor login"><div class="card"><h1>Crear primer administrador</h1>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<?php if ($total === 0): ?><form method="post">
<label>Nombre</label><input name="nombre" required><label>Apellido</label><input name="apellido" required>
<label>Usuario</label><input name="usuario" required><label>Correo</label><input type="email" name="correo" required>
<label>Contraseña (mínimo 8 caracteres)</label><input type="password" name="password" minlength="8" required>
<button>Crear administrador</button></form><?php endif; ?>
<a href="../index.php">Volver</a></div></div></body></html>
