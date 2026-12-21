<?php
require_once app_path("includes/fechas.php");
$bitacora = require app_path("includes/datos/bitacora.php");
[$comidaDesde, $comidaHasta] = bitacora_horas_comida($bitacora["horas_reserva"]);
$lang = "eu";
?>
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
        <title>Eguneko menua eta asteburuko menua Donostian | [Nombre]</title>
        <meta
            name="description"
            content="[Nombre]-ko eguneko menua Donostian, asteartetik ostiralera, eta asteburuko menua larunbat eta igandeetan: lehena, bigarrena eta postrea, egunero aldatzen dira."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="[Nombre]" />
        <meta property="og:title" content="Eguneko menua eta asteburuko menua Donostian | [Nombre]" />
        <meta property="og:description" content="Lehena, bigarrena eta postrea. Egunero aldatzen da." />
        <meta property="og:url" content="<?= e(app_url("/eu/eguneko-menua")) ?>" />
        <meta property="og:image" content="<?= e(app_url("assets/img/bitacora/placeholder-camaron.png")) ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Eguneko menua</p>
                    <h1 class="header04__title">Gaur mahaian.</h1>
                    <p class="entradilla header04__entradilla">Lehena, bigarrena eta postrea. Egunero aldatzen da.</p>
                </div>
            </div>
        </header>

        <main id="contenido">
            <div data-sect08-menus>
                <div class="banda fondoEscama menu-hojas">
                    <div class="banda__inner">
                        <p class="moduloAviso01" data-sect08-aviso role="status" hidden></p>
                        <?php require app_path("includes/modulos/sect08.php"); ?>
                    </div>
                </div>

                <section class="menu-reserva" aria-labelledby="menu-reserva-eu">
                    <div class="menu-reserva__texto">
                        <h2 class="menu-reserva__titulo" id="menu-reserva-eu">Gaur gurekin bazkalduko duzu?</h2>
                        <p class="entradilla"><?php if ($comidaDesde !== null): ?>Mahaiak <?= e($comidaDesde) ?>etatik <?= e($comidaHasta) ?>etara. <?php endif; ?>Abisatu gabe ere etor zaitezke.</p>
                        <p class="menu-reserva__nota">Galdetu edozein alergenori buruz.</p>
                    </div>
                    <div class="botonera">
                        <a class="boton" href="<?= url("/eu/harremanetarako") ?>#reservar" data-sect08-reservar title="Erreserbatu mahaia [Nombre]-n">Erreserbatu gaurko</a>
                        <a class="boton boton--secundario" href="<?= url("/eu/karta") ?>" title="[Nombre]-ko karta osoa">Ikusi karta osoa</a>
                    </div>
                </section>
            </div>

            <section class="menu-picar fondoNoche" aria-labelledby="menu-picar-eu">
                <div class="menu-picar__inner">
                    <div>
                        <h2 class="menu-picar__titulo" id="menu-picar-eu">Pintxoren bat nahiago?</h2>
                        <p class="menu-picar__nota">Pintxo beroak, sukaldean bertan eginak.</p>
                    </div>
                    <a class="enlaceFlecha" href="<?= url("/eu/karta") ?>#pintxos" title="Kartako pintxo beroak">
                        Ikusi pintxoak
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                    </a>
                </div>
            </section>
        </main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
