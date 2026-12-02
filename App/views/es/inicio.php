<?php
require_once app_path("includes/fechas.php");
$bitacora = require app_path("includes/datos/bitacora.php");
$carta = require app_path("includes/datos/carta.php");
$menus = require app_path("includes/datos/menu-del-dia.php");
$historia = require app_path("includes/datos/historia.php");
$lang = "es";
$hoy = bitacora_hoy();

// Pintxos calientes: los seis primeros de la sección «pintxos» de la carta.
$seccionPintxos = current(array_filter($carta, static fn($seccion) => $seccion["id"] === "pintxos"));
$pintxosDestacados = array_slice($seccionPintxos["platos"], 0, 6);

// Menú de hoy: martes a viernes «diario», sábado y domingo «finde».
// El lunes cerramos: se enseña el del martes con «Volvemos el martes».
$diaSemana = (int) $hoy->format("w");
$esLunes = $diaSemana === 1;
$menuHoy = $menus[$diaSemana === 0 || $diaSemana === 6 ? "finde" : "diario"];
$cabeceraMenu = $esLunes
    ? "Volvemos el martes"
    : "Hoy · " . bitacora_dias("es")[$diaSemana] . " " . bitacora_fecha_corta($hoy, "es", false);
[$comidaDesde, $comidaHasta] = bitacora_horas_comida($bitacora["horas_reserva"]);

// Cuaderno de bitácora: avance de cinco momentos de historia.php.
$cuaderno = historia_avance($historia, $hoy);
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/es")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es")) ?>" />
        <title>Bitácora · Restaurante y bar de pintxos en Donostia</title>
        <meta
            name="description"
            content="Bitácora, restaurante y bar en Donostia: pintxos calientes, raciones, menú del día y una carta de cocina auténtica. Sin prisa y sin espera. Reserva tu mesa."
        />
        <meta name="robots" content="index, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Bitácora · Restaurante y bar de pintxos en Donostia" />
        <meta property="og:description" content="Pintxos calientes, raciones, menú del día y carta. Sin prisa. Sin espera." />
        <meta property="og:url" content="<?= e(app_url("/es")) ?>" />
        <meta property="og:image" content="<?= e(app_url("assets/img/bitacora/portada-pintxos.jpg")) ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

        <header class="header04 header04--portada">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">43°19′ N · 1°59′ O · Donostia</p>
                    <h1 class="header04__title">Sin prisa.<br />Sin espera.</h1>
                    <p class="entradilla header04__entradilla">Un bar de pintxos con rumbo fijo desde 2008.</p>
                </div>
                <figure class="header04__figura">
                    <img
                        class="header04__foto"
                        src="<?= asset("assets/img/bitacora/portada-pintxos.jpg") ?>"
                        srcset="<?= asset("assets/img/bitacora/portada-pintxos-640.jpg") ?> 640w, <?= asset("assets/img/bitacora/portada-pintxos.jpg") ?> 1000w"
                        sizes="(min-width: 1024px) 460px, 100vw"
                        width="1000"
                        height="566"
                        alt="Barra de Bitácora con pintxos variados expuestos"
                        title="La barra de pintxos de Bitácora"
                        fetchpriority="high"
                        decoding="async"
                    />
                    <svg class="header04__rosa" viewBox="0 0 100 100" aria-hidden="true">
                        <circle cx="50" cy="50" r="46" fill="none" stroke="#0c1f3d" stroke-width="1.5" />
                        <circle cx="50" cy="50" r="36" fill="none" stroke="#8a7356" stroke-width="1" />
                        <path d="M50 6 56 50 50 94 44 50Z" fill="#0c1f3d" />
                        <path d="M6 50 50 44 94 50 50 56Z" fill="none" stroke="#0c1f3d" stroke-width="1.2" />
                        <text x="50" y="22" text-anchor="middle" font-size="8" font-family="Source Sans 3, sans-serif" font-weight="600" fill="#f4ecdc">N</text>
                    </svg>
                    <figcaption class="header04__pie">La barra, recién servida.</figcaption>
                </figure>
                <div class="header04__acciones botonera">
                    <a class="boton" href="<?= url("/es/contacto") ?>#reservar" title="Reservar mesa en Bitácora">Reservar mesa</a>
                    <a class="boton boton--secundario" href="<?= url("/es/carta") ?>" title="Ver la carta de Bitácora">Ver la carta</a>
                </div>
            </div>
        </header>

        <main id="contenido">
            <section class="inicio-menu fondoCarta" aria-labelledby="inicio-menu-es">
                <div class="inicio-menu__inner">
                    <div class="inicio-menu__texto">
                        <p class="etiquetaCarta">Martes a viernes · y fin de semana</p>
                        <h2 class="inicio-menu__titulo" id="inicio-menu-es">Menú<br />del día</h2>
                        <p class="entradilla inicio-menu__entradilla">Primero, segundo y postre. Cambia cada día.</p>
                        <div class="botonera inicio-menu__acciones">
                            <a class="boton" href="<?= url("/es/contacto") ?>#reservar" title="Reservar mesa en Bitácora">Reservar para hoy</a>
                            <a class="boton boton--secundario" href="<?= url("/es/menu-del-dia") ?>" title="Menú del día y de fin de semana">Ver el menú de hoy</a>
                        </div>
                    </div>
                    <div class="moduloHoja01 inicio-menu__hoja" role="group" aria-label="Menú de hoy">
                        <div class="moduloHoja01__titular">
                            <p class="rotulo moduloHoja01__dias"><?= e($cabeceraMenu) ?></p>
                            <?php if ($menuHoy["precio"] !== null): ?>
                                <p class="moduloHoja01__precio"><?= e($menuHoy["precio"]) ?> €</p>
                            <?php endif; ?>
                        </div>
                        <?php foreach ($menuHoy["grupos"] as $grupo): ?>
                            <p class="rotulo moduloHoja01__grupoTitulo"><?= e($grupo["es"]) ?></p>
                            <ul class="moduloHoja01__platos moduloHoja01__platos--enLinea" role="list">
                                <?php foreach ($grupo["platos"] as [$plato]): ?>
                                    <li><?= e($plato) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endforeach; ?>
                        <p class="moduloHoja01__nota">
                            <?php if ($comidaDesde !== null): ?>Mesas de <?= e($comidaDesde) ?> a <?= e($comidaHasta) ?>.<?php endif; ?>
                            Pregúntanos por cualquier alérgeno.
                        </p>
                    </div>
                </div>
            </section>

            <section class="banda fondoEscama" aria-labelledby="inicio-pintxos-es">
                <div class="banda__inner moduloPizarra01">
                    <div class="moduloPizarra01__cabeza">
                        <h2 class="moduloPizarra01__titulo" id="inicio-pintxos-es">Pintxos<br />calientes</h2>
                        <div class="moduloPizarra01__notas">
                            <p class="moduloPizarra01__nota">Recién hechos en la cocina.</p>
                            <p class="rotulo moduloPizarra01__rotulo">De la cocina a tu mesa</p>
                        </div>
                    </div>
                    <ol class="moduloPizarra01__lista" role="list">
                        <?php foreach ($pintxosDestacados as $n => [$nombre, , $precio]): ?>
                            <li class="moduloPizarra01__fila">
                                <span class="moduloPizarra01__num" aria-hidden="true"><?= sprintf("%02d", $n + 1) ?></span>
                                <span class="moduloPizarra01__nombre"><?= e($nombre) ?></span>
                                <span class="moduloPizarra01__precio"><?= e($precio) ?><span> €</span></span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <div class="moduloPizarra01__pie">
                        <a class="enlaceFlecha" href="<?= url("/es/carta") ?>" title="Carta completa con precios">
                            Toda la carta
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                        <p class="moduloPizarra01__pieNota">Pregúntanos por cualquier alérgeno.</p>
                    </div>
                </div>
            </section>

            <section class="inicio-cuaderno" aria-labelledby="inicio-cuaderno-es">
                <div class="inicio-cuaderno__cabeza">
                    <h2 class="inicio-cuaderno__titulo" id="inicio-cuaderno-es">Cuaderno de bitácora</h2>
                    <a class="enlaceFlecha" href="<?= url("/es/historia-y-eventos") ?>" title="Historia de Bitácora y próximos eventos">
                        Historia y eventos completa
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                    </a>
                </div>
                <ol class="inicio-cuaderno__lista" role="list">
                    <?php foreach ($cuaderno as $i => $momento): ?>
                        <li class="inicio-cuaderno__momento">
                            <span class="inicio-cuaderno__nudo" aria-hidden="true"></span>
                            <p class="rotulo inicio-cuaderno__fecha">
                                <time datetime="<?= e($momento["fecha"]) ?>"><?= e(historia_fecha_visible($momento["fecha"], "es")) ?></time>
                            </p>
                            <h3 class="inicio-cuaderno__momentoTitulo">
                                <?= e($momento["es"]["titulo"]) ?>
                                <?php if (!empty($momento["pendiente"])): ?>
                                    <span class="inicio-cuaderno__etiqueta">Por completar</span>
                                <?php endif; ?>
                            </h3>
                            <p class="inicio-cuaderno__texto"><?= e($momento["es"]["texto"]) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <section class="inicio-mareas" aria-labelledby="inicio-mareas-es" data-mareas-zona>
                <div class="inicio-mareas__texto">
                    <h2 class="inicio-mareas__titulo" id="inicio-mareas-es">Tabla de mareas</h2>
                    <p class="entradilla">Cuándo sube la marea en la barra.</p>
                    <p class="moduloMareas01__estado inicio-mareas__estado" aria-live="polite"></p>
                    <p class="inicio-mareas__datos">
                        <?= e($bitacora["calle"]) ?> ·
                        <a href="<?= e($bitacora["telefono_href"]) ?>" title="Llamar a Bitácora"><?= e($bitacora["telefono"]) ?></a>
                    </p>
                </div>
                <?php require app_path("includes/modulos/moduloMareas01.php"); ?>
            </section>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
