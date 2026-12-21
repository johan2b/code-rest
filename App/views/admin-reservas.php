<?php
// Panel privado: solicitudes de reserva recibidas desde la web, agrupadas por día.
// Datos: App/storage/reservas.json (App/includes/reservas.php).
// Cambiar el estado: POST /app/admin-reserva.
require_once app_path("includes/admin.php");
require_once app_path("includes/reservas.php");

admin_sesion_iniciar();

header("X-Robots-Tag: noindex, nofollow");
header("Cache-Control: no-store");

$adminPagina = "/admin/reservas";
$autenticado = admin_configurado() && admin_autenticado();
$errores = admin_flash_leer("error") ?? [];
$erroresTitulo = null;
$ok = admin_flash_leer("ok");
$aviso = admin_flash_leer("aviso");

$vistas = ["proximas" => "Próximas", "pasadas" => "Pasadas"];
$vista = isset($vistas[$_GET["vista"] ?? ""]) ? $_GET["vista"] : "proximas";

// Botones que se ofrecen según el estado actual: [estado nuevo, texto, variante].
$acciones = [
    "pendiente" => [["confirmada", "Confirmar", ""], ["cancelada", "Cancelar", "--peligro"]],
    "confirmada" => [["pendiente", "Volver a pendiente", "--secundario"], ["cancelada", "Cancelar", "--peligro"]],
    "cancelada" => [["pendiente", "Recuperar", "--secundario"]],
];

if ($autenticado) {
    $hoy = bitacora_hoy();
    $dias = reservas_por_dia($vista);
}

function admin_reservas_titulo_dia(string $dia, DateTimeImmutable $hoy): string
{
    $fecha = new DateTimeImmutable($dia, bitacora_zona());
    $texto = ucfirst(bitacora_dias("es")[(int) $fecha->format("w")]) . " " . bitacora_fecha_corta($fecha, "es", $fecha->format("Y") !== $hoy->format("Y"));
    $diferencia = (int) $hoy->diff($fecha)->format("%r%a");

    // Array en lugar de match: el servidor de pruebas usa PHP 7.4.
    $prefijos = [0 => "Hoy · ", 1 => "Mañana · ", -1 => "Ayer · "];

    return ($prefijos[$diferencia] ?? "") . $texto;
}
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="robots" content="noindex, nofollow" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <title>Reservas · Administración de [Nombre]</title>
        <?= vite_tags($route["resources"] ?? null) ?>
    </head>
    <body class="adminMenu">
        <?php require app_path("includes/admin-cabecera.php"); ?>

        <main class="adminMenu__ancho" id="contenido">
            <?php require app_path("includes/admin-acceso.php"); ?>

            <?php if ($autenticado): ?>
                <div class="adminReservas__barra">
                    <nav class="adminReservas__vistas" aria-label="Qué reservas ver">
                        <?php foreach ($vistas as $clave => $nombre): ?>
                            <a href="<?= url("/admin/reservas") ?>?vista=<?= e($clave) ?>"<?= $clave === $vista ? ' aria-current="page"' : "" ?>><?= e($nombre) ?></a>
                        <?php endforeach; ?>
                    </nav>
                    <a class="boton boton--secundario" href="<?= url("/admin/reservas") ?>?vista=<?= e($vista) ?>">Actualizar</a>
                </div>

                <p class="adminMenu__ayuda">
                    Llama a cada cliente y marca la reserva como <strong>confirmada</strong> o <strong>cancelada</strong>. Las
                    reservas se borran solas <?= RESERVAS_CONSERVAR_DIAS ?> días después de su fecha.
                </p>

                <?php if ($dias === []): ?>
                    <section class="adminMenu__tarjeta" aria-labelledby="reservas-vacio">
                        <h2 id="reservas-vacio"><?= $vista === "pasadas" ? "No hay reservas pasadas" : "No hay reservas próximas" ?></h2>
                        <p>Las solicitudes que lleguen desde el formulario de la web aparecerán aquí.</p>
                    </section>
                <?php endif; ?>

                <?php foreach ($dias as $dia => $reservas): ?>
                    <?php
                    $activas = array_filter($reservas, static fn($r) => $r["estado"] !== "cancelada");
                    $pendientes = count(array_filter($reservas, static fn($r) => $r["estado"] === "pendiente"));
                    $comensales = array_sum(array_column($activas, "personas"));
                    ?>
                    <section class="adminMenu__tarjeta adminReservas__dia" aria-labelledby="dia-<?= e($dia) ?>">
                        <h2 id="dia-<?= e($dia) ?>"><?= e(admin_reservas_titulo_dia($dia, $hoy)) ?></h2>
                        <p class="adminReservas__resumen">
                            <?= count($activas) ?> <?= count($activas) === 1 ? "mesa" : "mesas" ?> ·
                            <?= $comensales ?> <?= $comensales === 1 ? "persona" : "personas" ?>
                            <?php if ($pendientes > 0): ?>
                                · <strong><?= $pendientes ?> sin confirmar</strong>
                            <?php endif; ?>
                        </p>

                        <ol class="adminReservas__lista">
                            <?php foreach ($reservas as $reserva): ?>
                                <?php $creada = new DateTimeImmutable($reserva["creada"]); ?>
                                <li class="adminReservas__reserva adminReservas__reserva--<?= e($reserva["estado"]) ?>">
                                    <p class="adminReservas__hora"><?= e($reserva["hora"]) ?></p>
                                    <div class="adminReservas__datos">
                                        <p class="adminReservas__nombre">
                                            <?= e($reserva["nombre"]) ?>
                                            <span class="adminReservas__personas">
                                                · <?= (int) $reserva["personas"] ?> <?= (int) $reserva["personas"] === 1 ? "persona" : "personas" ?>
                                            </span>
                                        </p>
                                        <p>
                                            <a class="adminReservas__telefono" href="tel:<?= e(preg_replace('/[^0-9+]/', "", $reserva["telefono"])) ?>"><?= e($reserva["telefono"]) ?></a>
                                        </p>
                                        <p class="adminReservas__meta">
                                            <span class="adminReservas__estado"><?= e(RESERVAS_ESTADOS[$reserva["estado"]] ?? $reserva["estado"]) ?></span>
                                            · Recibida el <?= e($creada->setTimezone(bitacora_zona())->format("d/m \a \l\a\s H:i")) ?>
                                            <?php if (($reserva["lang"] ?? "es") === "eu"): ?>
                                                · Pedida en euskera
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="adminReservas__acciones">
                                        <?php foreach ($acciones[$reserva["estado"]] ?? [] as [$estado, $texto, $variante]): ?>
                                            <form action="<?= e(app_url("/app/admin-reserva")) ?>" method="post">
                                                <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>" />
                                                <input type="hidden" name="id" value="<?= e($reserva["id"]) ?>" />
                                                <input type="hidden" name="estado" value="<?= e($estado) ?>" />
                                                <input type="hidden" name="vista" value="<?= e($vista) ?>" />
                                                <button
                                                    class="adminReservas__accion<?= $variante !== "" ? " adminReservas__accion" . e($variante) : "" ?>"
                                                    type="submit"
                                                    aria-label="<?= e($texto) ?> la reserva de <?= e($reserva["nombre"]) ?> a las <?= e($reserva["hora"]) ?>"
                                                >
                                                    <?= e($texto) ?>
                                                </button>
                                            </form>
                                        <?php endforeach; ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </body>
</html>
