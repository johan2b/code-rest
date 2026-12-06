<?php
// Datos de contacto y horario de Bitácora, compartidos por las vistas es/eu,
// el pie, el formulario de reserva y su controlador (App/app/reserva.php).

$direccionMapa = "https://www.google.com/maps/search/?api=1&query=Calle+Juan+Zarag%C3%BCeta+4+20014+Donostia";

return [
    "nombre" => "Bitácora",
    "telefono" => "943 45 51 03",
    "telefono_href" => "tel:+34943455103",
    "calle" => "Calle Juan Zaragüeta, 4",
    "cp_ciudad" => "20014 Donostia",
    "mapa" => $direccionMapa,

    // Tramos de apertura por día de la semana (0 = domingo … 6 = sábado).
    // Las horas que pasan de medianoche se escriben como 24:00.
    // Lo usan la tabla de mareas, «Abierto ahora» y las horas de reserva.
    // PENDIENTE (cliente): confirmar que el lunes sigue cerrado.
    "tramos" => [
        0 => [["12:30", "23:45"]],
        1 => [],
        2 => [["12:30", "23:45"]],
        3 => [["12:30", "23:45"]],
        4 => [["12:30", "23:45"]],
        5 => [["12:30", "23:45"]],
        6 => [["12:30", "23:45"]],
    ],

    // Filas resumidas del horario (pie y «Dónde estamos»).
    // La tabla de mareas pinta una fila por día a partir de "tramos".
    "filas_horario" => [
        ["dias" => [1], "es" => "Lunes", "eu" => "Astelehena", "horas" => null],
        ["dias" => [2, 3, 4, 5, 6, 0], "es" => "Martes a domingo", "eu" => "Asteartetik igandera", "horas" => "12:30 – 23:45"],
    ],

    // Horas que se ofrecen en el formulario de reserva. La última mesa se da
    // una hora antes del cierre; el JS y el controlador descartan las demás.
    // PENDIENTE (cliente): con el cierre a las 23:45, decidir si se amplía la
    // última mesa de la cena (hoy 21:30).
    "horas_reserva" => ["13:00", "13:30", "14:00", "14:30", "15:00", "20:30", "21:00", "21:30"],
    "personas_max" => 8,

    // Días de antelación mínima para reservar desde la web (1 = desde mañana; para
    // el mismo día hay que llamar). Lo aplican el formulario y App/app/reserva.php.
    "antelacion_dias" => 1,
];
