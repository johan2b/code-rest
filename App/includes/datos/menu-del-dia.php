<?php
// Menú del día (martes a viernes) y de fin de semana (sábado y domingo), en el
// formato que usan las vistas: ["diario" => ["precio", "grupos" => [...]], "finde" => ...].
// Los platos se editan desde /admin/menu; mientras no se guarde ninguno se usan los
// de menu-del-dia-inicial.php. Lógica de lectura y guardado: App/includes/menu.php.

require_once app_path("includes/menu.php");

return menu_estructura(menu_actual());
