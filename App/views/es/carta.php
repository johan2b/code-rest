<?php $lang = "es"; ?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/es/carta")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/carta")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/karta")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/carta")) ?>" />
        <title>Carta de [Nombre]: pintxos, raciones, pescados y carnes</title>
        <meta
            name="description"
            content="La carta de [Nombre] en Donostia con precios: pintxos calientes, raciones, tostas, ensaladas, risotto, pescados, carnes, platos combinados y bocadillos."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="[Nombre]" />
        <meta property="og:title" content="Carta de [Nombre]: pintxos, raciones, pescados y carnes" />
        <meta property="og:description" content="Pintxos calientes, raciones, tostas, pescados, carnes y bocadillos, con precios." />
        <meta property="og:url" content="<?= e(app_url("/es/carta")) ?>" />
        <meta property="og:image" content="<?= e(app_url("assets/img/bitacora/placeholder-camaron.png")) ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

        <header class="header04 header04--compacta">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">La carta · 9 páginas</p>
                    <h1 class="header04__title">La carta.</h1>
                </div>
                <p class="entradilla header04__entradilla">Pintxos, raciones, pescados y carnes. Todo sale de nuestra cocina.</p>
            </div>
        </header>

        <main id="contenido">
            <?php require app_path("includes/modulos/artCarta01.php"); ?>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
