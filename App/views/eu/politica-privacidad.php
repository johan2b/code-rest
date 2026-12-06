<?php
// Pribatutasun-politika (art. 13 RGPD y LOPDGDD). Las cookies tienen su propia página.
// Los datos que aún no ha confirmado el cliente se marcan con .legal__falta. Sin indexar.
$bitacora = require app_path("includes/datos/bitacora.php");
$lang = "eu";
?>
<!doctype html>
<html lang="eu">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/eu/pribatutasun-politika")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/pribatutasun-politika")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/politica-privacidad")) ?>" />
        <title>Bitácorako pribatutasun-politika, jatetxea Donostian</title>
        <meta
            name="description"
            content="Bitácorako pribatutasun-politika: nork tratatzen dituen zure datuak, zertarako, zenbat denboraz eta eskubideak nola erabili Donostiako jatetxearen webgunean."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Bitácorako pribatutasun-politika, jatetxea Donostian" />
        <meta property="og:url" content="<?= e(app_url("/eu/pribatutasun-politika")) ?>" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Lege-informazioa</p>
                    <h1 class="header04__title">Pribatutasun-politika</h1>
                </div>
            </div>
        </header>

        <main id="contenido">
            <div class="legal">
                <p class="legal__intro">
                    Politika honek azaltzen du zer datu pertsonal biltzen ditugun webgune honetan, zertarako eta zer eskubide dituzun,
                    (EB) 2016/679 Erregelamenduaren (DBEO) eta Datu Pertsonalak Babesteko eta Eskubide Digitalak Bermatzeko 3/2018 Lege
                    Organikoaren (DPBEDBLO) arabera.
                </p>
                <section id="responsable" aria-labelledby="legal-responsable-eu">
                    <h2 id="legal-responsable-eu">Tratamenduaren arduraduna</h2>
                    <dl class="legal__datos">
                        <dt>Arduraduna</dt>
                        <dd><mark class="legal__falta">[Zain: izen-abizenak edo sozietatearen izena]</mark></dd>
                        <dt>IFZ</dt>
                        <dd><mark class="legal__falta">[Zain: IFZ edo IFK]</mark></dd>
                        <dt>Helbidea</dt>
                        <dd><?= e($bitacora["calle"]) ?>, <?= e($bitacora["cp_ciudad"]) ?> (Gipuzkoa)</dd>
                        <dt>Telefonoa</dt>
                        <dd><a href="<?= e($bitacora["telefono_href"]) ?>"><?= e($bitacora["telefono"]) ?></a></dd>
                        <dt>Pribatutasunerako helbide elektronikoa</dt>
                        <dd><mark class="legal__falta">[Zain: harremanetarako helbide elektronikoa]</mark></dd>
                    </dl>
                    <p>Bitácorak ez du datuak babesteko ordezkaririk izendatu beharrik.</p>
                </section>
                <section id="finalidad" aria-labelledby="legal-finalidad-eu">
                    <h2 id="legal-finalidad-eu">Zer datu tratatzen ditugun eta zertarako</h2>
                    <p>
                        Webgune honetako formularioetan ematen dizkiguzun datuak baino ez ditugu tratatzen. Ez ditugu publizitatea
                        bidaltzeko erabiltzen.
                    </p>
                    <article aria-labelledby="legal-finalidad-reserva-eu">
                        <h3 id="legal-finalidad-reserva-eu">Erreserba-eskaerak</h3>
                        <p>
                            Pertsona kopuruarekin, egunarekin, orduarekin, zure izenarekin eta telefonoarekin erreserba kudeatzen dugu eta
                            deitu egiten dizugu hura berresteko. Eskaera webgunearen zerbitzarian gordetzen da, eta posta elektronikoz ere
                            jasotzen dugu. Datu horiek gabe ezin dizugu mahairik erreserbatu.
                        </p>
                    </article>
                    <article aria-labelledby="legal-finalidad-contacto-eu">
                        <h3 id="legal-finalidad-contacto-eu">Harremanetarako formularioko kontsultak</h3>
                        <p>
                            Zure izenarekin, telefonoarekin, helbide elektronikoarekin eta mezuarekin zure kontsultari erantzuten diogu eta
                            kopia bat bidaltzen dizugu posta elektronikoz. Kontsultarekin batera, IP helbidea, hizkuntza eta bidali zenuen
                            orria erregistratzen ditugu, kontsulta kudeatzeko eta formularioaren gehiegizko erabilerak saihesteko. Eremu
                            guztiak derrigorrezkoak dira.
                        </p>
                    </article>
                    <p>Ez dugu erabaki automatizaturik hartzen, ezta profilik egiten ere zure datuekin.</p>
                </section>
                <section id="legitimacion" aria-labelledby="legal-legitimacion-eu">
                    <h2 id="legal-legitimacion-eu">Legitimazioa</h2>
                    <ul>
                        <li>
                            <strong>Erreserbak:</strong> zuk eskatutako kontratu aurreko neurriak aplikatzea (DBEOren 6.1.b art.).
                        </li>
                        <li>
                            <strong>Kontsultak:</strong> zure baimena, formularioko laukia markatzean ematen duzuna (DBEOren 6.1.a art.).
                            Nahi duzunean kendu dezakezu, aurretik egindako tratamenduari eragin gabe.
                        </li>
                        <li>
                            <strong>IP helbidea eta gehiegikerien prebentzioa:</strong> webgunea seguru mantentzeko dugun interes legitimoa
                            (DBEOren 6.1.f art.).
                        </li>
                    </ul>
                    <p>14 urte baino gutxiago badituzu, zure ama, aita edo tutorearen baimena behar duzu zure datuak bidaltzeko.</p>
                </section>
                <section id="destinatarios" aria-labelledby="legal-destinatarios-eu">
                    <h2 id="legal-destinatarios-eu">Hartzaileak</h2>
                    <p>
                        Ez dizkiegu zure datuak hirugarrenei lagatzen, legeak hala behartzen ez badu. Zerbitzu teknikoak ematen dizkiguten
                        hornitzaileek zerbitzu horiek emateko baino ez dituzte datuak erabiltzen, tratamendu-mandatuko kontratu batekin:
                    </p>
                    <ul>
                        <li>Web-ostatua eta posta elektronikoa: <mark class="legal__falta">[Zain: hornitzailea]</mark>.</li>
                        <li>Cookie-panela: CookieLad (webda.eus); panela kargatzean IP helbidea jasotzen du.</li>
                    </ul>
                    <p>
                        Ez dugu daturik nazioartera transferitzen.
                        <mark class="legal__falta">[Zain: berretsi ostatu- eta posta-hornitzaileak Europako Esparru Ekonomikoan tratatzen dituela datuak]</mark>
                    </p>
                </section>
                <section id="conservacion" aria-labelledby="legal-conservacion-eu">
                    <h2 id="legal-conservacion-eu">Datuen kontserbazioa</h2>
                    <ul>
                        <li>
                            <strong>Erreserbak:</strong> kudeatzeko gordetzen dira, eta erreserbaren egunetik 30 egunera automatikoki
                            ezabatzen dira.
                        </li>
                        <li>
                            <strong>Kontsultak:</strong> erantzuten diegun bitartean eta, ondoren, zure baimena kendu edo ezabatzeko eskatu
                            arte.
                        </li>
                    </ul>
                    <p>
                        Epe horiek igarotakoan, datuak blokeatu egiten dira legezko erantzukizunak eska daitezkeen denboran, eta gero
                        ezabatu egiten dira.
                    </p>
                </section>
                <section id="derechos" aria-labelledby="legal-derechos-eu">
                    <h2 id="legal-derechos-eu">Eskubideak</h2>
                    <p>
                        Zure datuak eskuratzeko, zuzentzeko, ezabatzeko, haien tratamenduaren aurka egiteko, hura mugatzeko edo formatu
                        eramangarrian jasotzeko eska diezaguke, baita zure baimena kentzeko ere. Idatzi helbide honetara:
                        <mark class="legal__falta">[Zain: harremanetarako helbide elektronikoa]</mark>, edo eskatu jatetxean. Nor zaren
                        egiaztatu ezin badugu, nortasuna egiaztatzeko eskatuko dizugu. Hilabeteko epean erantzungo dizugu.
                    </p>
                    <p>
                        Zure eskaera behar bezala kudeatu ez dugula uste baduzu, erreklamazioa aurkez dezakezu Datuak Babesteko Espainiako
                        Agentzian:
                        <a href="https://www.aepd.es" target="_blank" rel="noopener" title="Datuak Babesteko Espainiako Agentzia (fitxa berri batean irekitzen da)">aepd.es</a>.
                    </p>
                </section>
                <section id="cookies" aria-labelledby="legal-cookies-eu">
                    <h2 id="legal-cookies-eu">Cookieak</h2>
                    <p>
                        Webgune honek zer cookie erabiltzen dituen, zertarako diren eta zure baimena nola aldatu
                        <a href="<?= url("/eu/cookieak") ?>" title="Bitácorako cookie-politika">cookie-politikan</a> azaltzen da.
                    </p>
                </section>
            </div>
        </main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
