<?php
// Sesión del panel de administración (/admin, /admin/reservas y /admin/menu).
// - Contraseña: hash en ADMIN_PASSWORD_HASH (.env), generado con `npm run admin:password`.
// - Cookie de sesión «bitacora_admin»: solo existe para quien entra al panel.
// - Token CSRF en cada formulario y bloqueo temporal tras varios fallos por IP.

const ADMIN_SESION_CADUCA = 2 * 60 * 60; // 2 horas sin actividad
const ADMIN_FALLOS_MAX = 5;
const ADMIN_BLOQUEO_SEGUNDOS = 15 * 60;

// Páginas del panel, en el orden de su navegación.
const ADMIN_PAGINAS = [
    "/admin" => "Inicio",
    "/admin/reservas" => "Reservas",
    "/admin/menu" => "Menú del día",
];

// Solo se vuelve a páginas del panel (nunca a una URL recibida sin comprobar).
function admin_pagina(?string $ruta): string
{
    return isset(ADMIN_PAGINAS[$ruta]) ? $ruta : array_key_first(ADMIN_PAGINAS);
}

function admin_sesion_iniciar(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = ($_SERVER["HTTPS"] ?? "") !== "" && ($_SERVER["HTTPS"] ?? "") !== "off";

    session_name("bitacora_admin");
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => app_base_path() . "/",
        "secure" => $https,
        "httponly" => true,
        "samesite" => "Strict",
    ]);
    session_start();

    $ultima = $_SESSION["ultima_actividad"] ?? null;

    if (!empty($_SESSION["admin"]) && $ultima !== null && time() - $ultima > ADMIN_SESION_CADUCA) {
        $_SESSION = [];
        admin_flash("aviso", "La sesión ha caducado. Vuelve a entrar.");
    }

    $_SESSION["ultima_actividad"] = time();
}

function admin_configurado(): bool
{
    return (string) env("ADMIN_PASSWORD_HASH", "") !== "";
}

function admin_autenticado(): bool
{
    return !empty($_SESSION["admin"]);
}

function admin_csrf(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf"];
}

function admin_csrf_valido(): bool
{
    $token = (string) ($_POST["csrf"] ?? "");

    return !empty($_SESSION["csrf"]) && hash_equals($_SESSION["csrf"], $token);
}

// Mensajes de un solo uso entre el POST y la página (patrón POST → redirección → GET).
function admin_flash(string $tipo, $valor): void
{
    $_SESSION["flash"][$tipo] = $valor;
}

function admin_flash_leer(string $tipo)
{
    $valor = $_SESSION["flash"][$tipo] ?? null;
    unset($_SESSION["flash"][$tipo]);

    return $valor;
}

function admin_redirigir(string $ruta = "/admin/menu", array $parametros = []): void
{
    $consulta = $parametros !== [] ? "?" . http_build_query($parametros) : "";
    header("Location: " . app_url(admin_pagina($ruta)) . $consulta, true, 303);
    exit();
}

// Fallos de contraseña por IP, en App/storage (el hash evita guardar la IP en claro).
function admin_fallos_archivo(): string
{
    return app_path("storage/admin-fallos.json");
}

function admin_fallos_leer(): array
{
    $datos = json_decode((string) @file_get_contents(admin_fallos_archivo()), true);
    $ahora = time();

    return array_filter(
        is_array($datos) ? $datos : [],
        static fn($registro) => is_array($registro) && $ahora - (int) ($registro["desde"] ?? 0) < ADMIN_BLOQUEO_SEGUNDOS,
    );
}

function admin_ip_clave(): string
{
    return hash("sha256", ($_SERVER["REMOTE_ADDR"] ?? "") . "|" . env("ADMIN_PASSWORD_HASH", ""));
}

function admin_bloqueado(): bool
{
    $fallos = admin_fallos_leer();

    return ($fallos[admin_ip_clave()]["veces"] ?? 0) >= ADMIN_FALLOS_MAX;
}

function admin_fallo_registrar(bool $acierto): void
{
    $fallos = admin_fallos_leer();
    $clave = admin_ip_clave();

    if ($acierto) {
        unset($fallos[$clave]);
    } else {
        $fallos[$clave] = [
            "veces" => ($fallos[$clave]["veces"] ?? 0) + 1,
            "desde" => $fallos[$clave]["desde"] ?? time(),
        ];
    }

    $carpeta = dirname(admin_fallos_archivo());

    if (is_dir($carpeta) || mkdir($carpeta, 0775, true)) {
        file_put_contents(admin_fallos_archivo(), json_encode($fallos), LOCK_EX);
    }
}
