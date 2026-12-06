<?php
// POST /app/admin-salir: cierra la sesión del panel y borra su cookie.
require_once app_path("includes/admin.php");

admin_sesion_iniciar();

if (admin_csrf_valido()) {
    $_SESSION = [];
    $parametros = session_get_cookie_params();
    setcookie(session_name(), "", [
        "expires" => time() - 3600,
        "path" => $parametros["path"],
        "secure" => $parametros["secure"],
        "httponly" => true,
        "samesite" => "Strict",
    ]);
    session_destroy();
}

admin_redirigir(admin_pagina($_POST["volver"] ?? null));
