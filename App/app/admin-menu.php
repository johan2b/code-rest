<?php
// POST /app/admin-menu: valida y guarda los platos del menú del día.
// Si hay errores, no se guarda nada y el formulario vuelve con lo escrito.
require_once app_path("includes/admin.php");
require_once app_path("includes/menu.php");

admin_sesion_iniciar();

if (!admin_autenticado()) {
    admin_redirigir();
}

if (!admin_csrf_valido()) {
    admin_flash("error", ["La página había caducado. Vuelve a guardar el menú."]);
    admin_redirigir();
}

[$menu, $errores] = menu_desde_formulario($_POST);

if ($errores !== []) {
    admin_flash("error_titulo", "No se ha guardado el menú.");
    admin_flash("error", $errores);
    admin_flash("borrador", $menu);
    admin_redirigir();
}

if (!menu_guardar($menu)) {
    error_log("admin-menu: no se ha podido escribir App/storage/menu-del-dia.json.");
    admin_flash("error", ["No se ha podido guardar el menú. Avisa a quien mantiene la web (permisos de App/storage)."]);
    admin_flash("borrador", $menu);
    admin_redirigir();
}

admin_flash("ok", "Menú guardado. Ya se ve en la web.");
admin_redirigir();
