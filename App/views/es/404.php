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

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Error 404</p>
                    <h1 class="header04__title">Esta mesa no existe.</h1>
                    <p class="entradilla header04__entradilla">Puede que el enlace haya cambiado o que la dirección no esté bien escrita.</p>
                    <div class="header04__acciones botonera">
                        <a class="boton" href="<?= url("/es") ?>" title="Volver al inicio de Bitácora">Volver al inicio</a>
                        <a class="boton boton--secundario" href="<?= url("/es/carta") ?>" title="Ver la carta de Bitácora">Ver la carta</a>
                    </div>
                </div>
            </div>
        </header>

        <main id="contenido"></main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
