<?php
// Lege-oharra (LSSI-CE, 10. art.). Los datos del titular que aún no ha confirmado
// el cliente se marcan con .legal__falta. Sin indexar.
$bitacora = require app_path("includes/datos/bitacora.php");
$lang = "eu";
?>
<!doctype html>
<html lang="eu">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= e(app_url("/eu/lege-oharra")) ?>" />
        <link rel="alternate" hreflang="es" href="<?= e(app_url("/es/aviso-legal")) ?>" />
        <link rel="alternate" hreflang="eu" href="<?= e(app_url("/eu/lege-oharra")) ?>" />
        <link rel="alternate" hreflang="x-default" href="<?= e(app_url("/es/aviso-legal")) ?>" />
        <title>Bitácorako lege-oharra, jatetxea eta taberna Donostian</title>
        <meta
            name="description"
            content="Bitácora jatetxe eta tabernaren webguneko lege-oharra: titularraren datuak, erabilera-baldintzak, jabetza intelektuala eta legedi aplikagarria."
        />
        <meta name="robots" content="noindex, follow" />
        <meta name="theme-color" content="#0c1f3d" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="eu_ES" />
        <meta property="og:site_name" content="Bitácora" />
        <meta property="og:title" content="Bitácorako lege-oharra, jatetxea eta taberna Donostian" />
        <meta property="og:url" content="<?= e(app_url("/eu/lege-oharra")) ?>" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/eu/nav.php"); ?>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Lege-informazioa</p>
                    <h1 class="header04__title">Lege-oharra</h1>
                </div>
            </div>
        </header>

        <main id="contenido">
            <div class="legal">
                <p class="legal__intro">
                    Lege-ohar honek webgune honen erabilera arautzen du, eta Informazio-gizartearen zerbitzuei eta merkataritza
                    elektronikoari buruzko 34/2002 Legearen (LSSI-CE) 10. artikuluko informazio-betebeharra betetzen du.
                </p>
                <section id="datos" aria-labelledby="legal-datos-eu">
                    <h2 id="legal-datos-eu">Datu identifikagarriak</h2>
                    <p>Webgune honen eta Bitácora jatetxearen titularra hau da:</p>
                    <dl class="legal__datos">
                        <dt>Titularra</dt>
                        <dd><mark class="legal__falta">[Zain: izen-abizenak edo sozietatearen izena]</mark></dd>
                        <dt>IFZ</dt>
                        <dd><mark class="legal__falta">[Zain: IFZ edo IFK]</mark></dd>
                        <dt>Helbidea</dt>
                        <dd><mark class="legal__falta">[Zain: helbide soziala, jatetxearena ez bada]</mark></dd>
                        <dt>Establezimendua</dt>
                        <dd><?= e($bitacora["calle"]) ?>, <?= e($bitacora["cp_ciudad"]) ?> (Gipuzkoa)</dd>
                        <dt>Telefonoa</dt>
                        <dd><a href="<?= e($bitacora["telefono_href"]) ?>"><?= e($bitacora["telefono"]) ?></a></dd>
                        <dt>Helbide elektronikoa</dt>
                        <dd><mark class="legal__falta">[Zain: harremanetarako helbide elektronikoa]</mark></dd>
                        <dt>Erregistro-datuak</dt>
                        <dd><mark class="legal__falta">[Zain: Merkataritza Erregistroa, liburukia, folioa eta orria, sozietatea bada]</mark></dd>
                    </dl>
                </section>
                <section id="uso" aria-labelledby="legal-uso-eu">
                    <h2 id="legal-uso-eu">Erabilera-baldintzak</h2>
                    <p>
                        Webgune honetara sartzea doakoa da eta ez da erregistratu behar. Bertan nabigatzean, baldintza hauek onartzen
                        dituzu. Webgunea legez erabiltzeko konpromisoa hartzen duzu, eta ez duzu egingo hura kaltetu, haren funtzionamendua
                        eragotzi edo beste pertsona batzuei kalte egin diezaiekeen ezer.
                    </p>
                    <p>
                        Karta, eguneko menua, prezioak eta ordutegiak informazio gisa ematen dira, eta alda daitezke. Webgunetik bidalitako
                        erreserba-eskaera ez dago berretsita, deitu eta berresten dizugun arte.
                    </p>
                </section>
                <section id="propiedad" aria-labelledby="legal-propiedad-eu">
                    <h2 id="legal-propiedad-eu">Jabetza intelektuala eta industriala</h2>
                    <p>
                        Webgune honetako testuak, argazkiak, logotipoak, diseinua eta kodea titularrarenak dira, edo egileen baimenarekin
                        erabiltzen dira. Jabetza Intelektualaren Legeak eta marken araudiak babesten dituzte.
                    </p>
                    <p>
                        Ikus ditzakezu eta webgune honetarako estekak partekatu. Haiek erreproduzitzeko, banatzeko, eraldatzeko edo
                        jendaurrean komunikatzeko, titularraren idatzizko baimena behar duzu.
                    </p>
                </section>
                <section id="responsabilidad" aria-labelledby="legal-responsabilidad-eu">
                    <h2 id="legal-responsabilidad-eu">Erantzukizuna</h2>
                    <p>
                        Webgune honetako informazioa zuzena eta eguneratua izan dadin saiatzen gara, baina akatsak izan ditzake edo
                        zaharkituta gera daiteke. Titularrak ez du erantzukizunik webgunearen erabilera desegokiak eragindako kalteengatik,
                        ezta mantentze-lanek, akats teknikoek edo bere kontroletik kanpoko arrazoiek eragindako etenengatik ere.
                    </p>
                    <p>
                        Beste webgune batzuetarako estekak, Google Maps adibidez, zure erosotasunerako eskaintzen dira. Titularrak ez ditu
                        webgune horiek kontrolatzen eta ez du haien edukiaren erantzukizunik, LSSI-CEren 17. artikuluaren arabera. Esteka
                        batek legez kanpoko eduki batera eramaten duela ikusten baduzu, jakinarazi iezaguzu eta kendu egingo dugu.
                    </p>
                </section>
                <section id="privacidad" aria-labelledby="legal-privacidad-eu">
                    <h2 id="legal-privacidad-eu">Pribatutasuna eta cookieak</h2>
                    <p>
                        Bidaltzen dizkiguzun datuak nola tratatzen ditugun
                        <a href="<?= url("/eu/pribatutasun-politika") ?>" title="Bitácorako pribatutasun-politika">pribatutasun-politikan</a>
                        azaltzen da, eta webgune honek zer cookie erabiltzen dituen,
                        <a href="<?= url("/eu/cookieak") ?>" title="Bitácorako cookie-politika">cookie-politikan</a>.
                    </p>
                </section>
                <section id="legislacion" aria-labelledby="legal-legislacion-eu">
                    <h2 id="legal-legislacion-eu">Legedi aplikagarria</h2>
                    <p>
                        Lege-ohar hau Espainiako legediak arautzen du. Edozein gatazkatarako, legearen arabera dagozkien epaitegiak eta
                        auzitegiak izango dira eskudun. Kontsumitzailea bazara, zure egoitzakoak.
                    </p>
                </section>
            </div>
        </main>

        <?php require app_path("includes/eu/footer.php"); ?>
    </body>
</html>
