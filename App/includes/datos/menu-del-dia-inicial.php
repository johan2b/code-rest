<?php
// Menú inicial (platos de ejemplo). Solo se usa mientras no se haya guardado
// ningún menú desde el panel /admin/menu (ver App/includes/menu.php).
// Platos solo en castellano: la vista en euskera los muestra igual.
// Precio: texto como "15,50" o null si no se muestra.

$primeros = [
    "Ensalada templada de txipis y langostinos",
    "Risotto de hongos",
    "Crema de verduras de temporada",
    "Ensaladilla rusa",
];

$segundos = [
    "Merluza a la plancha sobre cama de patata panadera",
    "Bacalao a la portuguesa",
    "Entrecot a la plancha con patatas fritas",
    "Pescado del día",
];

$postres = ["Postres de la casa"];

return [
    "diario" => [
        "precio" => null,
        "primeros" => $primeros,
        "segundos" => $segundos,
        "postres" => $postres,
        "bebidas" => ["Agua", "Vino tinto de la casa", "Vino blanco de la casa", "Cerveza", "Sidra"],
    ],
    "finde" => [
        "precio" => null,
        "primeros" => $primeros,
        "segundos" => $segundos,
        "postres" => $postres,
    ],
];
