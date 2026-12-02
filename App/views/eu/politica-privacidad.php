<?php
// Pribatutasun-politika: estructura preparada. El texto legal lo entrega el cliente;
// mientras tanto cada apartado muestra su marcador de pendiente. Sin indexar.
$lang = "eu";
?>
<!doctype html>
<html lang="eu">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/eu/pribatutasun-politika")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/pribatutasun-politika")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <title>Bitácorako pribatutasun-politika, jatetxea Donostian</title>
        <meta
            name="description"
            content="Bitácorako pribatutasun-politika: nork tratatzen dituen zure datuak, zertarako, zenbat denboraz, zure eskubideak eta webgune honetako cookieak."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Bitácorako pribatutasun-politika, jatetxea Donostian" />
        <meta property="og:url" content="<?= e(app_url("/eu/pribatutasun-politika")) ?>" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Lege-informazioa</p>
                    <h1 class="header04__title">Pribatutasun-politika</h1>
                </div>
            </div>
        </header>

        <main id="contenido">
            <div class="legal">
                <section id="responsable" aria-labelledby="legal-responsable-eu">
                    <h2 id="legal-responsable-eu">Tratamenduaren arduraduna</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
                <section id="finalidad" aria-labelledby="legal-finalidad-eu">
                    <h2 id="legal-finalidad-eu">Tratamenduaren helburua</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
                <section id="legitimacion" aria-labelledby="legal-legitimacion-eu">
                    <h2 id="legal-legitimacion-eu">Legitimazioa</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
                <section id="destinatarios" aria-labelledby="legal-destinatarios-eu">
                    <h2 id="legal-destinatarios-eu">Hartzaileak</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
                <section id="conservacion" aria-labelledby="legal-conservacion-eu">
                    <h2 id="legal-conservacion-eu">Datuen kontserbazioa</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
                <section id="derechos" aria-labelledby="legal-derechos-eu">
                    <h2 id="legal-derechos-eu">Eskubideak</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
                <section id="cookies" aria-labelledby="legal-cookies-eu">
                    <h2 id="legal-cookies-eu">Cookieak</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
            </div>
        </main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
