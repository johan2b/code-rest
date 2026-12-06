<?php
// POST /app/admin-entrar: comprueba la contraseña del panel y abre la sesión.
require_once app_path("includes/admin.php");

admin_sesion_iniciar();
$volver = admin_pagina($_POST["volver"] ?? null);

if (!admin_csrf_valido()) {
    admin_flash("error", ["La página había caducado. Vuelve a intentarlo."]);
    admin_redirigir($volver);
}

if (!admin_configurado()) {
    admin_redirigir($volver);
}

if (admin_bloqueado()) {
    admin_flash("error", ["Demasiados intentos fallidos. Espera 15 minutos y vuelve a probar."]);
    admin_redirigir($volver);
}

$correcta = password_verify((string) ($_POST["password"] ?? ""), (string) env("ADMIN_PASSWORD_HASH", ""));
admin_fallo_registrar($correcta);

if (!$correcta) {
    sleep(1);
    admin_flash("error", ["La contraseña no es correcta."]);
    admin_redirigir($volver);
}

// Nuevo identificador de sesión al entrar: evita reutilizar uno anterior.
session_regenerate_id(true);
$_SESSION["admin"] = true;
$_SESSION["csrf"] = bin2hex(random_bytes(32));
admin_redirigir($volver);
