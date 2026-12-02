<?php http_response_code(404); ?>
<!doctype html>
<html lang="eu">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <title>Ez da orria aurkitu | Bitácora</title>
        <meta name="description" content="Bilatzen duzun orria ez dago edo helbidez aldatu da. Itzuli Bitácorako hasierara edo kontsultatu karta." />
        <meta name="robots" content="noindex, nofollow" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav.php"); ?>

        <header class="header03">
            <img
                class="header03__media"
                src="<?= asset("assets/img/bitacora/portada-pintxos-640.jpg") ?>"
                width="640"
                height="362"
                alt=""
                decoding="async"
            />
            <div class="header03__content">
                <p class="rotulo header03__eyebrow">404 errorea</p>
                <h1 class="header03__title">Mahai hau ez dago.</h1>
                <p class="header03__text">
                    Baliteke esteka aldatu izana edo helbidea ondo idatzita ez egotea.
                </p>
                <div class="header03__actions">
                    <a class="boton boton--claro" href="<?= url("/eu") ?>" title="Itzuli Bitácorako hasierara">Itzuli hasierara</a>
                    <a class="boton boton--contornoClaro" href="<?= url("/eu/karta") ?>" title="Ikusi Bitácorako karta">Ikusi karta</a>
                </div>
            </div>
        </header>

        <main id="contenido"></main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
