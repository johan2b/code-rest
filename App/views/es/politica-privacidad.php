<?php
// Política de privacidad (art. 13 RGPD y LOPDGDD). Las cookies tienen su propia página.
// Los datos que aún no ha confirmado el cliente se marcan con .legal__falta. Sin indexar.
$bitacora = require app_path("includes/datos/bitacora.php");
$lang = "es";
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/pribatutasun-politika")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <title>Política de privacidad de Bitácora, restaurante en Donostia</title>
        <meta
            name="description"
            content="Política de privacidad de Bitácora: quién trata tus datos, para qué, durante cuánto tiempo y cómo ejercer tus derechos en esta web de restaurante en Donostia."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Política de privacidad de Bitácora, restaurante en Donostia" />
        <meta property="og:url" content="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Información legal</p>
                    <h1 class="header04__title">Política de privacidad</h1>
                </div>
            </div>
        </header>

        <main id="contenido">
            <div class="legal">
                <p class="legal__intro">
                    Esta política explica qué datos personales recogemos en esta web, para qué y cuáles son tus derechos, de acuerdo con
                    el Reglamento (UE) 2016/679 (RGPD) y la Ley Orgánica 3/2018 de Protección de Datos Personales y garantía de los
                    derechos digitales (LOPDGDD).
                </p>
                <section id="responsable" aria-labelledby="legal-responsable-es">
                    <h2 id="legal-responsable-es">Responsable del tratamiento</h2>
                    <dl class="legal__datos">
                        <dt>Responsable</dt>
                        <dd><mark class="legal__falta">[Pendiente: nombre y apellidos o razón social]</mark></dd>
                        <dt>NIF</dt>
                        <dd><mark class="legal__falta">[Pendiente: NIF o CIF]</mark></dd>
                        <dt>Dirección</dt>
                        <dd><?= e($bitacora["calle"]) ?>, <?= e($bitacora["cp_ciudad"]) ?> (Gipuzkoa)</dd>
                        <dt>Teléfono</dt>
                        <dd><a href="<?= e($bitacora["telefono_href"]) ?>"><?= e($bitacora["telefono"]) ?></a></dd>
                        <dt>Correo para privacidad</dt>
                        <dd><mark class="legal__falta">[Pendiente: correo de contacto]</mark></dd>
                    </dl>
                    <p>Bitácora no está obligada a nombrar un delegado de protección de datos.</p>
                </section>
                <section id="finalidad" aria-labelledby="legal-finalidad-es">
                    <h2 id="legal-finalidad-es">Qué datos tratamos y para qué</h2>
                    <p>Solo tratamos los datos que nos das en los formularios de esta web. No los usamos para enviarte publicidad.</p>
                    <article aria-labelledby="legal-finalidad-reserva-es">
                        <h3 id="legal-finalidad-reserva-es">Solicitudes de reserva</h3>
                        <p>
                            Con el número de personas, el día, la hora, tu nombre y tu teléfono gestionamos la reserva y te llamamos para
                            confirmarla. La solicitud se guarda en el servidor de la web y nos llega también por correo. Sin estos datos no
                            podemos reservarte mesa.
                        </p>
                    </article>
                    <article aria-labelledby="legal-finalidad-contacto-es">
                        <h3 id="legal-finalidad-contacto-es">Consultas del formulario de contacto</h3>
                        <p>
                            Con tu nombre, teléfono, correo y mensaje respondemos a tu consulta y te enviamos una copia por correo. Junto
                            con la consulta registramos la dirección IP, el idioma y la página desde la que la enviaste, para atenderla y
                            evitar abusos del formulario. Todos los campos son obligatorios.
                        </p>
                    </article>
                    <p>No tomamos decisiones automatizadas ni elaboramos perfiles con tus datos.</p>
                </section>
                <section id="legitimacion" aria-labelledby="legal-legitimacion-es">
                    <h2 id="legal-legitimacion-es">Legitimación</h2>
                    <ul>
                        <li>
                            <strong>Reservas:</strong> la aplicación de medidas precontractuales que nos pides (art. 6.1.b RGPD).
                        </li>
                        <li>
                            <strong>Consultas:</strong> tu consentimiento, que das al marcar la casilla del formulario (art. 6.1.a RGPD).
                            Puedes retirarlo cuando quieras, sin que afecte a lo tratado antes.
                        </li>
                        <li>
                            <strong>IP y prevención de abusos:</strong> nuestro interés legítimo en mantener la web segura (art. 6.1.f RGPD).
                        </li>
                    </ul>
                    <p>Si tienes menos de 14 años, necesitas la autorización de tu madre, padre o tutor para enviarnos tus datos.</p>
                </section>
                <section id="destinatarios" aria-labelledby="legal-destinatarios-es">
                    <h2 id="legal-destinatarios-es">Destinatarios</h2>
                    <p>
                        No cedemos tus datos a terceros, salvo obligación legal. Los proveedores que nos prestan servicios técnicos acceden
                        a ellos solo para prestarlos, con un contrato de encargo de tratamiento:
                    </p>
                    <ul>
                        <li>Alojamiento web y correo electrónico: <mark class="legal__falta">[Pendiente: proveedor]</mark>.</li>
                        <li>Panel de cookies: CookieLad (webda.eus), que recibe la dirección IP al cargar el panel.</li>
                    </ul>
                    <p>
                        No hacemos transferencias internacionales de datos.
                        <mark class="legal__falta">[Pendiente: confirmar que el proveedor de alojamiento y correo trata los datos en el Espacio Económico Europeo]</mark>
                    </p>
                </section>
                <section id="conservacion" aria-labelledby="legal-conservacion-es">
                    <h2 id="legal-conservacion-es">Conservación de los datos</h2>
                    <ul>
                        <li>
                            <strong>Reservas:</strong> se guardan para gestionarlas y se borran automáticamente 30 días después de la
                            fecha de la reserva.
                        </li>
                        <li>
                            <strong>Consultas:</strong> mientras las atendemos y, después, hasta que retires tu consentimiento o pidas que
                            las borremos.
                        </li>
                    </ul>
                    <p>
                        Pasados esos plazos, los datos se bloquean durante el tiempo en que puedan exigirse responsabilidades legales y
                        después se eliminan.
                    </p>
                </section>
                <section id="derechos" aria-labelledby="legal-derechos-es">
                    <h2 id="legal-derechos-es">Derechos</h2>
                    <p>
                        Puedes pedirnos acceder a tus datos, rectificarlos, suprimirlos, oponerte a su tratamiento, limitarlo o recibirlos
                        en un formato portable, y retirar tu consentimiento. Escríbenos a
                        <mark class="legal__falta">[Pendiente: correo de contacto]</mark> o pídelo en el restaurante. Si no podemos
                        comprobar quién eres, te pediremos que acredites tu identidad. Te responderemos en el plazo de un mes.
                    </p>
                    <p>
                        Si crees que no hemos atendido bien tu solicitud, puedes reclamar ante la Agencia Española de Protección de Datos
                        en <a href="https://www.aepd.es" target="_blank" rel="noopener" title="Agencia Española de Protección de Datos (se abre en una pestaña nueva)">aepd.es</a>.
                    </p>
                </section>
                <section id="cookies" aria-labelledby="legal-cookies-es">
                    <h2 id="legal-cookies-es">Cookies</h2>
                    <p>
                        Qué cookies usa esta web, para qué sirven y cómo cambiar tu consentimiento se explica en la
                        <a href="<?= url("/es/cookies") ?>" title="Política de cookies de Bitácora">política de cookies</a>.
                    </p>
                </section>
            </div>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
