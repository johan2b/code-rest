<?php
$bitacora = require app_path("includes/datos/bitacora.php");
$carta = require app_path("includes/datos/carta.php");
// Nabarmendutako pintxo beroak: kartako lehen bostak.
$pintxosDestacados = array_slice($carta[0]["platos"], 0, 5);
$lang = "eu";
?>
<!doctype html>
<html lang="eu">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/eu")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es")) ?>" />
        <title>Bitácora · Pintxo jatetxea eta taberna Donostian</title>
        <meta
            name="description"
            content="Bitácora, jatetxea eta taberna Donostian: pintxo beroak, errazioak, eguneko menua eta benetako sukaldaritzako karta. Presarik gabe. Erreserbatu zure mahaia."
        />
        <meta name="robots" content="index, follow" />
        <meta name="theme-color" content="#1a4fa3" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Bitácora · Pintxo jatetxea eta taberna Donostian" />
        <meta property="og:description" content="Pintxo beroak, errazioak, eguneko menua eta karta. Presarik gabe. Itxaron gabe." />
        <meta property="og:url" content="<?= e(app_url("/eu")) ?>" />
        <meta property="og:image" content="<?= e(app_url("assets/img/bitacora/portada-pintxos.jpg")) ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav.php"); ?>

        <header class="header03 header03--grande">
            <img
                class="header03__media"
                src="<?= asset("assets/img/bitacora/portada-pintxos.jpg") ?>"
                srcset="<?= asset("assets/img/bitacora/portada-pintxos-640.jpg") ?> 640w, <?= asset("assets/img/bitacora/portada-pintxos.jpg") ?> 1000w"
                sizes="100vw"
                width="1000"
                height="566"
                alt="Bitácorako barra, pintxo askotarikoz beteta"
                title="Bitácorako pintxo-barra"
                fetchpriority="high"
                decoding="async"
            />
            <div class="header03__content">
                <p class="rotulo header03__eyebrow">Jatetxea · Taberna Donostian</p>
                <h1 class="header03__title">Presarik gabe.<br />Itxaron gabe.</h1>
                <p class="header03__text">Benetako sukaldaritza.</p>
                <div class="header03__actions">
                    <a class="boton boton--claro" href="<?= url("/eu/harremanetarako") ?>#reservar" title="Erreserbatu mahaia Bitácoran">Erreserbatu mahaia</a>
                    <a class="boton boton--contornoClaro" href="<?= url("/eu/karta") ?>" title="Ikusi Bitácorako karta">Ikusi karta</a>
                </div>
            </div>
        </header>

        <main id="contenido">
            <section class="sect03" aria-labelledby="inicio-descubre-eu">
                <h2 class="solo-lectores" id="inicio-descubre-eu">Ezagutu Bitácora</h2>
                <div class="sect03__grid">
                    <article class="sect03__tarjeta" aria-labelledby="inicio-carta-eu">
                        <div class="moduloFotoPendiente01" role="img" aria-label="Kartaren argazkia (falta da)" data-texto="Argazkia"></div>
                        <h3 class="sect03__titulo" id="inicio-carta-eu">Karta</h3>
                        <p class="sect03__texto">Pintxoak, errazioak, arrainak eta haragiak.</p>
                        <a class="moduloBoton03" href="<?= url("/eu/karta") ?>" title="Karta osoa prezioekin">
                            Ikusi karta
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </article>
                    <article class="sect03__tarjeta" aria-labelledby="inicio-menu-eu">
                        <div class="moduloFotoPendiente01" role="img" aria-label="Eguneko menuaren argazkia (falta da)" data-texto="Argazkia"></div>
                        <h3 class="sect03__titulo" id="inicio-menu-eu">Eguneko menua</h3>
                        <p class="sect03__texto">Lehena, bigarrena eta postrea. Egunero aldatzen da.</p>
                        <a class="moduloBoton03" href="<?= url("/eu/eguneko-menua") ?>" title="Eguneko menua eta asteburuko menua">
                            Ikusi gaurko menua
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </article>
                    <article class="sect03__tarjeta" aria-labelledby="inicio-historia-eu">
                        <div class="moduloFotoPendiente01" role="img" aria-label="Historiaren argazkia (falta da)" data-texto="Argazkia"></div>
                        <h3 class="sect03__titulo" id="inicio-historia-eu">Historia eta ekitaldiak</h3>
                        <p class="sect03__texto">Bizi izan duguna eta datorrena.</p>
                        <a class="moduloBoton03" href="<?= url("/eu/historia-eta-ekitaldiak") ?>" title="Bitácoraren historia eta hurrengo ekitaldiak">
                            Ikusi historia
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </article>
                </div>
            </section>

            <div class="inicio-destacado">
                <div class="inicio-destacado__content">
                    <section class="inicio-destacado__pintxos" aria-labelledby="inicio-pintxos-eu">
                        <div class="inicio-destacado__cabeza">
                            <h2 id="inicio-pintxos-eu">Pintxo beroak</h2>
                            <p class="nota">Barran bertan eginak.</p>
                        </div>
                        <ul class="moduloPlatos01 moduloPlatos01--destacados" role="list">
                            <?php foreach ($pintxosDestacados as [, $nombre, $precio]): ?>
                                <li class="moduloPlatos01__fila">
                                    <span class="moduloPlatos01__nombre"><?= e($nombre) ?></span>
                                    <span class="moduloPlatos01__precio"><?= e($precio) ?> €</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a class="moduloBoton03" href="<?= url("/eu/karta") ?>#pintxos" title="Kartako pintxo bero guztiak">
                            Ikusi pintxo guztiak
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </section>
                    <section class="inicio-destacado__horario" aria-labelledby="inicio-horario-eu">
                        <h2 class="inicio-destacado__cabeza" id="inicio-horario-eu">Ordutegia</h2>
                        <?php require app_path("includes/modulos/moduloHorario01.php"); ?>
                        <a class="moduloBoton03" href="<?= url("/eu/harremanetarako") ?>" title="Ordutegi osoa, helbidea eta nola iritsi">
                            Ikusi ordutegia eta nola iritsi
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </section>
                </div>
            </div>

            <section class="sect04" aria-labelledby="inicio-valores-eu">
                <h2 class="solo-lectores" id="inicio-valores-eu">Nola egiten dugu lan</h2>
                <div class="sect04__grid">
                    <article class="sect04__valor" aria-labelledby="valor-autentica-eu">
                        <p class="rotulo sect04__numero" aria-hidden="true">01</p>
                        <h3 class="sect04__titulo" id="valor-autentica-eu">Benetako sukaldaritza</h3>
                        <p class="sect04__texto">Errezeta ezagunak eta produktua bistan, apaingarririk gabe.</p>
                    </article>
                    <article class="sect04__valor" aria-labelledby="valor-prisa-eu">
                        <p class="rotulo sect04__numero" aria-hidden="true">02</p>
                        <h3 class="sect04__titulo" id="valor-prisa-eu">Presarik gabe</h3>
                        <p class="sect04__texto">Mahaia zurea da, nahi duzun denbora guztian.</p>
                    </article>
                    <article class="sect04__valor" aria-labelledby="valor-espera-eu">
                        <p class="rotulo sect04__numero" aria-hidden="true">03</p>
                        <h3 class="sect04__titulo" id="valor-espera-eu">Itxaron gabe</h3>
                        <p class="sect04__texto">Platera berehala iristen da, eta prezioa beti dago argi.</p>
                    </article>
                </div>
            </section>

            <section class="sect05" aria-labelledby="inicio-reserva-eu">
                <div class="sect05__content">
                    <div>
                        <h2 class="sect05__titulo" id="inicio-reserva-eu">Mahaia gordeko dizugu?</h2>
                        <p class="sect05__texto">Abisatu gabe ere etor zaitezke.</p>
                    </div>
                    <div class="sect05__actions">
                        <a class="boton boton--claro" href="<?= url("/eu/harremanetarako") ?>#reservar" title="Erreserbatu mahaia Bitácoran">Erreserbatu mahaia</a>
                        <a class="boton boton--contornoClaro" href="<?= e($bitacora["telefono_href"]) ?>" title="Deitu Bitácorari">
                            <?= e($bitacora["telefono"]) ?>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z" /></svg>
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
