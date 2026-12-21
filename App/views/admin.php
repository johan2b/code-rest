<?php
// Portada del panel privado: resumen del día y acceso a reservas y menú del día.
// Es la página a la que se llega al entrar con la contraseña.
require_once app_path("includes/admin.php");
require_once app_path("includes/reservas.php");
require_once app_path("includes/menu.php");

admin_sesion_iniciar();

header("X-Robots-Tag: noindex, nofollow");
header("Cache-Control: no-store");

$adminPagina = "/admin";
$adminTitulo = "Panel de [Nombre]";
$autenticado = admin_configurado() && admin_autenticado();
$errores = admin_flash_leer("error") ?? [];
$erroresTitulo = null;
$ok = admin_flash_leer("ok");
$aviso = admin_flash_leer("aviso");

if ($autenticado) {
    $hoy = bitacora_hoy();
    $diaSemana = (int) $hoy->format("w");
    $fechaHoy = ucfirst(bitacora_dias("es")[$diaSemana]) . " " . bitacora_fecha_corta($hoy, "es");

    // Reservas: las de hoy y las próximas que faltan por confirmar.
    $proximas = reservas_por_dia("proximas");
    $deHoy = array_filter($proximas[$hoy->format("Y-m-d")] ?? [], static fn($r) => $r["estado"] !== "cancelada");
    $personasHoy = array_sum(array_column($deHoy, "personas"));
    $pendientes = 0;
    foreach ($proximas as $reservasDia) {
        $pendientes += count(array_filter($reservasDia, static fn($r) => $r["estado"] === "pendiente"));
    }

    // Menú: el que se ve hoy en la web (lunes cerrado: se anuncia el del martes).
    // if/else en lugar de match: el servidor de pruebas usa PHP 7.4.
    if ($diaSemana === 1) {
        $menuHoy = "Hoy cerramos: la web anuncia el menú del martes.";
    } elseif ($diaSemana === 0 || $diaSemana === 6) {
        $menuHoy = "Hoy se muestra el menú de fin de semana.";
    } else {
        $menuHoy = "Hoy se muestra el menú del día (martes a viernes).";
    }
    $menuGuardado = menu_leer();
    $menuActualizado = isset($menuGuardado["actualizado"])
        ? (new DateTimeImmutable($menuGuardado["actualizado"]))->setTimezone(bitacora_zona())
        : null;
}
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="robots" content="noindex, nofollow" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <title>Panel · Administración de [Nombre]</title>
        <?= vite_tags($route["resources"] ?? null) ?>
    </head>
    <body class="adminMenu">
        <?php require app_path("includes/admin-cabecera.php"); ?>

        <main class="adminMenu__ancho" id="contenido">
            <?php require app_path("includes/admin-acceso.php"); ?>

            <?php if ($autenticado): ?>
                <p class="adminMenu__ayuda"><?= e($fechaHoy) ?></p>

                <div class="adminInicio">
                    <section class="adminMenu__tarjeta adminInicio__tarjeta" aria-labelledby="inicio-reservas">
                        <h2 id="inicio-reservas">Reservas</h2>
                        <p class="adminInicio__cifra">
                            <?= count($deHoy) ?> <?= count($deHoy) === 1 ? "mesa" : "mesas" ?> hoy
                            <span>· <?= $personasHoy ?> <?= $personasHoy === 1 ? "persona" : "personas" ?></span>
                        </p>
                        <p class="adminInicio__estado<?= $pendientes > 0 ? " adminInicio__estado--aviso" : "" ?>">
                            <?php if ($pendientes > 0): ?>
                                <?= $pendientes ?> <?= $pendientes === 1 ? "reserva próxima sin confirmar" : "reservas próximas sin confirmar" ?>.
                            <?php else: ?>
                                No hay reservas pendientes de confirmar.
                            <?php endif; ?>
                        </p>
                        <a class="boton" href="<?= url("/admin/reservas") ?>">Ver reservas</a>
                    </section>

                    <section class="adminMenu__tarjeta adminInicio__tarjeta" aria-labelledby="inicio-menu">
                        <h2 id="inicio-menu">Menú del día</h2>
                        <p class="adminInicio__cifra"><?= e($menuHoy) ?></p>
                        <p class="adminInicio__estado<?= $menuActualizado === null ? " adminInicio__estado--aviso" : "" ?>">
                            <?php if ($menuActualizado): ?>
                                Última vez guardado: <?= e($menuActualizado->format("d/m/Y \a \l\a\s H:i")) ?>.
                            <?php else: ?>
                                Todavía se muestran los platos de ejemplo.
                            <?php endif; ?>
                        </p>
                        <div class="adminInicio__botones">
                            <a class="boton" href="<?= url("/admin/menu") ?>">Editar menú</a>
                            <a class="boton boton--secundario" href="<?= url("/es/menu-del-dia") ?>" target="_blank" rel="noopener">Ver en la web</a>
                        </div>
                    </section>
                </div>
            <?php endif; ?>
        </main>
    </body>
</html>
