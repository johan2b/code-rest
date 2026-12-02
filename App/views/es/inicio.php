<?php
$bitacora = require app_path("includes/datos/bitacora.php");
$carta = require app_path("includes/datos/carta.php");
// Pintxos calientes destacados: los cinco primeros de la carta.
$pintxosDestacados = array_slice($carta[0]["platos"], 0, 5);
$lang = "es";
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
        <meta name="theme-color" content="#1a4fa3" />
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

        <header class="header03 header03--grande">
            <img
                class="header03__media"
                src="<?= asset("assets/img/bitacora/portada-pintxos.jpg") ?>"
                srcset="<?= asset("assets/img/bitacora/portada-pintxos-640.jpg") ?> 640w, <?= asset("assets/img/bitacora/portada-pintxos.jpg") ?> 1000w"
                sizes="100vw"
                width="1000"
                height="566"
                alt="Barra de Bitácora con pintxos variados expuestos"
                title="La barra de pintxos de Bitácora"
                fetchpriority="high"
                decoding="async"
            />
            <div class="header03__content">
                <p class="rotulo header03__eyebrow">Restaurante · Bar en Donostia</p>
                <h1 class="header03__title">Sin prisa.<br />Sin espera.</h1>
                <p class="header03__text">Cocina auténtica.</p>
                <div class="header03__actions">
                    <a class="boton boton--claro" href="<?= url("/es/contacto") ?>#reservar" title="Reservar mesa en Bitácora">Reservar mesa</a>
                    <a class="boton boton--contornoClaro" href="<?= url("/es/carta") ?>" title="Ver la carta de Bitácora">Ver la carta</a>
                </div>
            </div>
        </header>

        <main id="contenido">
            <section class="sect03" aria-labelledby="inicio-descubre-es">
                <h2 class="solo-lectores" id="inicio-descubre-es">Descubre Bitácora</h2>
                <div class="sect03__grid">
                    <article class="sect03__tarjeta" aria-labelledby="inicio-carta-es">
                        <div class="moduloFotoPendiente01" role="img" aria-label="Foto de la carta (pendiente)" data-texto="Foto"></div>
                        <h3 class="sect03__titulo" id="inicio-carta-es">Carta</h3>
                        <p class="sect03__texto">Pintxos, raciones, pescados y carnes.</p>
                        <a class="moduloBoton03" href="<?= url("/es/carta") ?>" title="Carta completa con precios">
                            Ver la carta
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </article>
                    <article class="sect03__tarjeta" aria-labelledby="inicio-menu-es">
                        <div class="moduloFotoPendiente01" role="img" aria-label="Foto del menú del día (pendiente)" data-texto="Foto"></div>
                        <h3 class="sect03__titulo" id="inicio-menu-es">Menú del día</h3>
                        <p class="sect03__texto">Primero, segundo y postre. Cambia cada día.</p>
                        <a class="moduloBoton03" href="<?= url("/es/menu-del-dia") ?>" title="Menú del día y de fin de semana">
                            Ver el menú de hoy
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </article>
                    <article class="sect03__tarjeta" aria-labelledby="inicio-historia-es">
                        <div class="moduloFotoPendiente01" role="img" aria-label="Foto de la historia (pendiente)" data-texto="Foto"></div>
                        <h3 class="sect03__titulo" id="inicio-historia-es">Historia y eventos</h3>
                        <p class="sect03__texto">Lo que hemos vivido y lo que viene.</p>
                        <a class="moduloBoton03" href="<?= url("/es/historia-y-eventos") ?>" title="Historia de Bitácora y próximos eventos">
                            Ver la historia
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </article>
                </div>
            </section>

            <div class="inicio-destacado">
                <div class="inicio-destacado__content">
                    <section class="inicio-destacado__pintxos" aria-labelledby="inicio-pintxos-es">
                        <div class="inicio-destacado__cabeza">
                            <h2 id="inicio-pintxos-es">Pintxos calientes</h2>
                            <p class="nota">Recién hechos en la barra.</p>
                        </div>
                        <ul class="moduloPlatos01 moduloPlatos01--destacados" role="list">
                            <?php foreach ($pintxosDestacados as [$nombre, , $precio]): ?>
                                <li class="moduloPlatos01__fila">
                                    <span class="moduloPlatos01__nombre"><?= e($nombre) ?></span>
                                    <span class="moduloPlatos01__precio"><?= e($precio) ?> €</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a class="moduloBoton03" href="<?= url("/es/carta") ?>#pintxos" title="Todos los pintxos calientes de la carta">
                            Ver todos los pintxos
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </section>
                    <section class="inicio-destacado__horario" aria-labelledby="inicio-horario-es">
                        <h2 class="inicio-destacado__cabeza" id="inicio-horario-es">Horario</h2>
                        <?php require app_path("includes/modulos/moduloHorario01.php"); ?>
                        <a class="moduloBoton03" href="<?= url("/es/contacto") ?>" title="Horario completo, dirección y cómo llegar">
                            Ver horario y cómo llegar
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </section>
                </div>
            </div>

            <section class="sect04" aria-labelledby="inicio-valores-es">
                <h2 class="solo-lectores" id="inicio-valores-es">Cómo trabajamos</h2>
                <div class="sect04__grid">
                    <article class="sect04__valor" aria-labelledby="valor-autentica-es">
                        <p class="rotulo sect04__numero" aria-hidden="true">01</p>
                        <h3 class="sect04__titulo" id="valor-autentica-es">Cocina auténtica</h3>
                        <p class="sect04__texto">Recetas reconocibles y producto a la vista, sin adornos.</p>
                    </article>
                    <article class="sect04__valor" aria-labelledby="valor-prisa-es">
                        <p class="rotulo sect04__numero" aria-hidden="true">02</p>
                        <h3 class="sect04__titulo" id="valor-prisa-es">Sin prisa</h3>
                        <p class="sect04__texto">La mesa es tuya el tiempo que quieras.</p>
                    </article>
                    <article class="sect04__valor" aria-labelledby="valor-espera-es">
                        <p class="rotulo sect04__numero" aria-hidden="true">03</p>
                        <h3 class="sect04__titulo" id="valor-espera-es">Sin espera</h3>
                        <p class="sect04__texto">El plato llega enseguida y el precio siempre está claro.</p>
                    </article>
                </div>
            </section>

            <section class="sect05" aria-labelledby="inicio-reserva-es">
                <div class="sect05__content">
                    <div>
                        <h2 class="sect05__titulo" id="inicio-reserva-es">¿Te guardamos mesa?</h2>
                        <p class="sect05__texto">También puedes pasar sin avisar.</p>
                    </div>
                    <div class="sect05__actions">
                        <a class="boton boton--claro" href="<?= url("/es/contacto") ?>#reservar" title="Reservar mesa en Bitácora">Reservar mesa</a>
                        <a class="boton boton--contornoClaro" href="<?= e($bitacora["telefono_href"]) ?>" title="Llamar a Bitácora">
                            <?= e($bitacora["telefono"]) ?>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z" /></svg>
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
