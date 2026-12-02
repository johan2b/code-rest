<?php $lang = "es"; ?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/es/menu-del-dia")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/menu-del-dia")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/eguneko-menua")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/menu-del-dia")) ?>" />
        <title>Menú del día y menú de fin de semana en Donostia | Bitácora</title>
        <meta
            name="description"
            content="Menú del día de Bitácora en Donostia, de martes a viernes, y menú de fin de semana los sábados y domingos: primero, segundo y postre, cambian cada día."
        />
        <meta name="robots" content="index, follow" />
        <meta name="theme-color" content="#1a4fa3" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Menú del día y menú de fin de semana en Donostia | Bitácora" />
        <meta property="og:description" content="Primero, segundo y postre. Cambia cada día." />
        <meta property="og:url" content="<?= e(app_url("/es/menu-del-dia")) ?>" />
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
                <p class="rotulo header03__eyebrow">Menú del día</p>
                <h1 class="header03__title">Hoy en la mesa.</h1>
                <p class="header03__text">Primero, segundo y postre. Cambia cada día.</p>
            </div>
        </header>

        <main id="contenido">
            <div class="menu-pagina" data-sect06-menus>
                <?php require app_path("includes/modulos/sect06.php"); ?>
                <p class="moduloAviso01" data-sect06-aviso role="status" hidden></p>
                <div class="menu-pagina__acciones">
                    <a class="boton" href="<?= url("/es/contacto") ?>#reservar" data-sect06-reservar title="Reservar mesa en Bitácora">Reservar para hoy</a>
                    <a class="boton boton--secundario" href="<?= url("/es/carta") ?>" title="Carta completa de Bitácora">Ver la carta completa</a>
                </div>
            </div>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
