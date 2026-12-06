<?php

// Controlador POST /app/reserva (formulario artReserva01).
// Valida la solicitud de mesa, la guarda en App/storage/reservas.json (se ve en
// /admin/reservas) y avisa por correo a Bitácora con PHPMailer, reutilizando la
// plantilla de artForm02. Devuelve JSON { mensaje, fallo, param3 }.
// La reserva cuenta como recibida si se guarda o si sale el correo. Si fallan las
// dos cosas responde fallo "envio" y el formulario ofrece el teléfono: no se finge
// una reserva recibida.

$basePath = dirname(__DIR__, 2);
require_once $basePath . "/vendor/autoload.php";

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable($basePath);
$dotenv->safeLoad();

require_once $basePath . "/App/config/helpers.php";

$bitacora = require $basePath . "/App/includes/datos/bitacora.php";
require_once $basePath . "/App/includes/reservas.php";

// 1. Recoger los datos enviados.
$personas = (int) ($_POST["personas"] ?? 0);
$dia = trim((string) ($_POST["dia"] ?? ""));
$hora = trim((string) ($_POST["hora"] ?? ""));
$nombre = trim((string) ($_POST["nombre"] ?? ""));
$telefono = trim((string) ($_POST["telefono"] ?? ""));
$langRecibido = (string) ($_POST["lang"] ?? "es");
$lang = in_array($langRecibido, ["es", "eu"], true) ? $langRecibido : "es";
$fecha = date("Y-m-d H:i:s");

$copys = [
    "es" => [
        "personas" => "Elige entre 1 y %d personas. Para grupos más grandes, llámanos.",
        "dia" => "Elige un día válido.",
        "antelacion" => "Las reservas desde la web se hacen con al menos %s de antelación. Para antes, llámanos.",
        "antelacion_1" => "un día",
        "antelacion_n" => "%d días",
        "dia_cerrado" => "Ese día cerramos. Elige otro, por favor.",
        "hora" => "Elige una de las horas disponibles para ese día.",
        "nombre" => "Escribe tu nombre (entre 2 y 40 caracteres).",
        "telefono" => "Escribe un teléfono válido.",
        "correo" => "No se ha podido enviar la reserva.",
        "ok" => "Gracias, %s. Hemos recibido tu solicitud; te llamaremos para confirmarla.",
        "asunto" => "Solicitud de reserva: %s, %s a las %s (%d pers.)",
        "aviso" => "Nueva solicitud de reserva desde la web.",
        "explicacion" => "Alguien ha pedido mesa desde el formulario de reservas. Llama para confirmarla.",
        "contexto" => "Solicitud de reserva de",
        "razon" => "Estos son los datos de la reserva.",
        "responder" => "Llama al cliente para confirmar la mesa.",
        "resumen" => "Personas: %d\nDía: %s\nHora: %s",
        "texto" => "Solicitud de reserva de %s\nTeléfono: %s\nPersonas: %d\nDía: %s\nHora: %s\nRecibida: %s",
        "etiqueta_consulta" => "Reserva web",
        "etiqueta_mensaje" => "Reserva",
        "etiqueta_web" => "Web",
        "etiqueta_nombre" => "Nombre",
        "etiqueta_telefono" => "Teléfono",
        "etiqueta_email" => "Correo electrónico",
        "etiqueta_fecha" => "Recibida",
        "etiqueta_url" => "Página",
        "automatico" => "Notificación automática",
        "ir_web" => "Ir a la web",
        "despedida" => "Un saludo,",
        "aviso_automatico" => "Este correo se ha generado automáticamente desde el formulario de reservas.",
    ],
    "eu" => [
        "personas" => "Aukeratu 1 eta %d pertsona artean. Talde handiagoetarako, deitu iezaguzu.",
        "dia" => "Aukeratu egun baliodun bat.",
        "antelacion" => "Webgunetik gutxienez %s aurrerapenarekin erreserbatu behar da. Lehenago bada, deitu iezaguzu.",
        "antelacion_1" => "egun bateko",
        "antelacion_n" => "%d eguneko",
        "dia_cerrado" => "Egun horretan itxita gaude. Aukeratu beste bat, mesedez.",
        "hora" => "Aukeratu egun horretarako ordu erabilgarrietako bat.",
        "nombre" => "Idatzi zure izena (2 eta 40 karaktere artean).",
        "telefono" => "Idatzi baliozko telefono bat.",
        "correo" => "Ezin izan da erreserba bidali.",
        "ok" => "Eskerrik asko, %s. Zure eskaera jaso dugu; deituko dizugu berresteko.",
        "asunto" => "Erreserba-eskaera: %s, %s %s (%d pertsona)",
        "aviso" => "Erreserba-eskaera berria webgunetik.",
        "explicacion" => "Norbaitek mahaia eskatu du erreserben formularioaren bidez. Deitu berresteko.",
        "contexto" => "Erreserba-eskaera:",
        "razon" => "Hauek dira erreserbaren datuak.",
        "responder" => "Deitu bezeroari mahaia berresteko.",
        "resumen" => "Pertsonak: %d\nEguna: %s\nOrdua: %s",
        "texto" => "Erreserba-eskaera: %s\nTelefonoa: %s\nPertsonak: %d\nEguna: %s\nOrdua: %s\nJasoa: %s",
        "etiqueta_consulta" => "Web-erreserba",
        "etiqueta_mensaje" => "Erreserba",
        "etiqueta_web" => "Webgunea",
        "etiqueta_nombre" => "Izena",
        "etiqueta_telefono" => "Telefonoa",
        "etiqueta_email" => "Helbide elektronikoa",
        "etiqueta_fecha" => "Jasoa",
        "etiqueta_url" => "Orria",
        "automatico" => "Jakinarazpen automatikoa",
        "ir_web" => "Webgunera joan",
        "despedida" => "Agur bero bat,",
        "aviso_automatico" => "Mezu hau erreserben formulariotik automatikoki sortu da.",
    ],
];
$copy = $copys[$lang];

// 2. Validar. Las mismas reglas que aplica el JS, por si se salta el navegador.
if ($personas < 1 || $personas > $bitacora["personas_max"]) {
    enviarRespuestaAsincrona(sprintf($copy["personas"], $bitacora["personas_max"]), true, "personas");
}

// Fechas en la zona de Donostia, no en la del servidor.
$fechaReserva = DateTimeImmutable::createFromFormat("!Y-m-d", $dia, bitacora_zona());
$hoy = bitacora_hoy();
$antelacion = max(0, (int) ($bitacora["antelacion_dias"] ?? 0));

if ($fechaReserva === false || $fechaReserva->format("Y-m-d") !== $dia) {
    enviarRespuestaAsincrona($copy["dia"], true, "dia");
}

// Antelación mínima (1 = desde mañana): para antes, el cliente tiene que llamar.
if ($fechaReserva < $hoy->modify("+{$antelacion} days")) {
    $plazo = $antelacion === 1 ? $copy["antelacion_1"] : sprintf($copy["antelacion_n"], $antelacion);
    enviarRespuestaAsincrona(sprintf($copy["antelacion"], $plazo), true, "dia");
}

$tramosDia = $bitacora["tramos"][(int) $fechaReserva->format("w")] ?? [];

if ($tramosDia === []) {
    enviarRespuestaAsincrona($copy["dia_cerrado"], true, "dia");
}

$aMinutos = static function (string $h): int {
    [$horas, $minutos] = array_map("intval", explode(":", $h));
    return $horas * 60 + $minutos;
};

$horaValida = in_array($hora, $bitacora["horas_reserva"], true);

if ($horaValida) {
    $minutosHora = $aMinutos($hora);
    $horaValida = false;

    foreach ($tramosDia as [$apertura, $cierre]) {
        // Última mesa una hora antes de cerrar.
        if ($minutosHora >= $aMinutos($apertura) && $minutosHora <= $aMinutos($cierre) - 60) {
            $horaValida = true;
        }
    }

    if ($horaValida && $fechaReserva == $hoy) {
        $momento = new DateTimeImmutable("now", bitacora_zona());
        $ahora = (int) $momento->format("G") * 60 + (int) $momento->format("i");
        $horaValida = $minutosHora > $ahora + 30;
    }
}

if (!$horaValida) {
    enviarRespuestaAsincrona($copy["hora"], true, "hora");
}

if (comprobarVacio($nombre) || comprobarCaracteres($nombre, 2, 40)) {
    enviarRespuestaAsincrona($copy["nombre"], true, "nombre");
}

if (!preg_match('/^[0-9 +]{9,15}$/', $telefono)) {
    enviarRespuestaAsincrona($copy["telefono"], true, "telefono");
}

// 3. Guardar la reserva para el panel /admin/reservas.
$guardada = reserva_anadir([
    "dia" => $dia,
    "hora" => $hora,
    "personas" => $personas,
    "nombre" => $nombre,
    "telefono" => $telefono,
    "lang" => $lang,
]);

if (!$guardada) {
    error_log("reserva: no se ha podido guardar en App/storage/reservas.json.");
}

// 4. Preparar el correo con la plantilla de artForm02.
$html = file_get_contents($basePath . "/App/app/templates/artForm02.html");

if (!is_string($html)) {
    error_log("reserva: no se ha podido leer la plantilla de correo.");

    if ($guardada) {
        enviarRespuestaAsincrona(sprintf($copy["ok"], $nombre), false, $nombre);
    }

    enviarRespuestaAsincrona($copy["correo"], true, "envio");
}

$diaTexto = $fechaReserva->format("d/m/Y");
$nombreAsunto = str_replace(["\r", "\n"], " ", $nombre);
$web = app_url($lang === "eu" ? "/eu/harremanetarako" : "/es/contacto");
$resumen = sprintf($copy["resumen"], $personas, $diaTexto, $hora);
$asunto = sprintf($copy["asunto"], $nombreAsunto, $diaTexto, $hora, $personas);

$vars = [
    "{lang}" => e($lang),
    "{logo_alt}" => e($bitacora["nombre"]),
    "{automatico}" => e($copy["automatico"]),
    "{etiqueta_consulta}" => e($copy["etiqueta_consulta"]),
    "{etiqueta_web}" => e($copy["etiqueta_web"]),
    "{etiqueta_nombre}" => e($copy["etiqueta_nombre"]),
    "{etiqueta_telefono}" => e($copy["etiqueta_telefono"]),
    "{etiqueta_email}" => e($copy["etiqueta_email"]),
    "{etiqueta_mensaje}" => e($copy["etiqueta_mensaje"]),
    "{etiqueta_fecha}" => e($copy["etiqueta_fecha"]),
    "{etiqueta_url}" => e($copy["etiqueta_url"]),
    "{ir_web}" => e($copy["ir_web"]),
    "{despedida}" => e($copy["despedida"]),
    "{firma}" => e($bitacora["nombre"]),
    "{aviso_automatico}" => e($copy["aviso_automatico"]),
    "{web}" => e($web),
    "{url}" => e($web),
    "{asunto}" => e($asunto),
    "{aviso}" => e($copy["aviso"]),
    "{explicacion}" => e($copy["explicacion"]),
    "{contexto}" => e($copy["contexto"]),
    "{razon}" => e($copy["razon"]),
    "{nombre}" => e($nombre),
    "{telefono}" => e($telefono),
    "{email}" => "—",
    "{mensaje}" => nl2br(e($resumen)),
    "{responder}" => e($copy["responder"]),
    "{fecha}" => e($fecha),
];

$cuerpo = str_replace(array_keys($vars), array_values($vars), $html);
$cuerpoTexto = sprintf($copy["texto"], $nombre, $telefono, $personas, $diaTexto, $hora, $fecha);

$correoEmisor = env("EMAIL_WEB", "");
$nombreEmisor = $bitacora["nombre"];
$correoDestinatario = env("EMAIL_ADMIN", "");
$nombreDestinatario = $bitacora["nombre"];
$correoResponderA = null;
$nombreResponderA = null;

include $basePath . "/App/app/envioPhpMailer.php";

if (!$envioCorreoOk) {
    error_log("reserva: no se ha enviado el aviso por correo. " . ($envioCorreoError ?? "Sin detalle."));

    if (!$guardada) {
        enviarRespuestaAsincrona($copy["correo"], true, "envio");
    }
}

enviarRespuestaAsincrona(sprintf($copy["ok"], $nombre), false, $nombre);
