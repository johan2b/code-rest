<?php
// artLineaTiempo01: la historia de [Nombre] sobre una cuerda con nudos.
// Requiere $lang ("es" | "eu"). Momentos: App/includes/datos/historia.php.
// _artLineaTiempo01.js separa pasado y futuro y monta los tramos de escritorio.
$historia = require app_path("includes/datos/historia.php");
$historiaTextos = [
    "es" => [
        "titulo" => "La historia de [Nombre]",
        "subtitulo" => "Una cuerda que une cada momento de nuestra historia",
        "foto" => "Foto",
        "foto_pendiente" => "Foto pendiente: %s",
        "por_completar" => "Por completar",
        "hoy" => "HOY",
        "proximos" => "Próximos eventos",
        "proximo" => "Próximo",
        "hoy_boton" => "Hoy",
        "volver" => "Volver a hoy",
        "atras" => "Mirar atrás",
        "rumbo" => "Seguir rumbo",
        "nav" => "Recorrer la historia",
        "barquero" => "Barquero de [Nombre]: seguimos navegando",
        "meses" => ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sept", "oct", "nov", "dic"],
    ],
    "eu" => [
        "titulo" => "[Nombre]-ren historia",
        "subtitulo" => "Gure historiako une bakoitza lotzen duen soka",
        "foto" => "Argazkia",
        "foto_pendiente" => "Argazkia falta da: %s",
        "por_completar" => "Osatzeke",
        "hoy" => "GAUR",
        "proximos" => "Hurrengo ekitaldiak",
        "proximo" => "Laster",
        "hoy_boton" => "Gaur",
        "volver" => "Itzuli gaurera",
        "atras" => "Begiratu atzera",
        "rumbo" => "Jarraitu norabidea",
        "nav" => "Historian zehar ibili",
        "barquero" => "[Nombre]-ko txalupazaina: nabigatzen jarraitzen dugu",
        "meses" => ["urt.", "ots.", "mar.", "api.", "mai.", "eka.", "uzt.", "abu.", "ira.", "urr.", "aza.", "abe."],
    ],
][$lang];

// 2008-10-08 → «08 oct 2008» / «2008ko urr. 08». Solo el año → «2027».
$fechaVisible = static function (string $fecha) use ($historiaTextos, $lang): string {
    if (preg_match('/^\d{4}$/', $fecha)) {
        return $fecha;
    }
    [$anio, $mes, $dia] = explode("-", $fecha);
    $nombreMes = $historiaTextos["meses"][(int) $mes - 1];

    return $lang === "eu" ? "{$anio}ko {$nombreMes} {$dia}" : "{$dia} {$nombreMes} {$anio}";
};
?>
<section
    class="artLineaTiempo01"
    aria-labelledby="historia-titulo-<?= e($lang) ?>"
    data-art-linea-tiempo01
    data-etiqueta-hoy="<?= e($historiaTextos["hoy"]) ?>"
    data-etiqueta-proximos="<?= e($historiaTextos["proximos"]) ?>"
    data-etiqueta-proximo="<?= e($historiaTextos["proximo"]) ?>"
    data-etiqueta-hoy-boton="<?= e($historiaTextos["hoy_boton"]) ?>"
    data-etiqueta-volver="<?= e($historiaTextos["volver"]) ?>"
    data-etiqueta-barquero="<?= e($historiaTextos["barquero"]) ?>"
>
    <div class="artLineaTiempo01__cabeza">
        <h2 class="artLineaTiempo01__titulo" id="historia-titulo-<?= e($lang) ?>"><span><?= e($historiaTextos["titulo"]) ?></span></h2>
        <p><?= e($historiaTextos["subtitulo"]) ?></p>
    </div>

    <div class="artLineaTiempo01__zona">
        <div class="artLineaTiempo01__cuerda" aria-hidden="true"></div>
        <ol class="artLineaTiempo01__lista" role="list">
            <?php foreach ($historia as $i => $momento): ?>
                <?php
                $textoMomento = $momento[$lang];
                $pendiente = !empty($momento["pendiente"]);
                $idMomento = "momento-" . $lang . "-" . $i;
                $etiquetaFoto = sprintf($historiaTextos["foto_pendiente"], $pendiente ? $fechaVisible($momento["fecha"]) : $textoMomento["titulo"]);
                ?>
                <li class="artLineaTiempo01__item<?= $pendiente ? " artLineaTiempo01__item--pendiente" : "" ?>" data-fecha="<?= e($momento["fecha"]) ?>">
                    <article class="artLineaTiempo01__momento" aria-labelledby="<?= e($idMomento) ?>">
                        <svg class="artLineaTiempo01__nudo" viewBox="0 0 38 38" aria-hidden="true">
                            <g fill="#c8b28a" stroke="#8a7356" stroke-width="1.4">
                                <ellipse cx="19" cy="19" rx="15" ry="8" />
                                <ellipse cx="19" cy="19" rx="8" ry="15" />
                                <ellipse cx="19" cy="19" rx="13" ry="8" transform="rotate(45 19 19)" />
                                <ellipse cx="19" cy="19" rx="13" ry="8" transform="rotate(-45 19 19)" />
                                <circle cx="19" cy="19" r="5" />
                            </g>
                        </svg>
                        <p class="artLineaTiempo01__fecha">
                            <time datetime="<?= e($momento["fecha"]) ?>"><?= e($fechaVisible($momento["fecha"])) ?></time>
                        </p>
                        <h3 class="artLineaTiempo01__momentoTitulo" id="<?= e($idMomento) ?>">
                            <?= e($textoMomento["titulo"]) ?>
                            <?php if ($pendiente): ?>
                                <span class="artLineaTiempo01__etiqueta artLineaTiempo01__etiqueta--pendiente"><?= e($historiaTextos["por_completar"]) ?></span>
                            <?php endif; ?>
                        </h3>
                        <p class="artLineaTiempo01__texto"><?= e($textoMomento["texto"]) ?></p>
                        <?php if (!empty($momento["foto"])): ?>
                            <img
                                src="<?= asset("assets/img/bitacora/eventos/" . $momento["foto"]) ?>"
                                alt="<?= e($momento["alt"][$lang] ?? "") ?>"
                                width="1000"
                                height="522"
                                loading="lazy"
                                decoding="async"
                            />
                        <?php else: ?>
                            <div
                                class="moduloFotoPendiente01"
                                role="img"
                                aria-label="<?= e($etiquetaFoto) ?>"
                                data-texto="<?= e($historiaTextos["foto"]) ?>"
                            ></div>
                        <?php endif; ?>
                    </article>
                </li>
            <?php endforeach; ?>
        </ol>
        <img class="artLineaTiempo01__barquero" src="<?= asset("assets/img/bitacora/bitacora-simbolo-tinta.svg") ?>" alt="" width="140" height="118" />
    </div>

    <nav class="artLineaTiempo01__navegar" aria-label="<?= e($historiaTextos["nav"]) ?>" hidden>
        <button class="atras" type="button" data-tiempo="atras">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" /></svg>
            <?= e($historiaTextos["atras"]) ?>
        </button>
        <button class="hoy" type="button" data-tiempo="hoy"><?= e($historiaTextos["hoy_boton"]) ?></button>
        <button class="rumbo" type="button" data-tiempo="rumbo">
            <?= e($historiaTextos["rumbo"]) ?>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
        </button>
    </nav>
</section>
