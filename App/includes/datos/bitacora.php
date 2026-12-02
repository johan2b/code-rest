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
    // Lo usan la tabla de horario, «Abierto ahora» y las horas de reserva.
    "tramos" => [
        0 => [["12:30", "17:00"]],
        1 => [],
        2 => [["12:30", "23:00"]],
        3 => [["12:30", "23:00"]],
        4 => [["12:30", "23:00"]],
        5 => [["12:30", "24:00"]],
        6 => [["12:30", "24:00"]],
    ],

    // Filas visibles de la tabla de horario.
    "filas_horario" => [
        ["dias" => [1], "es" => "Lunes", "eu" => "Astelehena", "horas" => null],
        ["dias" => [2, 3, 4], "es" => "Martes a jueves", "eu" => "Asteartetik ostegunera", "horas" => "12:30 – 23:00"],
        ["dias" => [5, 6], "es" => "Viernes y sábado", "eu" => "Ostirala eta larunbata", "horas" => "12:30 – 00:00"],
        ["dias" => [0], "es" => "Domingo", "eu" => "Igandea", "horas" => "12:30 – 17:00"],
    ],

    // Horas que se ofrecen en el formulario de reserva. La última mesa se da
    // una hora antes del cierre; el JS y el controlador descartan las demás.
    "horas_reserva" => ["13:00", "13:30", "14:00", "14:30", "15:00", "20:30", "21:00", "21:30"],
    "personas_max" => 8,
];
