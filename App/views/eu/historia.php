<?php
require_once app_path("includes/fechas.php");
$historia = require app_path("includes/datos/historia.php");
// Próximos eventos: los momentos con fecha posterior a hoy.
$proximos = array_values(array_filter($historia, static fn($momento) => historia_es_futuro($momento)));
$lang = "eu";
?>
<!doctype html>
<html lang="eu">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/eu/historia-eta-ekitaldiak")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/historia-y-eventos")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/historia-eta-ekitaldiak")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/historia-y-eventos")) ?>" />
        <title>Bitácoraren historia eta ekitaldiak, jatetxea Donostian</title>
        <meta
            name="description"
            content="2008tik Donostian: ezagutu Bitácoraren historia korapiloz betetako soka batean, hona ekarri gaituzten une guztiak eta datozen hurrengo ekitaldiak."
        />
        <meta name="robots" content="index, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Bitácoraren historia eta ekitaldiak, jatetxea Donostian" />
        <meta property="og:description" content="Hona ekarri gaituzten uneetan zeharreko ibilbidea." />
        <meta property="og:url" content="<?= e(app_url("/eu/historia-eta-ekitaldiak")) ?>" />
        <meta property="og:image" content="<?= e(app_url("assets/img/bitacora/portada-pintxos.jpg")) ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Historia eta ekitaldiak · 2008tik</p>
                    <h1 class="header04__title">Mahai bakoitzak bere historia du.</h1>
                    <p class="entradilla header04__entradilla">Hona ekarri gaituzten uneetan zeharreko ibilbidea.</p>
                </div>
            </div>
        </header>

        <main id="contenido">
            <section class="banda fondoEscama" aria-labelledby="historia-proximos-eu">
                <div class="banda__inner moduloPizarra01">
                    <div class="moduloPizarra01__cabeza">
                        <h2 class="moduloPizarra01__titulo" id="historia-proximos-eu">Hurrengo<br />ekitaldiak</h2>
                        <p class="moduloPizarra01__nota">Norabide finkoa.</p>
                    </div>
                    <?php if ($proximos === []): ?>
                        <p class="moduloPizarra01__vacio">Oraingoz ez dago ekitaldirik iragarrita.</p>
                    <?php else: ?>
                        <div class="moduloPizarra01__lista">
                            <?php foreach ($proximos as $i => $evento): ?>
                                <article class="moduloPizarra01__evento" aria-labelledby="evento-eu-<?= $i ?>">
                                    <p class="moduloPizarra01__fecha">
                                        <time datetime="<?= e($evento["fecha"]) ?>"><?= e(historia_fecha_visible($evento["fecha"], "eu")) ?></time>
                                    </p>
                                    <h3 class="moduloPizarra01__eventoTitulo" id="evento-eu-<?= $i ?>">
                                        <?= e($evento["eu"]["titulo"]) ?>
                                        <?php if (!empty($evento["pendiente"])): ?>
                                            <span class="moduloPizarra01__etiqueta">Osatzeke</span>
                                        <?php endif; ?>
                                    </h3>
                                    <p class="moduloPizarra01__texto"><?= e($evento["eu"]["texto"]) ?></p>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <?php require app_path("includes/modulos/artLineaTiempo02.php"); ?>
        </main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
