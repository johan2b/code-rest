<?php
// Política de privacidad: estructura preparada. El texto legal lo entrega el cliente;
// mientras tanto cada apartado muestra su marcador de pendiente. Sin indexar.
$lang = "es";
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/pribatutasun-politika")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <title>Política de privacidad de Bitácora, restaurante en Donostia</title>
        <meta
            name="description"
            content="Política de privacidad de Bitácora: quién trata tus datos, para qué, durante cuánto tiempo, tus derechos y las cookies de esta web de restaurante en Donostia."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Política de privacidad de Bitácora, restaurante en Donostia" />
        <meta property="og:url" content="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Información legal</p>
                    <h1 class="header04__title">Política de privacidad</h1>
                </div>
            </div>
        </header>

        <main id="contenido">
            <div class="legal">
                <section id="responsable" aria-labelledby="legal-responsable-es">
                    <h2 id="legal-responsable-es">Responsable del tratamiento</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
                <section id="finalidad" aria-labelledby="legal-finalidad-es">
                    <h2 id="legal-finalidad-es">Finalidad del tratamiento</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
                <section id="legitimacion" aria-labelledby="legal-legitimacion-es">
                    <h2 id="legal-legitimacion-es">Legitimación</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
                <section id="destinatarios" aria-labelledby="legal-destinatarios-es">
                    <h2 id="legal-destinatarios-es">Destinatarios</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
                <section id="conservacion" aria-labelledby="legal-conservacion-es">
                    <h2 id="legal-conservacion-es">Conservación de los datos</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
                <section id="derechos" aria-labelledby="legal-derechos-es">
                    <h2 id="legal-derechos-es">Derechos</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
                <section id="cookies" aria-labelledby="legal-cookies-es">
                    <h2 id="legal-cookies-es">Cookies</h2>
                    <p class="legal__pendiente">[Pendiente: texto legal del cliente]</p>
                </section>
            </div>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
