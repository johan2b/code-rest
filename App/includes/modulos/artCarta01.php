<?php
// artCarta01: la carta completa (lista + libro de escritorio).
// Requiere $lang ("es" | "eu"). Platos y precios: App/includes/datos/carta.php.
// El libro lo construye src/assets/js/resources/_artCarta01.js copiando estas
// secciones; las <template> del final son su portada, guarda y contraportada.
$bitacora = require app_path("includes/datos/bitacora.php");
$carta = require app_path("includes/datos/carta.php");
$alergenos = require app_path("includes/datos/alergenos.php");
$cartaTextos = [
    "es" => [
        "sub" => "restaurante",
        "rotulo" => "La carta",
        "ayuda" => "Pulsa la esquina de la hoja o usa las flechas del teclado.",
        "anterior" => "Página anterior",
        "siguiente" => "Página siguiente",
        "estado" => "Portada",
        "indice" => "Índice",
        "indice_aria" => "Índice de la carta",
        "secciones_aria" => "Secciones de la carta",
        "alergenos" => "Alérgenos",
        "alergenos_nota" => "Pregúntanos por cualquier alérgeno. Estos son los 14 de declaración obligatoria:",
        "nota" => "Pregúntanos por cualquier alérgeno.",
        "calle" => $bitacora["calle"],
        "portada" => "Carta",
    ],
    "eu" => [
        "sub" => "jatetxea",
        "rotulo" => "Karta",
        "ayuda" => "Sakatu orriaren izkina edo erabili teklatuko geziak.",
        "anterior" => "Aurreko orria",
        "siguiente" => "Hurrengo orria",
        "estado" => "Azala",
        "indice" => "Aurkibidea",
        "indice_aria" => "Kartaren aurkibidea",
        "secciones_aria" => "Kartaren atalak",
        "alergenos" => "Alergenoak",
        "alergenos_nota" => "Galdetu edozein alergenori buruz. Hauek dira derrigor adierazi beharreko 14ak:",
        "nota" => "Galdetu edozein alergenori buruz.",
        "calle" => "Juan Zaragüeta kalea, 4",
        "portada" => "Karta",
    ],
][$lang];
$letrasSub = mb_str_split($cartaTextos["sub"]);
?>
<div class="artCarta01" data-art-carta01>
    <!-- Libro (escritorio, ≥ 1200 px). Lo construye _artCarta01.js a partir de la lista.
         Libro e índice siempre en la misma fila; si no caben, la zona se desplaza en horizontal. -->
    <div class="artCarta01__libroZona fondoEscama" data-libro-zona hidden>
        <div class="artCarta01__libroFila">
            <div class="artCarta01__libroCentro">
                <div class="artCarta01__escena">
                    <div class="artCarta01__libro" data-libro aria-live="polite"></div>
                </div>
                <div class="artCarta01__controles">
                    <button class="artCarta01__botonRedondo" type="button" data-libro-anterior aria-label="<?= e($cartaTextos["anterior"]) ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" /></svg>
                    </button>
                    <p class="rotulo artCarta01__estado" data-libro-estado><?= e($cartaTextos["estado"]) ?></p>
                    <button class="artCarta01__botonRedondo artCarta01__botonRedondo--lleno" type="button" data-libro-siguiente aria-label="<?= e($cartaTextos["siguiente"]) ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                    </button>
                </div>
                <p class="artCarta01__ayuda"><?= e($cartaTextos["ayuda"]) ?></p>
            </div>
            <nav class="artCarta01__libroIndice" aria-label="<?= e($cartaTextos["indice_aria"]) ?>">
                <p class="rotulo artCarta01__indiceRotulo"><?= e($cartaTextos["rotulo"]) ?></p>
                <h2 class="artCarta01__indiceTitulo"><?= e($cartaTextos["indice"]) ?></h2>
                <ol data-libro-indice></ol>
                <p class="artCarta01__indiceNota"><?= e($cartaTextos["nota"]) ?></p>
            </nav>
        </div>
    </div>

    <!-- Carta en lista (móvil y tableta; también es la versión sin JavaScript) -->
    <div class="artCarta01__movil">
        <div class="artCarta01__portada">
            <div class="artCarta01__logo">
                <img
                    class="artCarta01__logoLetra"
                    src="<?= asset("assets/img/bitacora/bitacora-letra-tinta.svg") ?>"
                    alt="Bitácora"
                    width="474"
                    height="72"
                />
                <p class="artCarta01__logoSub" aria-label="<?= e($cartaTextos["sub"]) ?>">
                    <?php foreach ($letrasSub as $letra): ?><span aria-hidden="true"><?= e($letra) ?></span><?php endforeach; ?>
                </p>
            </div>
        </div>

        <nav class="artCarta01__indice" aria-label="<?= e($cartaTextos["secciones_aria"]) ?>">
            <ul role="list">
                <?php foreach ($carta as $seccion): ?>
                    <li><a href="#<?= e($seccion["id"]) ?>"><?= e($seccion[$lang]) ?></a></li>
                <?php endforeach; ?>
                <li><a href="#alergenos"><?= e($cartaTextos["alergenos"]) ?></a></li>
            </ul>
        </nav>

        <div class="artCarta01__lista">
            <?php foreach ($carta as $seccion): ?>
                <section
                    class="artCarta01__seccion"
                    id="<?= e($seccion["id"]) ?>"
                    data-seccion="<?= e($seccion["id"]) ?>"
                    aria-labelledby="carta-<?= e($seccion["id"]) ?>-titulo"
                >
                    <h2 class="artCarta01__seccionTitulo" id="carta-<?= e($seccion["id"]) ?>-titulo"><?= e($seccion[$lang]) ?></h2>
                    <ul class="moduloPlatos01" role="list">
                        <?php foreach ($seccion["platos"] as $n => [$nombreEs, $nombreEu, $precio]): ?>
                            <li class="moduloPlatos01__fila">
                                <?php if (!empty($seccion["numerada"])): ?>
                                    <span class="moduloPlatos01__num"><?= $n + 1 ?>.</span>
                                <?php endif; ?>
                                <span class="moduloPlatos01__nombre"><?= e($lang === "eu" ? $nombreEu : $nombreEs) ?></span>
                                <span class="moduloPlatos01__precio"><?= e($precio) ?> €</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>

            <section class="artCarta01__seccion" id="alergenos" data-seccion="alergenos" aria-labelledby="carta-alergenos-titulo">
                <h2 class="artCarta01__seccionTitulo" id="carta-alergenos-titulo"><?= e($cartaTextos["alergenos"]) ?></h2>
                <p class="nota artCarta01__nota"><?= e($cartaTextos["alergenos_nota"]) ?></p>
                <ul class="artCarta01__alergenos" role="list">
                    <?php foreach ($alergenos as [$sigla, $alergenoEs, $alergenoEu]): ?>
                        <li>
                            <span class="artCarta01__sigla" aria-hidden="true"><?= e($sigla) ?></span>
                            <?= e($lang === "eu" ? $alergenoEu : $alergenoEs) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <div class="artCarta01__contra">
                <p class="artCarta01__contraTitulo">Bitácora</p>
                <p>
                    <?= e($cartaTextos["calle"]) ?>, <?= e($bitacora["cp_ciudad"]) ?><br />
                    <a href="<?= e($bitacora["telefono_href"]) ?>"><?= e($bitacora["telefono"]) ?></a>
                </p>
            </div>
        </div>
    </div>

    <template data-libro-portada>
        <img
            class="artCarta01__portadaSimbolo"
            src="<?= asset("assets/img/bitacora/bitacora-simbolo-blanco.svg") ?>"
            alt=""
            width="120"
            height="101"
        />
        <div class="artCarta01__logo">
            <img
                class="artCarta01__logoLetra"
                src="<?= asset("assets/img/bitacora/bitacora-letra-blanco.svg") ?>"
                alt="Bitácora"
                width="474"
                height="72"
            />
            <p class="artCarta01__logoSub" aria-label="<?= e($cartaTextos["sub"]) ?>">
                <?php foreach ($letrasSub as $letra): ?><span aria-hidden="true"><?= e($letra) ?></span><?php endforeach; ?>
            </p>
        </div>
        <p class="rotulo"><?= e($cartaTextos["portada"]) ?></p>
    </template>
    <template data-libro-guarda>
        <img src="<?= asset("assets/img/bitacora/bitacora-simbolo-tinta.svg") ?>" alt="" width="90" height="76" />
    </template>
    <template data-libro-contra>
        <div class="artCarta01__franja">
            <strong>Bitácora</strong>
            <span><?= e($cartaTextos["calle"]) ?></span>
            <span><?= e($bitacora["cp_ciudad"]) ?></span>
            <a href="<?= e($bitacora["telefono_href"]) ?>"><?= e($bitacora["telefono"]) ?></a>
        </div>
    </template>
</div>
