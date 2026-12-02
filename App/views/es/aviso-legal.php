<?php
// Aviso legal: estructura preparada. El texto legal lo entrega el cliente;
// mientras tanto cada apartado muestra su marcador de pendiente. Sin indexar.
$lang = "es";
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/es/aviso-legal")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/aviso-legal")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/lege-oharra")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/aviso-legal")) ?>" />
        <title>Aviso legal de Bitácora, restaurante y bar en Donostia</title>
        <meta
            name="description"
            content="Aviso legal de la web de Bitácora, restaurante y bar en Donostia: datos del titular, condiciones de uso, propiedad intelectual y legislación aplicable."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Aviso legal de Bitácora, restaurante y bar en Donostia" />
        <meta property="og:url" content="<?= e(app_url("/es/aviso-legal")) ?>" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Información legal</p>
                    <h1 class="header04__title">Aviso legal</h1>
                </div>
            </div>
        </header>

        <main id="contenido">
            <div class="legal">
                <section id="datos" aria-labelledby="legal-datos-es">
                    <h2 id="legal-datos-es">Datos identificativos</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
                <section id="uso" aria-labelledby="legal-uso-es">
                    <h2 id="legal-uso-es">Condiciones de uso</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
                <section id="propiedad" aria-labelledby="legal-propiedad-es">
                    <h2 id="legal-propiedad-es">Propiedad intelectual e industrial</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
                <section id="responsabilidad" aria-labelledby="legal-responsabilidad-es">
                    <h2 id="legal-responsabilidad-es">Responsabilidad</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
                <section id="legislacion" aria-labelledby="legal-legislacion-es">
                    <h2 id="legal-legislacion-es">Legislación aplicable</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
            </div>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
