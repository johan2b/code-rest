<?php
require_once app_path("includes/fechas.php");
$bitacora = require app_path("includes/datos/bitacora.php");
[$comidaDesde, $comidaHasta] = bitacora_horas_comida($bitacora["horas_reserva"]);
$lang = "es";
?>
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
        <title>Menú del día y menú de fin de semana en Donostia | [Nombre]</title>
        <meta
            name="description"
            content="Menú del día de [Nombre] en Donostia, de martes a viernes, y menú de fin de semana los sábados y domingos: primero, segundo y postre, cambian cada día."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="[Nombre]" />
        <meta property="og:title" content="Menú del día y menú de fin de semana en Donostia | [Nombre]" />
        <meta property="og:description" content="Primero, segundo y postre. Cambia cada día." />
        <meta property="og:url" content="<?= e(app_url("/es/menu-del-dia")) ?>" />
        <meta property="og:image" content="<?= e(app_url("assets/img/bitacora/placeholder-camaron.png")) ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Menú del día</p>
                    <h1 class="header04__title">Hoy en la mesa.</h1>
                    <p class="entradilla header04__entradilla">Primero, segundo y postre. Cambia cada día.</p>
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

                <section class="menu-reserva" aria-labelledby="menu-reserva-es">
                    <div class="menu-reserva__texto">
                        <h2 class="menu-reserva__titulo" id="menu-reserva-es">¿Comes hoy con nosotros?</h2>
                        <p class="entradilla"><?php if ($comidaDesde !== null): ?>Mesas de <?= e($comidaDesde) ?> a <?= e($comidaHasta) ?>. <?php endif; ?>También puedes pasar sin avisar.</p>
                        <p class="menu-reserva__nota">Pregúntanos por cualquier alérgeno.</p>
                    </div>
                    <div class="botonera">
                        <a class="boton" href="<?= url("/es/contacto") ?>#reservar" data-sect08-reservar title="Reservar mesa en [Nombre]">Reservar para hoy</a>
                        <a class="boton boton--secundario" href="<?= url("/es/carta") ?>" title="Carta completa de [Nombre]">Ver la carta completa</a>
                    </div>
                </section>
            </div>

            <section class="menu-picar fondoNoche" aria-labelledby="menu-picar-es">
                <div class="menu-picar__inner">
                    <div>
                        <h2 class="menu-picar__titulo" id="menu-picar-es">¿Prefieres picar?</h2>
                        <p class="menu-picar__nota">Pintxos calientes, recién hechos en la cocina.</p>
                    </div>
                    <a class="enlaceFlecha" href="<?= url("/es/carta") ?>#pintxos" title="Pintxos calientes de la carta">
                        Ver los pintxos
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                    </a>
                </div>
            </section>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
