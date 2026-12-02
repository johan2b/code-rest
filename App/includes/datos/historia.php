<?php
// Momentos de la historia y próximos eventos.
// Para añadir uno, copia un bloque y cambia "fecha" (AAAA-MM-DD o solo AAAA).
// Lo que tenga fecha posterior a hoy pasa solo a «Próximos eventos».
//
// PENDIENTE: los momentos con "pendiente" => true no tienen todavía título ni texto
// reales; se muestran con la etiqueta «Por completar». Al escribirlos, quita esa clave.
// Fotos: guárdalas en public/assets/img/bitacora/eventos/AAAA-MM-DD.jpg y escribe aquí
// "foto" => "AAAA-MM-DD.jpg" y su "alt" en los dos idiomas. Sin foto se ve un hueco gris.

$pendienteEs = ["titulo" => "Título del evento", "texto" => "Qué pasó, quién estuvo y por qué lo recordamos."];
$pendienteEu = ["titulo" => "Ekitaldiaren izenburua", "texto" => "Zer gertatu zen, nor egon zen eta zergatik gogoratzen dugun."];

return [
    [
        "fecha" => "2008-10-08",
        "es" => ["titulo" => "El punto de origen", "texto" => "Abrimos las puertas del Bitácora."],
        "eu" => ["titulo" => "Abiapuntua", "texto" => "Bitácoraren ateak ireki genituen."],
    ],
    [
        "fecha" => "2009-10-08",
        "es" => ["titulo" => "Primer cumpleaños", "texto" => "Celebramos nuestro primer año."],
        "eu" => ["titulo" => "Lehen urtebetetzea", "texto" => "Gure lehen urtea ospatu genuen."],
    ],
    ["fecha" => "2010-02-12", "pendiente" => true, "es" => $pendienteEs, "eu" => $pendienteEu],
    ["fecha" => "2011-09-11", "pendiente" => true, "es" => $pendienteEs, "eu" => $pendienteEu],
    ["fecha" => "2012-06-14", "pendiente" => true, "es" => $pendienteEs, "eu" => $pendienteEu],
    ["fecha" => "2015-08-06", "pendiente" => true, "es" => $pendienteEs, "eu" => $pendienteEu],
    ["fecha" => "2026-05-07", "pendiente" => true, "es" => $pendienteEs, "eu" => $pendienteEu],
    [
        "fecha" => "2026-10-08",
        "es" => [
            "titulo" => "Cumpleaños 18",
            "texto" =>
                "Con Radio Rebelde cantando en vivo y pintxos creados para la ocasión, celebramos el cumpleaños número 18 del restaurante.",
        ],
        "eu" => [
            "titulo" => "18. urtebetetzea",
            "texto" =>
                "Radio Rebelde zuzenean abesten eta egunerako sortutako pintxoekin, jatetxearen 18. urtebetetzea ospatu genuen.",
        ],
    ],
    [
        "fecha" => "2026-12-22",
        "pendiente" => true,
        "es" => ["titulo" => "Título del evento", "texto" => "Qué celebramos, a qué hora y si hace falta reservar."],
        "eu" => ["titulo" => "Ekitaldiaren izenburua", "texto" => "Zer ospatuko dugun, zer ordutan eta erreserbatu behar den."],
    ],
    [
        "fecha" => "2027",
        "es" => [
            "titulo" => "087° 00′ 00″ (−3°)",
            "texto" => "Seguimos navegando sin soltar el cabo que nos une a nuestro origen.",
        ],
        "eu" => [
            "titulo" => "087° 00′ 00″ (−3°)",
            "texto" => "Nabigatzen jarraitzen dugu, jatorriarekin lotzen gaituen soka askatu gabe.",
        ],
    ],
];
