<?php
// Lege-oharra: estructura preparada. El texto legal lo entrega el cliente;
// mientras tanto cada apartado muestra su marcador de pendiente. Sin indexar.
$lang = "eu";
?>
<!doctype html>
<html lang="eu">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/eu/lege-oharra")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/aviso-legal")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/lege-oharra")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/aviso-legal")) ?>" />
        <title>Bitácorako lege-oharra, jatetxea eta taberna Donostian</title>
        <meta
            name="description"
            content="Bitácora jatetxe eta tabernaren webguneko lege-oharra: titularraren datuak, erabilera-baldintzak, jabetza intelektuala eta legedi aplikagarria."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Bitácorako lege-oharra, jatetxea eta taberna Donostian" />
        <meta property="og:url" content="<?= e(app_url("/eu/lege-oharra")) ?>" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Lege-informazioa</p>
                    <h1 class="header04__title">Lege-oharra</h1>
                </div>
            </div>
        </header>

        <main id="contenido">
            <div class="legal">
                <section id="datos" aria-labelledby="legal-datos-eu">
                    <h2 id="legal-datos-eu">Datu identifikagarriak</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
                <section id="uso" aria-labelledby="legal-uso-eu">
                    <h2 id="legal-uso-eu">Erabilera-baldintzak</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
                <section id="propiedad" aria-labelledby="legal-propiedad-eu">
                    <h2 id="legal-propiedad-eu">Jabetza intelektuala eta industriala</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
                <section id="responsabilidad" aria-labelledby="legal-responsabilidad-eu">
                    <h2 id="legal-responsabilidad-eu">Erantzukizuna</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
                <section id="legislacion" aria-labelledby="legal-legislacion-eu">
                    <h2 id="legal-legislacion-eu">Legedi aplikagarria</h2>
                    <p class="legal__pendiente">[Zain: bezeroaren lege-testua]</p>
                </section>
            </div>
        </main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
