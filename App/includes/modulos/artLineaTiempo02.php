<?php
// artLineaTiempo02: la historia de Bitácora sobre una cuerda con nudos.
// Requiere $lang ("es" | "eu"). Momentos: App/includes/datos/historia.php.
// Orden de la pista: momentos pasados → marca HOY → momentos futuros
// («Próximo», estilo pizarra) → barquero. Lo decide PHP con la fecha de
// Donostia, así la lista se lee entera (en vertical) también sin JavaScript.
// En escritorio, _artLineaTiempo02.js convierte la pista en una cuerda
// horizontal que se arrastra con GSAP (Draggable + InertiaPlugin).
require_once app_path("includes/fechas.php");
$historia = require app_path("includes/datos/historia.php");
$historiaHoy = bitacora_hoy();
$historiaTextos = [
    "es" => [
        "titulo" => "La historia del Bitácora",
        "subtitulo" => "Una cuerda que une cada momento de nuestra historia.",
        "foto" => "Foto",
        "foto_pendiente" => "Foto pendiente: %s",
        "por_completar" => "Por completar",
        "hoy" => "HOY",
        "proximo" => "Próximo",
        "hoy_boton" => "Hoy",
        "atras" => "Mirar atrás",
        "rumbo" => "Seguir rumbo",
        "nav" => "Recorrer la historia",
        "zona" => "Línea de tiempo: arrastra la cuerda o usa las flechas del teclado",
        "ayuda" => "Arrastra la cuerda y suéltala: sigue un poco por inercia y se detiene en el primer y el último momento.",
        "navegando" => "Seguimos navegando.",
    ],
    "eu" => [
        "titulo" => "Bitácoraren historia",
        "subtitulo" => "Gure historiako une bakoitza lotzen duen soka.",
        "foto" => "Argazkia",
        "foto_pendiente" => "Argazkia falta da: %s",
        "por_completar" => "Osatzeke",
        "hoy" => "GAUR",
        "proximo" => "Laster",
        "hoy_boton" => "Gaur",
        "atras" => "Begiratu atzera",
        "rumbo" => "Jarraitu norabidea",
        "nav" => "Historian zehar ibili",
        "zona" => "Denbora-lerroa: arrastatu soka edo erabili teklatuko geziak",
        "ayuda" => "Arrastatu soka eta askatu: inertziaz pixka bat jarraitzen du eta lehen eta azken uneetan gelditzen da.",
        "navegando" => "Nabigatzen jarraitzen dugu.",
    ],
][$lang];

$historiaPasados = array_values(array_filter($historia, static fn($m) => !historia_es_futuro($m, $historiaHoy)));
$historiaFuturos = array_values(array_filter($historia, static fn($m) => historia_es_futuro($m, $historiaHoy)));

$historiaMomento = static function (array $momento, int $i, bool $futuro) use ($historiaTextos, $lang): void {
    $textoMomento = $momento[$lang];
    $pendiente = !empty($momento["pendiente"]);
    $idMomento = "linea02-momento-" . $lang . "-" . $i;
    $fecha = historia_fecha_visible($momento["fecha"], $lang);
    $etiquetaFoto = sprintf($historiaTextos["foto_pendiente"], $fecha);
    $clases = "artLineaTiempo02__item";
    $clases .= $pendiente ? " artLineaTiempo02__item--pendiente" : "";
    $clases .= $futuro ? " artLineaTiempo02__item--futuro" : "";
    ?>
    <li class="<?= $clases ?>" data-fecha="<?= e($momento["fecha"]) ?>">
        <svg class="artLineaTiempo02__nudo" viewBox="0 0 38 38" aria-hidden="true">
            <g fill="#c8b28a" stroke="#8a7356" stroke-width="1.4">
                <ellipse cx="19" cy="19" rx="15" ry="8" />
                <ellipse cx="19" cy="19" rx="8" ry="15" />
                <ellipse cx="19" cy="19" rx="13" ry="8" transform="rotate(45 19 19)" />
                <ellipse cx="19" cy="19" rx="13" ry="8" transform="rotate(-45 19 19)" />
                <circle cx="19" cy="19" r="5" />
            </g>
        </svg>
        <article class="artLineaTiempo02__momento" aria-labelledby="<?= e($idMomento) ?>">
            <?php if ($futuro): ?>
                <p class="rotulo artLineaTiempo02__proximo"><?= e($historiaTextos["proximo"]) ?></p>
            <?php endif; ?>
            <p class="artLineaTiempo02__fecha">
                <time datetime="<?= e($momento["fecha"]) ?>"><?= e($fecha) ?></time>
            </p>
            <h3 class="artLineaTiempo02__momentoTitulo" id="<?= e($idMomento) ?>">
                <?= e($textoMomento["titulo"]) ?>
                <?php if ($pendiente): ?>
                    <span class="artLineaTiempo02__etiqueta"><?= e($historiaTextos["por_completar"]) ?></span>
                <?php endif; ?>
            </h3>
            <p class="artLineaTiempo02__texto"><?= e($textoMomento["texto"]) ?></p>
            <?php if (!empty($momento["foto"])): ?>
                <img
                    class="artLineaTiempo02__foto"
                    src="<?= asset("assets/img/bitacora/eventos/" . $momento["foto"]) ?>"
                    alt="<?= e($momento["alt"][$lang] ?? "") ?>"
                    width="1000"
                    height="522"
                    loading="lazy"
                    decoding="async"
                    draggable="false"
                />
            <?php else: ?>
                <div
                    class="moduloFotoPendiente01 moduloFotoPendiente01--escama artLineaTiempo02__foto<?= $futuro ? " moduloFotoPendiente01--pizarra" : "" ?>"
                    role="img"
                    aria-label="<?= e($etiquetaFoto) ?>"
                    data-texto="<?= e($historiaTextos["foto"]) ?>"
                ></div>
            <?php endif; ?>
        </article>
    </li>
    <?php
};
?>
<section
    class="artLineaTiempo02"
    aria-labelledby="linea02-titulo-<?= e($lang) ?>"
    data-art-linea-tiempo02
    data-etiqueta-zona="<?= e($historiaTextos["zona"]) ?>"
>
    <div class="artLineaTiempo02__cabeza">
        <h2 class="artLineaTiempo02__titulo" id="linea02-titulo-<?= e($lang) ?>"><?= e($historiaTextos["titulo"]) ?></h2>
        <p class="entradilla"><?= e($historiaTextos["subtitulo"]) ?></p>
    </div>

    <div class="artLineaTiempo02__zona">
        <ol class="artLineaTiempo02__pista" role="list">
            <?php foreach ($historiaPasados as $i => $momento) {
                $historiaMomento($momento, $i, false);
            } ?>
            <li class="artLineaTiempo02__hoy">
                <p class="artLineaTiempo02__hoyMarca"><?= e($historiaTextos["hoy"]) ?></p>
                <span class="artLineaTiempo02__hoyLinea" aria-hidden="true"></span>
                <p class="rotulo artLineaTiempo02__hoyFecha">
                    <time datetime="<?= e($historiaHoy->format("Y-m-d")) ?>"><?= e(bitacora_fecha_corta($historiaHoy, $lang)) ?></time>
                </p>
            </li>
            <?php foreach ($historiaFuturos as $i => $momento) {
                $historiaMomento($momento, count($historiaPasados) + $i, true);
            } ?>
            <li class="artLineaTiempo02__barquero">
                <img
                    class="artLineaTiempo02__barqueroImagen"
                    src="<?= asset("assets/img/bitacora/bitacora-simbolo-tinta.svg") ?>"
                    alt=""
                    width="140"
                    height="118"
                    draggable="false"
                />
                <p class="artLineaTiempo02__navegando"><?= e($historiaTextos["navegando"]) ?></p>
            </li>
        </ol>
    </div>

    <nav class="artLineaTiempo02__navegar" aria-label="<?= e($historiaTextos["nav"]) ?>" hidden>
        <button class="boton boton--secundario" type="button" data-tiempo="atras">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" /></svg>
            <?= e($historiaTextos["atras"]) ?>
        </button>
        <button class="boton artLineaTiempo02__botonHoy" type="button" data-tiempo="hoy"><?= e($historiaTextos["hoy_boton"]) ?></button>
        <button class="boton" type="button" data-tiempo="rumbo">
            <?= e($historiaTextos["rumbo"]) ?>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
        </button>
    </nav>
    <p class="artLineaTiempo02__ayuda" hidden><?= e($historiaTextos["ayuda"]) ?></p>
</section>
