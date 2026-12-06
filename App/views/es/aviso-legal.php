<?php
// Aviso legal (art. 10 LSSI-CE). Los datos del titular que aún no ha confirmado
// el cliente se marcan con .legal__falta. Sin indexar.
$bitacora = require app_path("includes/datos/bitacora.php");
$lang = "es";
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/es/aviso-legal")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/aviso-legal")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/lege-oharra")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/aviso-legal")) ?>" />
        <title>Aviso legal de Bitácora, restaurante y bar en Donostia</title>
        <meta
            name="description"
            content="Aviso legal de la web de Bitácora, restaurante y bar en Donostia: datos del titular, condiciones de uso, propiedad intelectual y legislación aplicable."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Aviso legal de Bitácora, restaurante y bar en Donostia" />
        <meta property="og:url" content="<?= e(app_url("/es/aviso-legal")) ?>" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Información legal</p>
                    <h1 class="header04__title">Aviso legal</h1>
                </div>
            </div>
        </header>

        <main id="contenido">
            <div class="legal">
                <p class="legal__intro">
                    Este aviso legal regula el uso de esta web y cumple el deber de información del artículo 10 de la Ley 34/2002, de
                    servicios de la sociedad de la información y de comercio electrónico (LSSI-CE).
                </p>
                <section id="datos" aria-labelledby="legal-datos-es">
                    <h2 id="legal-datos-es">Datos identificativos</h2>
                    <p>El titular de esta web y del restaurante Bitácora es:</p>
                    <dl class="legal__datos">
                        <dt>Titular</dt>
                        <dd><mark class="legal__falta">[Pendiente: nombre y apellidos o razón social]</mark></dd>
                        <dt>NIF</dt>
                        <dd><mark class="legal__falta">[Pendiente: NIF o CIF]</mark></dd>
                        <dt>Domicilio</dt>
                        <dd><mark class="legal__falta">[Pendiente: domicilio social, si no es el del restaurante]</mark></dd>
                        <dt>Establecimiento</dt>
                        <dd><?= e($bitacora["calle"]) ?>, <?= e($bitacora["cp_ciudad"]) ?> (Gipuzkoa)</dd>
                        <dt>Teléfono</dt>
                        <dd><a href="<?= e($bitacora["telefono_href"]) ?>"><?= e($bitacora["telefono"]) ?></a></dd>
                        <dt>Correo electrónico</dt>
                        <dd><mark class="legal__falta">[Pendiente: correo de contacto]</mark></dd>
                        <dt>Datos registrales</dt>
                        <dd><mark class="legal__falta">[Pendiente: Registro Mercantil, tomo, folio y hoja, si es una sociedad]</mark></dd>
                    </dl>
                </section>
                <section id="uso" aria-labelledby="legal-uso-es">
                    <h2 id="legal-uso-es">Condiciones de uso</h2>
                    <p>
                        Acceder a esta web es gratuito y no exige registrarse. Al navegar por ella aceptas estas condiciones. Te
                        comprometes a usarla de forma lícita y a no hacer nada que pueda dañarla, impedir su funcionamiento o
                        perjudicar a otras personas.
                    </p>
                    <p>
                        La carta, el menú del día, los precios y los horarios son informativos y pueden cambiar. Una solicitud de reserva
                        enviada desde la web no está confirmada hasta que te llamamos para confirmarla.
                    </p>
                </section>
                <section id="propiedad" aria-labelledby="legal-propiedad-es">
                    <h2 id="legal-propiedad-es">Propiedad intelectual e industrial</h2>
                    <p>
                        Los textos, fotografías, logotipos, diseño y código de esta web pertenecen al titular o se usan con permiso de sus
                        autores. Están protegidos por la Ley de Propiedad Intelectual y por la normativa de marcas.
                    </p>
                    <p>
                        Puedes verlos y compartir enlaces a esta web. Para reproducirlos, distribuirlos, transformarlos o comunicarlos
                        públicamente necesitas la autorización por escrito del titular.
                    </p>
                </section>
                <section id="responsabilidad" aria-labelledby="legal-responsabilidad-es">
                    <h2 id="legal-responsabilidad-es">Responsabilidad</h2>
                    <p>
                        Cuidamos que la información de esta web sea correcta y esté al día, pero puede contener errores o quedar
                        desactualizada. El titular no responde de los daños derivados de un uso indebido de la web ni de interrupciones
                        por mantenimiento, fallos técnicos o causas ajenas a su control.
                    </p>
                    <p>
                        Los enlaces a otros sitios, como Google Maps, se ofrecen para tu comodidad. El titular no controla esos sitios ni
                        responde de su contenido, conforme al artículo 17 de la LSSI-CE. Si detectas que un enlace lleva a un contenido
                        ilícito, avísanos y lo retiraremos.
                    </p>
                </section>
                <section id="privacidad" aria-labelledby="legal-privacidad-es">
                    <h2 id="legal-privacidad-es">Privacidad y cookies</h2>
                    <p>
                        Cómo tratamos los datos que nos envías se explica en la
                        <a href="<?= url("/es/politica-privacidad") ?>" title="Política de privacidad de Bitácora">política de privacidad</a>,
                        y qué cookies usa esta web, en la
                        <a href="<?= url("/es/cookies") ?>" title="Política de cookies de Bitácora">política de cookies</a>.
                    </p>
                </section>
                <section id="legislacion" aria-labelledby="legal-legislacion-es">
                    <h2 id="legal-legislacion-es">Legislación aplicable</h2>
                    <p>
                        Este aviso legal se rige por la legislación española. Para cualquier conflicto, serán competentes los juzgados y
                        tribunales que correspondan según la ley. Si eres consumidor, los de tu domicilio.
                    </p>
                </section>
            </div>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
