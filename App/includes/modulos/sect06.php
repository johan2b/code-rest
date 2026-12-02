<?php
// sect06: menú del día y menú de fin de semana (uno de los dos visible).
// Requiere $lang ("es" | "eu"). Platos: App/includes/datos/menu-del-dia.php.
// _sect06.js elige el menú que toca hoy y escribe la fecha.
$menus = require app_path("includes/datos/menu-del-dia.php");
$menuTextos = [
    "es" => [
        "diario" => ["titulo" => "Menú del día", "fecha" => "Martes a viernes", "nota" => "Platos y bebidas de ejemplo. El menú cambia cada día."],
        "finde" => [
            "titulo" => "Menú fin de semana",
            "fecha" => "Sábados y domingos",
            "nota" => "Platos de ejemplo. Se sirve sábados y domingos. Bebidas no incluidas.",
        ],
        "precio" => "Precio por confirmar",
    ],
    "eu" => [
        "diario" => [
            "titulo" => "Eguneko menua",
            "fecha" => "Asteartetik ostiralera",
            "nota" => "Adibide gisako platerak eta edariak. Menua egunero aldatzen da.",
        ],
        "finde" => [
            "titulo" => "Asteburuko menua",
            "fecha" => "Larunbat eta igandeetan",
            "nota" => "Adibide gisako platerak. Larunbat eta igandeetan zerbitzatzen da. Edariak ez daude barne.",
        ],
        "precio" => "Prezioa berresteko",
    ],
][$lang];
?>
<?php foreach (["diario", "finde"] as $tipo): ?>
    <?php $menu = $menus[$tipo]; ?>
    <section
        class="sect06"
        id="menu-<?= e($tipo) ?>"
        data-sect06="<?= e($tipo) ?>"
        aria-labelledby="menu-<?= e($tipo) ?>-titulo"
        <?= $tipo === "finde" ? "hidden" : "" ?>
    >
        <div class="sect06__cabeza">
            <div>
                <p class="rotulo sect06__fecha" data-sect06-fecha><?= e($menuTextos[$tipo]["fecha"]) ?></p>
                <h2 class="sect06__titulo" id="menu-<?= e($tipo) ?>-titulo"><?= e($menuTextos[$tipo]["titulo"]) ?></h2>
            </div>
            <p class="sect06__precio"><?= $menu["precio"] !== null ? e($menu["precio"]) . " €" : e($menuTextos["precio"]) ?></p>
        </div>
        <div class="sect06__grupos">
            <?php foreach ($menu["grupos"] as $grupo): ?>
                <div class="sect06__grupo">
                    <h3 class="rotulo sect06__grupoTitulo"><?= e($grupo[$lang]) ?></h3>
                    <ul class="sect06__platos" role="list">
                        <?php foreach ($grupo["platos"] as [$platoEs, $platoEu]): ?>
                            <li><?= e($lang === "eu" ? $platoEu : $platoEs) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="nota sect06__nota"><?= e($menuTextos[$tipo]["nota"]) ?></p>
    </section>
<?php endforeach; ?>
