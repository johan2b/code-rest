<?php $lang = "eu"; ?>
<!doctype html>
<html lang="eu">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/eu/karta")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/carta")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/karta")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/carta")) ?>" />
        <title>[Nombre]-ko karta: pintxoak, errazioak, arrainak, haragiak</title>
        <meta
            name="description"
            content="[Nombre]-ko karta Donostian, prezioekin: pintxo beroak, errazioak, tostadak, entsaladak, risottoa, arrainak, haragiak, plater konbinatuak eta ogitartekoak."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="[Nombre]" />
        <meta property="og:title" content="[Nombre]-ko karta: pintxoak, errazioak, arrainak, haragiak" />
        <meta property="og:description" content="Pintxo beroak, errazioak, tostadak, arrainak, haragiak eta ogitartekoak, prezioekin." />
        <meta property="og:url" content="<?= e(app_url("/eu/karta")) ?>" />
        <meta property="og:image" content="<?= e(app_url("assets/img/bitacora/placeholder-camaron.png")) ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav.php"); ?>

        <header class="header04 header04--compacta">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Karta · 9 orrialde</p>
                    <h1 class="header04__title">Karta.</h1>
                </div>
                <p class="entradilla header04__entradilla">Pintxoak, errazioak, arrainak eta haragiak. Dena gure sukaldetik ateratzen da.</p>
            </div>
        </header>

        <main id="contenido">
            <?php require app_path("includes/modulos/artCarta01.php"); ?>
        </main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
