<?php
// POST /app/admin-reserva: cambia el estado de una reserva desde /admin/reservas.
require_once app_path("includes/admin.php");
require_once app_path("includes/reservas.php");

admin_sesion_iniciar();

$vista = ($_POST["vista"] ?? "") === "pasadas" ? "pasadas" : "proximas";

if (!admin_autenticado()) {
    admin_redirigir("/admin/reservas");
}

if (!admin_csrf_valido()) {
    admin_flash("error", ["La página había caducado. Vuelve a intentarlo."]);
    admin_redirigir("/admin/reservas", ["vista" => $vista]);
}

$id = (string) ($_POST["id"] ?? "");
$estado = (string) ($_POST["estado"] ?? "");

if (!preg_match('/^[0-9a-f]{16}$/', $id) || !reserva_cambiar_estado($id, $estado)) {
    admin_flash("error", ["No se ha podido cambiar la reserva. Recarga la página y vuelve a probar."]);
    admin_redirigir("/admin/reservas", ["vista" => $vista]);
}

$nombre = reservas_leer()[$id]["nombre"] ?? "";
admin_flash("ok", "Reserva de {$nombre}: " . mb_strtolower(RESERVAS_ESTADOS[$estado]) . ".");
admin_redirigir("/admin/reservas", ["vista" => $vista]);
