<?php
require_once __DIR__ . "/../configuracion/conexion.php";
require_once __DIR__ . "/../configuracion/config.php";

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e($valor): string {
    return htmlspecialchars((string)($valor ?? ""), ENT_QUOTES, "UTF-8");
}

function esta_logueado(): bool {
    return isset($_SESSION["id_usuario"]);
}

function exigir_login(): void {
    if (!esta_logueado()) {
        header("Location: ../autenticacion/login.php");
        exit;
    }
}

function exigir_rol(array $roles): void {
    exigir_login();
    if (!in_array($_SESSION["rol"] ?? "", $roles, true)) {
        http_response_code(403);
        exit("No tienes permiso para acceder a esta sección.");
    }
}

function mensaje(string $tipo, string $texto): void {
    $_SESSION["mensaje"] = ["tipo" => $tipo, "texto" => $texto];
}

function mostrar_mensaje(): void {
    if (!empty($_SESSION["mensaje"])) {
        $m = $_SESSION["mensaje"];
        echo '<div class="alert '.e($m["tipo"]).'">'.e($m["texto"]).'</div>';
        unset($_SESSION["mensaje"]);
    }
}

function generar_codigo_pedido(): string {
    return "RP-" . date("ymd") . "-" . strtoupper(bin2hex(random_bytes(3)));
}
