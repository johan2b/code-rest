<?php $lang = "eu"; ?>
<!doctype html>
<html lang="eu">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/eu/eguneko-menua")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/menu-del-dia")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/eguneko-menua")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/menu-del-dia")) ?>" />
        <title>Eguneko menua eta asteburuko menua Donostian | Bitácora</title>
        <meta
            name="description"
            content="Bitácorako eguneko menua Donostian, asteartetik ostiralera, eta asteburuko menua larunbat eta igandeetan: lehena, bigarrena eta postrea, egunero aldatzen dira."
        />
        <meta name="robots" content="index, follow" />
        <meta name="theme-color" content="#1a4fa3" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Eguneko menua eta asteburuko menua Donostian | Bitácora" />
        <meta property="og:description" content="Lehena, bigarrena eta postrea. Egunero aldatzen da." />
        <meta property="og:url" content="<?= e(app_url("/eu/eguneko-menua")) ?>" />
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
                <p class="rotulo header03__eyebrow">Eguneko menua</p>
                <h1 class="header03__title">Gaur mahaian.</h1>
                <p class="header03__text">Lehena, bigarrena eta postrea. Egunero aldatzen da.</p>
            </div>
        </header>

        <main id="contenido">
            <div class="menu-pagina" data-sect06-menus>
                <?php require app_path("includes/modulos/sect06.php"); ?>
                <p class="moduloAviso01" data-sect06-aviso role="status" hidden></p>
                <div class="menu-pagina__acciones">
                    <a class="boton" href="<?= url("/eu/harremanetarako") ?>#reservar" data-sect06-reservar title="Erreserbatu mahaia Bitácoran">Erreserbatu gaurko</a>
                    <a class="boton boton--secundario" href="<?= url("/eu/karta") ?>" title="Bitácorako karta osoa">Ikusi karta osoa</a>
                </div>
            </div>
        </main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
