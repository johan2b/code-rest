<?php
// Reservas recibidas desde el formulario artReserva01 (POST /app/reserva).
// Se guardan en App/storage/reservas.json (privado) para verlas en /admin/reservas.
// Cada reserva: id, creada, dia (Y-m-d), hora, personas, nombre, telefono, lang, estado.
// Se borran solas RESERVAS_CONSERVAR_DIAS después de su fecha (ver política de privacidad).

require_once app_path("includes/fechas.php");

const RESERVAS_CONSERVAR_DIAS = 30;
const RESERVAS_ESTADOS = [
    "pendiente" => "Pendiente de confirmar",
    "confirmada" => "Confirmada",
    "cancelada" => "Cancelada",
];

function reservas_archivo(): string
{
    return app_path("storage/reservas.json");
}

function reservas_leer(): array
{
    $datos = json_decode((string) @file_get_contents(reservas_archivo()), true);

    return is_array($datos) ? $datos : [];
}

// Lee, modifica y escribe con el archivo bloqueado: dos reservas que llegan a la
// vez no se pisan. $cambio recibe el array de reservas y devuelve el nuevo.
function reservas_modificar(callable $cambio): bool
{
    $carpeta = dirname(reservas_archivo());

    if (!is_dir($carpeta) && !mkdir($carpeta, 0775, true)) {
        return false;
    }

    $archivo = @fopen(reservas_archivo(), "c+");

    if ($archivo === false || !flock($archivo, LOCK_EX)) {
        return false;
    }

    $datos = json_decode((string) stream_get_contents($archivo), true);
    $reservas = $cambio(is_array($datos) ? $datos : []);

    // Limpieza: fuera las reservas cuya fecha pasó hace más de RESERVAS_CONSERVAR_DIAS.
    $limite = bitacora_hoy()->modify("-" . RESERVAS_CONSERVAR_DIAS . " days")->format("Y-m-d");
    $reservas = array_filter($reservas, static fn($reserva) => ($reserva["dia"] ?? "") >= $limite);

    $json = json_encode($reservas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $ok = $json !== false && ftruncate($archivo, 0) && rewind($archivo) && fwrite($archivo, $json) !== false;

    fflush($archivo);
    flock($archivo, LOCK_UN);
    fclose($archivo);

    return $ok;
}

function reserva_anadir(array $reserva): bool
{
    $id = bin2hex(random_bytes(8));
    $reserva = [
        "id" => $id,
        "creada" => (new DateTimeImmutable("now", bitacora_zona()))->format("c"),
        "estado" => "pendiente",
    ] + $reserva;

    return reservas_modificar(static function (array $reservas) use ($id, $reserva) {
        $reservas[$id] = $reserva;
        return $reservas;
    });
}

function reserva_cambiar_estado(string $id, string $estado): bool
{
    if (!isset(RESERVAS_ESTADOS[$estado])) {
        return false;
    }

    $encontrada = false;
    $ok = reservas_modificar(static function (array $reservas) use ($id, $estado, &$encontrada) {
        if (isset($reservas[$id])) {
            $reservas[$id]["estado"] = $estado;
            $encontrada = true;
        }
        return $reservas;
    });

    return $ok && $encontrada;
}

// Reservas agrupadas por día y ordenadas por hora.
// $vista "proximas": de hoy en adelante; "pasadas": anteriores a hoy (la más reciente primero).
function reservas_por_dia(string $vista): array
{
    $hoy = bitacora_hoy()->format("Y-m-d");
    $reservas = array_filter(
        reservas_leer(),
        static fn($reserva) => $vista === "pasadas" ? $reserva["dia"] < $hoy : $reserva["dia"] >= $hoy,
    );

    usort($reservas, static fn($a, $b) => [$a["dia"], $a["hora"], $a["creada"]] <=> [$b["dia"], $b["hora"], $b["creada"]]);

    $dias = [];
    foreach ($reservas as $reserva) {
        $dias[$reserva["dia"]][] = $reserva;
    }

    return $vista === "pasadas" ? array_reverse($dias, true) : $dias;
}
