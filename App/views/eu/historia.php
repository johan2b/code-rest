<?php $lang = "eu"; ?>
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
        <meta name="theme-color" content="#1a4fa3" />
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
                <p class="rotulo header03__eyebrow">Historia eta ekitaldiak</p>
                <h1 class="header03__title">Mahai bakoitzak bere historia du.</h1>
                <p class="header03__text">Hona ekarri gaituzten uneetan zeharreko ibilbidea.</p>
            </div>
        </header>

        <main id="contenido">
            <?php require app_path("includes/modulos/artLineaTiempo01.php"); ?>
        </main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
