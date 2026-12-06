<?php
// Cookie-politika (art. 22.2 LSSI-CE). Solo describe las cookies que la web usa
// realmente: las del panel CookieLad. Sin indexar.
$lang = "eu";
?>
<!doctype html>
<html lang="eu">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/eu/cookieak")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/cookies")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/cookieak")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/cookies")) ?>" />
        <title>Bitácorako cookie-politika, jatetxea Donostian</title>
        <meta
            name="description"
            content="Bitácorako cookie-politika: Donostiako jatetxe honen webguneak zer cookie erabiltzen dituen, zertarako, zenbat irauten duten eta nola aldatu zure baimena."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Bitácorako cookie-politika, jatetxea Donostian" />
        <meta property="og:url" content="<?= e(app_url("/eu/cookieak")) ?>" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Lege-informazioa</p>
                    <h1 class="header04__title">Cookie-politika</h1>
                </div>
            </div>
        </header>

        <main id="contenido">
            <div class="legal">
                <p class="legal__intro">
                    Cookiea webguneak zure nabigatzailean gordetzen duen fitxategi txiki bat da. Webgune honek baimen-paneleko
                    (CookieLad) cookieak erabiltzen ditu, panel horretan aukeratzen duzuna gogoratzeko, eta saio-cookie bat
                    administrazio-panelean sartzen diren langileentzat. Ez dugu
                    analitikako, publizitateko edo sare sozialetako cookierik erabiltzen.
                </p>

                <section id="uso" aria-labelledby="legal-cookies-uso-eu">
                    <h2 id="legal-cookies-uso-eu">Webgune honek erabiltzen dituen cookieak</h2>
                    <p>
                        Cookie propioak dira: webgune honek sortzen ditu, webgune honek bakarrik irakurtzen ditu eta ez dira
                        hirugarrenekin partekatzen. Baimen-panelekoek 90 egun irauten dute; epe hori igarotakoan, panelak berriro
                        galdetuko dizu.
                    </p>
                    <div class="legal__tabla">
                        <table>
                            <caption>Webgune honetako cookieak</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Cookiea</th>
                                    <th scope="col">Zertarako den</th>
                                    <th scope="col">Iraupena</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row"><code>cookie_LAD</code></th>
                                    <td>Cookie-panelari erantzun diozula gogoratzen du, orri bakoitzean berriro ez erakusteko. Teknikoa da eta ez du baimenik behar.</td>
                                    <td>90 egun</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>cookie_custom</code></th>
                                    <td>Pertsonalizazio-cookieak onartu dituzula gordetzen du.</td>
                                    <td>90 egun</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>cookie_custom_lang</code></th>
                                    <td>Panela zein hizkuntzatan erakusten zaizun gordetzen du. Pertsonalizazioa onartzen baduzu bakarrik sortzen da.</td>
                                    <td>90 egun</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>cookie_analytics</code></th>
                                    <td>Analitika-kategoria onartu duzula gordetzen du. Webgune honek ez du analitika-tresnarik kargatzen.</td>
                                    <td>90 egun</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>cookie_marketing</code></th>
                                    <td>Publizitate-kategoria onartu duzula gordetzen du. Webgune honek ez du publizitate-tresnarik kargatzen.</td>
                                    <td>90 egun</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>cookie_social</code></th>
                                    <td>Sare sozialen kategoria onartu duzula gordetzen du. Webgune honek ez du sare sozialetako edukirik txertatzen.</td>
                                    <td>90 egun</td>
                                </tr>
                                <tr>
                                    <th scope="row"><code>bitacora_admin</code></th>
                                    <td>Administrazio-panelean sartzen diren langileentzat bakarrik: haien saioa irekita mantentzen du. Bisitariei ez zaie sortzen. Teknikoa da eta ez du baimenik behar.</td>
                                    <td>Nabigatzailea itxi edo paneletik irten arte</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p>
                        Cookieak baztertzen badituzu, <code>cookie_LAD</code> bakarrik gordetzen da zure erantzuna gogoratzeko.
                        Panelak beste zerbitzu batzuen cookieak ere deskribatzen ditu (Google Analytics, Google Ads, YouTube edo PHP
                        saioa), webgune askotan erabiltzen den panela delako; webgune honek ez ditu instalatzen.
                    </p>
                </section>

                <section id="terceros" aria-labelledby="legal-cookies-terceros-eu">
                    <h2 id="legal-cookies-terceros-eu">Hirugarrenen zerbitzuak</h2>
                    <p>
                        Baimen-panela CookieLad zerbitzutik (webda.eus) kargatzen da, eta zerbitzu horrek ez du cookierik instalatzen
                        zure nabigatzailean. Mapa irekitzen duten estekek Google Maps irekitzen dute fitxa berri batean: une horretatik
                        aurrera Googleren webgune batean zaude, eta haren cookie-politika aplikatzen da.
                    </p>
                </section>

                <section id="gestion" aria-labelledby="legal-cookies-gestion-eu">
                    <h2 id="legal-cookies-gestion-eu">Nola aldatu edo kendu zure baimena</h2>
                    <p>
                        Zure aukera nahi duzunean alda dezakezu cookie-paneletik, botoi honekin edo pantailaren izkinan geratzen den
                        ikonoarekin.
                    </p>
                    <p class="legal__accion" data-cookies-configurar hidden>
                        <button class="boton boton--secundario" type="button">Cookieak konfiguratu</button>
                    </p>
                    <p>
                        Cookieak ezabatu edo blokeatu ere egin ditzakezu nabigatzailearen ezarpenetatik. Ezabatzen badituzu, panelak
                        berriro galdetuko dizu hurrengo bisitan.
                    </p>
                </section>
            </div>
        </main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
