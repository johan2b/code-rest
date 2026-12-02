<?php http_response_code(404); ?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <title>Página no encontrada | Bitácora</title>
        <meta name="description" content="La página que buscas no existe o ha cambiado de dirección. Vuelve al inicio de Bitácora o consulta la carta." />
        <meta name="robots" content="noindex, nofollow" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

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
                <p class="rotulo header03__eyebrow">Error 404</p>
                <h1 class="header03__title">Esta mesa no existe.</h1>
                <p class="header03__text">
                    Puede que el enlace haya cambiado o que la dirección no esté bien escrita.
                </p>
                <div class="header03__actions">
                    <a class="boton boton--claro" href="<?= url("/es") ?>" title="Volver al inicio de Bitácora">Volver al inicio</a>
                    <a class="boton boton--contornoClaro" href="<?= url("/es/carta") ?>" title="Ver la carta de Bitácora">Ver la carta</a>
                </div>
            </div>
        </header>

        <main id="contenido"></main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
