<?php http_response_code(404); ?>
<!doctype html>
<html lang="eu">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <title>Ez da orria aurkitu | [Nombre]</title>
        <meta name="description" content="Bilatzen duzun orria ez dago edo helbidez aldatu da. Itzuli [Nombre]-ko hasierara edo kontsultatu karta." />
        <meta name="robots" content="noindex, nofollow" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">404 errorea</p>
                    <h1 class="header04__title">Mahai hau ez dago.</h1>
                    <p class="entradilla header04__entradilla">Baliteke esteka aldatu izana edo helbidea ondo idatzita ez egotea.</p>
                    <div class="header04__acciones botonera">
                        <a class="boton" href="<?= url("/eu") ?>" title="Itzuli [Nombre]-ko hasierara">Itzuli hasierara</a>
                        <a class="boton boton--secundario" href="<?= url("/eu/karta") ?>" title="Ikusi [Nombre]-ko karta">Ikusi karta</a>
                    </div>
                </div>
            </div>
        </header>

        <main id="contenido"></main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
