<?php
// Panel privado para cambiar el menú del día sin tocar código.
// Sin contraseña muestra el acceso; con sesión, el formulario de platos.
// Guardado: App/app/admin-menu.php → App/storage/menu-del-dia.json.
require_once app_path("includes/admin.php");
require_once app_path("includes/menu.php");

admin_sesion_iniciar();

header("X-Robots-Tag: noindex, nofollow");
header("Cache-Control: no-store");

$adminPagina = "/admin/menu";
$autenticado = admin_configurado() && admin_autenticado();
$errores = admin_flash_leer("error") ?? [];
$erroresTitulo = admin_flash_leer("error_titulo");
$ok = admin_flash_leer("ok");
$aviso = admin_flash_leer("aviso");

if ($autenticado) {
    $guardado = menu_leer();
    $menu = admin_flash_leer("borrador") ?? $guardado ?? menu_actual();
    $actualizado = isset($guardado["actualizado"]) ? new DateTimeImmutable($guardado["actualizado"]) : null;
}

// Filas vacías extra por grupo: permiten añadir platos aunque falle el JavaScript.
$filasVacias = 2;
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="robots" content="noindex, nofollow" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <title>Menú del día · Administración de [Nombre]</title>
        <?= vite_tags($route["resources"] ?? null) ?>
    </head>
    <body class="adminMenu">
        <?php require app_path("includes/admin-cabecera.php"); ?>

        <main class="adminMenu__ancho" id="contenido">
            <?php require app_path("includes/admin-acceso.php"); ?>

            <?php if ($autenticado): ?>
                <div class="adminMenu__ayuda">
                    <p>
                        Escribe cada plato y pulsa <strong>Guardar menú</strong>. Los cambios se ven en la web al momento. Los
                        platos se muestran en castellano también en la versión en euskera. Para quitar un plato, pulsa «Quitar» o
                        borra su nombre.
                    </p>
                    <p>
                        <?php if ($actualizado): ?>
                            Última vez guardado: <?= e($actualizado->setTimezone(new DateTimeZone("Europe/Madrid"))->format("d/m/Y \a \l\a\s H:i")) ?>.
                        <?php else: ?>
                            Todavía no se ha guardado ningún menú: se muestran los platos de ejemplo.
                        <?php endif; ?>
                        <a href="<?= url("/es/menu-del-dia") ?>" target="_blank" rel="noopener">Ver el menú en la web</a>
                    </p>
                </div>

                <form class="adminMenu__form" action="<?= e(app_url("/app/admin-menu")) ?>" method="post" data-admin-menu>
                    <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>" />

                    <?php foreach (menu_grupos() as $clave => $grupos): ?>
                        <section class="adminMenu__tarjeta" aria-labelledby="admin-<?= e($clave) ?>">
                            <h2 id="admin-<?= e($clave) ?>"><?= e(menu_nombres()[$clave]) ?></h2>

                            <div class="adminMenu__precio">
                                <label for="admin-<?= e($clave) ?>-precio">Precio (€)</label>
                                <input
                                    id="admin-<?= e($clave) ?>-precio"
                                    name="<?= e($clave) ?>[precio]"
                                    type="text"
                                    inputmode="decimal"
                                    placeholder="Ej.: 15,50"
                                    value="<?= e($menu[$clave]["precio"] ?? "") ?>"
                                    aria-describedby="admin-<?= e($clave) ?>-precio-ayuda"
                                />
                                <p id="admin-<?= e($clave) ?>-precio-ayuda">Déjalo vacío para no mostrar precio.</p>
                            </div>

                            <?php foreach ($grupos as $grupo => $titulos): ?>
                                <?php
                                // Un plato guardado como [es, eu] (formato anterior) se edita en castellano.
                                $platos = array_map(static fn($plato) => is_array($plato) ? (string) ($plato[0] ?? "") : (string) $plato, $menu[$clave][$grupo] ?? []);
                                $platos = array_merge($platos, array_fill(0, $filasVacias, ""));
                                ?>
                                <fieldset class="adminMenu__grupo" data-admin-grupo="<?= e($clave) ?>[<?= e($grupo) ?>]">
                                    <legend><?= e($titulos["es"]) ?><?= $grupo === "bebidas" ? " (opcional)" : "" ?></legend>
                                    <ol class="adminMenu__platos" data-admin-platos>
                                        <?php foreach ($platos as $n => $plato): ?>
                                            <li class="adminMenu__plato" data-admin-plato>
                                                <input
                                                    name="<?= e($clave) ?>[<?= e($grupo) ?>][<?= $n ?>]"
                                                    type="text"
                                                    value="<?= e($plato) ?>"
                                                    maxlength="<?= MENU_MAX_CARACTERES ?>"
                                                    aria-label="<?= e($titulos["es"]) ?> <?= $n + 1 ?>"
                                                />
                                                <button class="adminMenu__quitar" type="button" data-admin-quitar hidden>Quitar</button>
                                            </li>
                                        <?php endforeach; ?>
                                    </ol>
                                    <button class="boton boton--secundario adminMenu__anadir" type="button" data-admin-anadir hidden>
                                        Añadir plato
                                    </button>
                                </fieldset>
                            <?php endforeach; ?>
                        </section>
                    <?php endforeach; ?>

                    <div class="adminMenu__guardar">
                        <button class="boton" type="submit">Guardar menú</button>
                    </div>
                </form>
            <?php endif; ?>
        </main>
    </body>
</html>
