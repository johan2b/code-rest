<?php
// Menú del día (martes a viernes) y de fin de semana (sábado y domingo).
// Platos de ejemplo: se cambian aquí y aparecen en /es/menu-del-dia y /eu/eguneko-menua.
// Cada plato: [es, eu]. El precio queda pendiente hasta que se confirme.

$primeros = [
    ["Ensalada templada de txipis y langostinos", "Txipiroi eta otarrainxka entsalada epela"],
    ["Risotto de hongos", "Onddo-risottoa"],
    ["Crema de verduras de temporada", "Sasoiko barazki-krema"],
    ["Ensaladilla rusa", "Errusiar entsalada"],
];

$segundos = [
    ["Merluza a la plancha sobre cama de patata panadera", "Legatza plantxan, patata okin-erakoarekin"],
    ["Bacalao a la portuguesa", "Bakailaoa portugaldar erara"],
    ["Entrecot a la plancha con patatas fritas", "Entrekota plantxan patata frijituekin"],
    ["Pescado del día", "Eguneko arraina"],
];

$postres = [["Postres de la casa", "Etxeko postreak"]];

return [
    "diario" => [
        "precio" => null,
        "grupos" => [
            ["es" => "Primeros", "eu" => "Lehenengoak", "platos" => $primeros],
            ["es" => "Segundos", "eu" => "Bigarrenak", "platos" => $segundos],
            ["es" => "Postres", "eu" => "Postreak", "platos" => $postres],
            [
                "es" => "Bebidas",
                "eu" => "Edariak",
                "platos" => [
                    ["Agua", "Ura"],
                    ["Vino tinto de la casa", "Etxeko ardo beltza"],
                    ["Vino blanco de la casa", "Etxeko ardo zuria"],
                    ["Cerveza", "Garagardoa"],
                    ["Sidra", "Sagardoa"],
                ],
            ],
        ],
    ],
    "finde" => [
        "precio" => null,
        "grupos" => [
            ["es" => "Primeros", "eu" => "Lehenengoak", "platos" => $primeros],
            ["es" => "Segundos", "eu" => "Bigarrenak", "platos" => $segundos],
            ["es" => "Postres", "eu" => "Postreak", "platos" => $postres],
        ],
    ],
];
