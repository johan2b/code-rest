<?php
require_once app_path("includes/fechas.php");
$historia = require app_path("includes/datos/historia.php");
// Próximos eventos: los momentos con fecha posterior a hoy.
$proximos = array_values(array_filter($historia, static fn($momento) => historia_es_futuro($momento)));
$lang = "es";
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/es/historia-y-eventos")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/historia-y-eventos")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/historia-eta-ekitaldiak")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/historia-y-eventos")) ?>" />
        <title>Historia y eventos de Bitácora, restaurante en Donostia</title>
        <meta
            name="description"
            content="Desde 2008 en Donostia: recorre la historia de Bitácora sobre una cuerda con nudos, los momentos que nos han traído hasta aquí y los próximos eventos."
        />
        <meta name="robots" content="index, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Historia y eventos de Bitácora, restaurante en Donostia" />
        <meta property="og:description" content="Un recorrido por los momentos que nos han traído hasta aquí." />
        <meta property="og:url" content="<?= e(app_url("/es/historia-y-eventos")) ?>" />
        <meta property="og:image" content="<?= e(app_url("assets/img/bitacora/portada-pintxos.jpg")) ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Historia y eventos · desde 2008</p>
                    <h1 class="header04__title">Cada mesa tiene una historia.</h1>
                    <p class="entradilla header04__entradilla">Un recorrido por los momentos que nos han traído hasta aquí.</p>
                </div>
            </div>
        </header>

        <main id="contenido">
            <section class="banda fondoEscama" aria-labelledby="historia-proximos-es">
                <div class="banda__inner moduloPizarra01">
                    <div class="moduloPizarra01__cabeza">
                        <h2 class="moduloPizarra01__titulo" id="historia-proximos-es">Próximos<br />eventos</h2>
                        <p class="moduloPizarra01__nota">Rumbo fijo.</p>
                    </div>
                    <?php if ($proximos === []): ?>
                        <p class="moduloPizarra01__vacio">Por ahora no hay eventos anunciados.</p>
                    <?php else: ?>
                        <div class="moduloPizarra01__lista">
                            <?php foreach ($proximos as $i => $evento): ?>
                                <article class="moduloPizarra01__evento" aria-labelledby="evento-es-<?= $i ?>">
                                    <p class="moduloPizarra01__fecha">
                                        <time datetime="<?= e($evento["fecha"]) ?>"><?= e(historia_fecha_visible($evento["fecha"], "es")) ?></time>
                                    </p>
                                    <h3 class="moduloPizarra01__eventoTitulo" id="evento-es-<?= $i ?>">
                                        <?= e($evento["es"]["titulo"]) ?>
                                        <?php if (!empty($evento["pendiente"])): ?>
                                            <span class="moduloPizarra01__etiqueta">Por completar</span>
                                        <?php endif; ?>
                                    </h3>
                                    <p class="moduloPizarra01__texto"><?= e($evento["es"]["texto"]) ?></p>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <?php require app_path("includes/modulos/artLineaTiempo02.php"); ?>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
