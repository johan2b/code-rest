<?php
$bitacora = require app_path("includes/datos/bitacora.php");
// Horario resumido desde filas_horario y tramos: «Martes a domingo · De 12:30 a 23:45 · Lunes cerrado».
$filaAbierta = current(array_filter($bitacora["filas_horario"], static fn($fila) => $fila["horas"] !== null));
$filaCerrada = current(array_filter($bitacora["filas_horario"], static fn($fila) => $fila["horas"] === null));
[$horarioAbre, $horarioCierra] = $bitacora["tramos"][$filaAbierta["dias"][0]][0];
$horarioCierra = $horarioCierra === "24:00" ? "00:00" : $horarioCierra;
$lang = "es";
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/es/contacto")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/contacto")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/harremanetarako")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/contacto")) ?>" />
        <title>Contacto y reservas de Bitácora, restaurante en Donostia</title>
        <meta
            name="description"
            content="Dónde está Bitácora en Donostia (Calle Juan Zaragüeta, 4), horario y teléfono. Reserva tu mesa en línea o escríbenos para grupos, eventos y consultas."
        />
        <meta name="robots" content="index, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Contacto y reservas de Bitácora, restaurante en Donostia" />
        <meta property="og:description" content="Calle Juan Zaragüeta, 4, Donostia. Horario, teléfono y reservas." />
        <meta property="og:url" content="<?= e(app_url("/es/contacto")) ?>" />
        <meta property="og:image" content="<?= e(app_url("assets/img/bitacora/portada-pintxos.jpg")) ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Contacto · 43°19′ N · 1°59′ O</p>
                    <h1 class="header04__title">Ven a vernos.</h1>
                    <p class="entradilla header04__entradilla"><?= e($bitacora["calle"]) ?>, Donostia.</p>
                </div>
            </div>
        </header>

        <main id="contenido">
            <section class="contacto-donde" aria-labelledby="contacto-donde-es">
                <div class="contacto-donde__datos">
                    <h2 class="contacto-donde__titulo" id="contacto-donde-es">Dónde estamos</h2>
                    <ul class="contacto-donde__lista" role="list">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z" /><circle cx="12" cy="10" r="3" /></svg>
                            <div><strong><?= e($bitacora["calle"]) ?></strong><span><?= e($bitacora["cp_ciudad"]) ?></span></div>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z" /></svg>
                            <div>
                                <strong><a href="<?= e($bitacora["telefono_href"]) ?>" title="Llamar a Bitácora"><?= e($bitacora["telefono"]) ?></a></strong>
                                <span>Reservas y encargos</span>
                            </div>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                            <div><strong><?= e($filaAbierta["es"]) ?></strong><span>De <?= e($horarioAbre) ?> a <?= e($horarioCierra) ?><?php if ($filaCerrada): ?> · <?= e($filaCerrada["es"]) ?> cerrado<?php endif; ?></span></div>
                        </li>
                    </ul>
                    <div class="botonera contacto-donde__acciones">
                        <a class="boton" href="<?= e($bitacora["mapa"]) ?>" target="_blank" rel="noopener" title="Cómo llegar a Bitácora (se abre en una pestaña nueva)">
                            Cómo llegar
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                        <a class="boton boton--secundario" href="<?= e($bitacora["telefono_href"]) ?>" title="Llamar a Bitácora">Llamar</a>
                    </div>
                </div>
                <a class="contacto-donde__mapa" href="<?= e($bitacora["mapa"]) ?>" target="_blank" rel="noopener" title="Abrir la ubicación de Bitácora en el mapa (se abre en una pestaña nueva)">
                    <svg class="contacto-donde__rosa" viewBox="0 0 100 100" aria-hidden="true">
                        <circle cx="50" cy="50" r="46" fill="none" stroke="#0c1f3d" stroke-width="1.5" />
                        <circle cx="50" cy="50" r="36" fill="none" stroke="#8a7356" stroke-width="1" />
                        <path d="M50 6 56 50 50 94 44 50Z" fill="#0c1f3d" />
                        <path d="M6 50 50 44 94 50 50 56Z" fill="none" stroke="#0c1f3d" stroke-width="1.2" />
                    </svg>
                    <span class="rotulo contacto-donde__coordenadas" aria-hidden="true">43°19′ N · 1°59′ O</span>
                    <span class="contacto-donde__tarjeta">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z" /><circle cx="12" cy="10" r="3" /></svg>
                        <span class="contacto-donde__tarjetaTitulo">Abrir en el mapa</span>
                        <span class="contacto-donde__tarjetaTexto"><?= e($bitacora["calle"]) ?></span>
                    </span>
                </a>
            </section>

            <div class="banda fondoEscama contacto-reservas">
                <div class="banda__inner contacto-reservas__inner">
                    <?php require app_path("includes/modulos/artReserva01.php"); ?>
                    <section class="contacto-reservas__mareas" aria-labelledby="contacto-mareas-es">
                        <h2 id="contacto-mareas-es">Tabla de mareas</h2>
                        <p class="entradilla">Cuándo sube la marea en la barra.</p>
                        <?php require app_path("includes/modulos/moduloMareas01.php"); ?>
                        <p class="contacto-reservas__nota">
                            ¿Grupo grande o evento? Llámanos al <a href="<?= e($bitacora["telefono_href"]) ?>" title="Llamar a Bitácora"><?= e($bitacora["telefono"]) ?></a>.
                        </p>
                    </section>
                </div>
            </div>

            <section class="contacto-escribenos" id="escribenos" aria-labelledby="contacto-escribenos-es">
                <div class="artForm02 artForm02--papel">
                    <h2 id="contacto-escribenos-es">Escríbenos</h2>
                    <div>
                        <div class="contenedor-form">
                            <div id="modal_envio" aria-live="polite">
                                <h3 id="h3_modal_envio">Consulta enviada</h3>
                                <p id="p_modal_envio">Tu mensaje se ha recibido correctamente.</p>
                                <div class="boton" id="boton_modal_envio" role="button" tabindex="0">Escribir otra consulta</div>
                            </div>

                            <form id="idForAjax" action="<?= e(app_url("/app/artForm02")) ?>" method="post" aria-label="Formulario de contacto">
                                <p class="error" id="errorForm02" aria-live="assertive"></p>

                                <label for="nombreAjax">Nombre *</label>
                                <input type="text" id="nombreAjax" name="nombre" placeholder="Tu nombre" minlength="3" maxlength="40" autocomplete="name" required />

                                <label for="telefonoAjax">Teléfono *</label>
                                <input type="tel" id="telefonoAjax" name="telefono" placeholder="612 345 678" autocomplete="tel" required />

                                <label for="emailAjax">Correo electrónico *</label>
                                <input type="email" id="emailAjax" name="email" placeholder="nombre@correo.com" autocomplete="email" required />

                                <label for="mensajeAjax">Mensaje *</label>
                                <textarea name="mensaje" id="mensajeAjax" placeholder="Cuéntanos qué necesitas" minlength="4" maxlength="200" required></textarea>

                                <div class="horizontal">
                                    <label for="terminosAjax" id="consentimiento">Acepto que Bitácora use estos datos para responder a mi consulta *</label>
                                    <input type="checkbox" name="terminos" id="terminosAjax" required />
                                </div>

                                <p class="contacto-privacidad">
                                    Responsable: Bitácora. Usamos tus datos solo para responder a tu consulta y no los cedemos a terceros. Puedes acceder a ellos, rectificarlos o suprimirlos.
                                    Más información en la <a href="<?= url("/es/politica-privacidad") ?>#finalidad" title="Política de privacidad de Bitácora">política de privacidad</a>.
                                </p>

                                <label for="respuestaajax">Resuelve esta operación *</label>
                                <div class="horizontal">
                                    <span id="num1ajax"></span>
                                    <span id="operadorajax"></span>
                                    <span id="num2ajax"></span>
                                    <input type="text" name="respUser" id="respuestaajax" placeholder="Resultado" inputmode="numeric" autocomplete="off" required />
                                    <input type="hidden" name="respSystem" id="respSystemajax" value="" />
                                </div>

                                <input type="hidden" name="url" value="<?= e($url) ?>" />
                                <input type="hidden" name="lang" value="<?= e($lang) ?>" />
                                <input type="submit" class="boton" value="Enviar mensaje" id="botonEnviarAjax" />
                            </form>

                            <div class="moduloLoader01" id="moduloLoader01" role="status" aria-label="Enviando consulta">
                                <svg viewBox="0 0 50 50" aria-hidden="true">
                                    <circle cx="25" cy="25" r="20" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-dasharray="90 40">
                                        <animateTransform attributeName="transform" type="rotate" from="0 25 25" to="360 25 25" dur="1s" repeatCount="indefinite" />
                                    </circle>
                                </svg>
                            </div>
                        </div>

                        <div class="contenedor-info">
                            <h3>Grupos, eventos y consultas</h3>
                            <p>
                                Cuéntanos qué necesitas: una comida de grupo, una celebración o cualquier duda sobre la
                                carta y los alérgenos. Te responderemos lo antes posible.
                            </p>
                            <ul>
                                <li>
                                    <a href="<?= e($bitacora["telefono_href"]) ?>" title="Llamar a Bitácora">
                                        <img src="<?= asset("assets/img/icons/call.svg") ?>" alt="" aria-hidden="true" />
                                        <span><?= e($bitacora["telefono"]) ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= e($bitacora["mapa"]) ?>" target="_blank" rel="noopener" title="Ver Bitácora en el mapa">
                                        <img src="<?= asset("assets/img/icons/location.svg") ?>" alt="" aria-hidden="true" />
                                        <span><?= e($bitacora["calle"]) ?>, Donostia</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= url("/es/carta") ?>#alergenos" title="Alérgenos de la carta">
                                        <img src="<?= asset("assets/img/icons/checkmark-circle.svg") ?>" alt="" aria-hidden="true" />
                                        <span>Alérgenos de la carta</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
