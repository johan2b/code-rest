<?php
// sect08: el menú que toca hoy, en una hoja moduloHoja01. Requiere $lang ("es" | "eu").
// - Martes a viernes: solo el menú del día.
// - Sábado y domingo: solo el menú de fin de semana (con «Bebidas no incluidas»).
// - Lunes (cerrado): el menú del día de mañana, martes.
// PHP elige el menú y escribe la fecha con la hora de Donostia (funciona sin JS);
// _sect08.js lo repite con el reloj del visitante y lo actualiza a medianoche.
// Platos y precio: App/includes/datos/menu-del-dia.php (precio null = no se pinta).
require_once app_path("includes/fechas.php");
$menus = require app_path("includes/datos/menu-del-dia.php");
$menuTextos = [
    "es" => [
        "diario" => [
            "dias" => "Martes a viernes",
            "titulo" => "Menú del día",
            "nota" => "Platos y bebidas de ejemplo. El menú cambia cada día.",
        ],
        "finde" => [
            "dias" => "Sábado y domingo",
            "titulo" => "Fin de semana",
            "bebidas" => "Bebidas no incluidas.",
            "nota" => "Platos de ejemplo. Se sirve sábados y domingos.",
        ],
        "hoy" => "Hoy",
        "manana" => "Mañana",
    ],
    "eu" => [
        "diario" => [
            "dias" => "Asteartetik ostiralera",
            "titulo" => "Eguneko menua",
            "nota" => "Adibide gisako platerak eta edariak. Menua egunero aldatzen da.",
        ],
        "finde" => [
            "dias" => "Larunbata eta igandea",
            "titulo" => "Asteburuko menua",
            "bebidas" => "Edariak ez daude barne.",
            "nota" => "Adibide gisako platerak. Larunbat eta igandeetan zerbitzatzen da.",
        ],
        "hoy" => "Gaur",
        "manana" => "Bihar",
    ],
][$lang];

// Qué menú se ve hoy y qué fecha lleva su etiqueta.
$menuHoy = bitacora_hoy();
$menuDiaSemana = (int) $menuHoy->format("w");
$menuEsLunes = $menuDiaSemana === 1;
$menuTipoHoy = $menuDiaSemana === 0 || $menuDiaSemana === 6 ? "finde" : "diario";
$menuFecha = $menuEsLunes ? $menuHoy->modify("+1 day") : $menuHoy;
$menuEtiqueta =
    ($menuEsLunes ? $menuTextos["manana"] : $menuTextos["hoy"]) .
    " · " .
    bitacora_dias($lang)[(int) $menuFecha->format("w")] .
    ($lang === "eu" ? ", " : " ") .
    bitacora_fecha_corta($menuFecha, $lang, false);
?>
<div class="sect08">
    <?php foreach (["diario", "finde"] as $tipo): ?>
        <?php $menu = $menus[$tipo]; ?>
        <section
            class="moduloHoja01<?= $tipo === "finde" ? " moduloHoja01--derecha" : "" ?>"
            id="menu-hoja-<?= e($tipo) ?>"
            data-sect08="<?= e($tipo) ?>"
            aria-labelledby="menu-hoja-<?= e($tipo) ?>-titulo"
            <?= $tipo === $menuTipoHoy ? "" : "hidden" ?>
        >
            <div class="moduloHoja01__cabeza">
                <p class="rotulo moduloHoja01__dias"><?= e($menuTextos[$tipo]["dias"]) ?></p>
                <p class="moduloHoja01__hoy" data-sect08-hoy>
                    <time datetime="<?= e($menuFecha->format("Y-m-d")) ?>"><?= e($menuEtiqueta) ?></time>
                </p>
            </div>
            <div class="moduloHoja01__titular">
                <h2 class="moduloHoja01__titulo" id="menu-hoja-<?= e($tipo) ?>-titulo"><?= e($menuTextos[$tipo]["titulo"]) ?></h2>
                <?php if ($menu["precio"] !== null): ?>
                    <p class="moduloHoja01__precio"><?= e($menu["precio"]) ?> €</p>
                <?php endif; ?>
            </div>
            <?php foreach ($menu["grupos"] as $grupo): ?>
                <h3 class="rotulo moduloHoja01__grupoTitulo"><?= e($grupo[$lang]) ?></h3>
                <ul class="moduloHoja01__platos" role="list">
                    <?php foreach ($grupo["platos"] as [$platoEs, $platoEu]): ?>
                        <li><?= e($lang === "eu" ? $platoEu : $platoEs) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>
            <?php if (!empty($menuTextos[$tipo]["bebidas"])): ?>
                <p class="moduloHoja01__aviso"><?= e($menuTextos[$tipo]["bebidas"]) ?></p>
            <?php endif; ?>
            <p class="moduloHoja01__nota"><?= e($menuTextos[$tipo]["nota"]) ?></p>
        </section>
    <?php endforeach; ?>
</div>
