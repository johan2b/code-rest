<?php
// Funciones de fecha y hora compartidas por las vistas y módulos de [Nombre].
// Se cargan con require_once: inicio, menú, historia, contacto y showroom.
// Todas usan la hora de Donostia, aunque el servidor esté en otra zona.

if (!function_exists("bitacora_hoy")) {
    function bitacora_zona(): DateTimeZone
    {
        return new DateTimeZone("Europe/Madrid");
    }

    // Hoy a las 00:00 en Donostia.
    function bitacora_hoy(): DateTimeImmutable
    {
        return new DateTimeImmutable("today", bitacora_zona());
    }

    function bitacora_meses(string $lang): array
    {
        return $lang === "eu"
            ? ["urt.", "ots.", "mar.", "api.", "mai.", "eka.", "uzt.", "abu.", "ira.", "urr.", "aza.", "abe."]
            : ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sept", "oct", "nov", "dic"];
    }

    // 0 = domingo … 6 = sábado, como date("w") y Date.getDay().
    function bitacora_dias(string $lang): array
    {
        return $lang === "eu"
            ? ["igandea", "astelehena", "asteartea", "asteazkena", "osteguna", "ostirala", "larunbata"]
            : ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];
    }

    // «2 dic 2026» / «2026ko abe. 2».
    function bitacora_fecha_corta(DateTimeImmutable $fecha, string $lang, bool $conAnio = true): string
    {
        $dia = (int) $fecha->format("j");
        $mes = bitacora_meses($lang)[(int) $fecha->format("n") - 1];
        $anio = $fecha->format("Y");

        if ($lang === "eu") {
            return $conAnio ? "{$anio}ko {$mes} {$dia}" : "{$mes} {$dia}";
        }

        return $conAnio ? "{$dia} {$mes} {$anio}" : "{$dia} {$mes}";
    }

    // Fechas de historia.php: «AAAA-MM-DD» o solo «AAAA» (cuenta como 1 de enero).
    function historia_fecha(string $fecha): DateTimeImmutable
    {
        $iso = preg_match('/^\d{4}$/', $fecha) ? $fecha . "-01-01" : $fecha;

        return new DateTimeImmutable($iso, bitacora_zona());
    }

    function historia_fecha_visible(string $fecha, string $lang): string
    {
        return preg_match('/^\d{4}$/', $fecha) ? $fecha : bitacora_fecha_corta(historia_fecha($fecha), $lang);
    }

    function historia_es_futuro(array $momento, ?DateTimeImmutable $hoy = null): bool
    {
        return historia_fecha($momento["fecha"]) > ($hoy ?? bitacora_hoy());
    }

    // Avance del cuaderno de bitácora en inicio (hasta 5 momentos, sin repetir):
    // los dos primeros momentos completos, el último completo ya vivido,
    // el próximo evento y el último momento de historia.php.
    function historia_avance(array $historia, ?DateTimeImmutable $hoy = null): array
    {
        $hoy ??= bitacora_hoy();
        $completosPasados = array_values(
            array_filter($historia, static fn($m) => empty($m["pendiente"]) && !historia_es_futuro($m, $hoy)),
        );
        $futuros = array_values(array_filter($historia, static fn($m) => historia_es_futuro($m, $hoy)));
        $candidatos = [
            $completosPasados[0] ?? null,
            $completosPasados[1] ?? null,
            $completosPasados[count($completosPasados) - 1] ?? null,
            $futuros[0] ?? null,
            $historia[count($historia) - 1] ?? null,
        ];
        $avance = [];

        foreach ($candidatos as $momento) {
            if ($momento !== null && !in_array($momento, $avance, true)) {
                $avance[] = $momento;
            }
        }

        usort($avance, static fn($a, $b) => historia_fecha($a["fecha"]) <=> historia_fecha($b["fecha"]));

        return $avance;
    }

    // «24:00» se escribe «00:00».
    function bitacora_hora_visible(string $hora): string
    {
        return $hora === "24:00" ? "00:00" : $hora;
    }

    // Primera y última hora de reserva de mediodía (antes de las 17:00).
    function bitacora_horas_comida(array $horasReserva): array
    {
        $comida = array_values(array_filter($horasReserva, static fn($hora) => $hora < "17:00"));

        return $comida === [] ? [null, null] : [$comida[0], $comida[count($comida) - 1]];
    }
}
