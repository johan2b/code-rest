<?php $lang = "es"; ?>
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
        <meta name="theme-color" content="#1a4fa3" />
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

        <header class="header03">
            <img
                class="header03__media"
                src="<?= asset("assets/img/bitacora/portada-pintxos.jpg") ?>"
                srcset="<?= asset("assets/img/bitacora/portada-pintxos-640.jpg") ?> 640w, <?= asset("assets/img/bitacora/portada-pintxos.jpg") ?> 1000w"
                sizes="100vw"
                width="1000"
                height="566"
                alt=""
                fetchpriority="high"
                decoding="async"
            />
            <div class="header03__content">
                <p class="rotulo header03__eyebrow">Historia y eventos</p>
                <h1 class="header03__title">Cada mesa tiene una historia.</h1>
                <p class="header03__text">Un recorrido por los momentos que nos han traído hasta aquí.</p>
            </div>
        </header>

        <main id="contenido">
            <?php require app_path("includes/modulos/artLineaTiempo01.php"); ?>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
