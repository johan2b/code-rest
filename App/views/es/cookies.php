<?php
// Política de cookies (art. 22.2 LSSI-CE). Solo describe las cookies que la web usa
// realmente: las del panel CookieLad. Sin indexar.
$lang = "es";
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/es/cookies")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/cookies")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/cookieak")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/cookies")) ?>" />
        <title>Política de cookies de Bitácora, restaurante en Donostia</title>
        <meta
            name="description"
            content="Política de cookies de Bitácora: qué cookies usa esta web de restaurante en Donostia, para qué sirven, cuánto duran y cómo cambiar tu consentimiento."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="es_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Política de cookies de Bitácora, restaurante en Donostia" />
        <meta property="og:url" content="<?= e(app_url("/es/cookies")) ?>" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Información legal</p>
                    <h1 class="header04__title">Política de cookies</h1>
                </div>
            </div>
        </header>

        <main id="contenido">
            <div class="legal">
                <p class="legal__intro">
                    Una cookie es un pequeño archivo que la web guarda en tu navegador. Esta web solo usa las cookies del panel de
                    consentimiento (CookieLad), que recuerdan lo que eliges en él, y una cookie de sesión para el personal que entra en
                    el panel de administración. No usamos cookies de analítica, de publicidad ni
                    de redes sociales.
                </p>

                <section id="uso" aria-labelledby="legal-cookies-uso-es">
                    <h2 id="legal-cookies-uso-es">Cookies que usa esta web</h2>
                    <p>
                        Son cookies propias: las crea esta web, solo las lee esta web y no se comparten con terceros. Las del panel de
                        consentimiento duran 90 días; pasado ese tiempo, el panel vuelve a preguntarte.
                    </p>
                    <div class="legal__tabla">
                        <table>
                            <caption>Cookies de esta web</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Cookie</th>
                                    <th scope="col">Para qué sirve</th>
                                    <th scope="col">Duración</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row"><code>cookie_LAD</code></th>
                                    <td>Recuerda que ya has respondido al panel de cookies, para no volver a mostrarlo en cada página. Es técnica y no requiere consentimiento.</td>
                                    <td>90 días</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>cookie_custom</code></th>
                                    <td>Guarda que has aceptado las cookies de personalización.</td>
                                    <td>90 días</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>cookie_custom_lang</code></th>
                                    <td>Guarda el idioma en el que se te muestra el panel. Solo se crea si aceptas la personalización.</td>
                                    <td>90 días</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>cookie_analytics</code></th>
                                    <td>Guarda que has aceptado la categoría de analítica. Esta web no carga herramientas de analítica.</td>
                                    <td>90 días</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>cookie_marketing</code></th>
                                    <td>Guarda que has aceptado la categoría de publicidad. Esta web no carga herramientas de publicidad.</td>
                                    <td>90 días</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>cookie_social</code></th>
                                    <td>Guarda que has aceptado la categoría de redes sociales. Esta web no inserta contenidos de redes sociales.</td>
                                    <td>90 días</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>bitacora_admin</code></th>
                                    <td>Solo para el personal que entra en el panel de administración: mantiene su sesión iniciada. No se crea a los visitantes. Es técnica y no requiere consentimiento.</td>
                                    <td>Hasta cerrar el navegador o salir del panel</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p>
                        Si rechazas las cookies, solo se guarda <code>cookie_LAD</code> para recordar tu respuesta. El panel describe
                        también cookies de otros servicios (Google Analytics, Google Ads, YouTube o la sesión PHP) porque es un panel
                        común a muchas webs; esta web no las instala.
                    </p>
                </section>

                <section id="terceros" aria-labelledby="legal-cookies-terceros-es">
                    <h2 id="legal-cookies-terceros-es">Servicios de terceros</h2>
                    <p>
                        El panel de consentimiento se carga desde el servicio CookieLad (webda.eus), que no instala cookies en tu
                        navegador. Los enlaces «Cómo llegar» y «Abrir en el mapa» abren Google Maps en una pestaña nueva: desde ese
                        momento estás en un sitio de Google y se aplica su propia política de cookies.
                    </p>
                </section>

                <section id="gestion" aria-labelledby="legal-cookies-gestion-es">
                    <h2 id="legal-cookies-gestion-es">Cómo cambiar o retirar tu consentimiento</h2>
                    <p>
                        Puedes cambiar tu elección cuando quieras desde el panel de cookies, con este botón o con el icono que queda
                        en la esquina de la pantalla.
                    </p>
                    <p class="legal__accion" data-cookies-configurar hidden>
                        <button class="boton boton--secundario" type="button">Configurar cookies</button>
                    </p>
                    <p>
                        También puedes borrar las cookies o bloquearlas desde la configuración de tu navegador. Si las borras, el
                        panel volverá a preguntarte en tu próxima visita.
                    </p>
                </section>
            </div>
        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
