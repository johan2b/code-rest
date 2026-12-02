<?php $bitacora = require app_path("includes/datos/bitacora.php"); ?>
<footer class="footer01">
    <div class="footer01__inner">
        <section class="footer01__column" aria-labelledby="footer-marca-eu">
            <h2 class="footer01__title" id="footer-marca-eu">
                <img
                    class="footer01__marca"
                    src="<?= asset("assets/img/bitacora/bitacora-letra-blanco.svg") ?>"
                    alt="Bitácora"
                    width="171"
                    height="26"
                    loading="lazy"
                />
            </h2>
            <address class="footer01__address">
                <a class="footer01__link" href="<?= e($bitacora["mapa"]) ?>" target="_blank" rel="noopener" title="Ikusi Bitácora mapan">
                    <span>Juan Zaragüeta kalea, 4, <?= e($bitacora["cp_ciudad"]) ?></span>
                </a>
                <a class="footer01__link" href="<?= e($bitacora["telefono_href"]) ?>" title="Deitu Bitácorari">
                    <span><?= e($bitacora["telefono"]) ?></span>
                </a>
            </address>
        </section>
        <section class="footer01__column" aria-labelledby="footer-navegacion-eu">
            <h2 class="footer01__title" id="footer-navegacion-eu">Nabigazioa</h2>
            <?php require app_path("includes/eu/enlaces.php"); ?>
        </section>
        <section class="footer01__column" aria-labelledby="footer-visita-eu">
            <h2 class="footer01__title" id="footer-visita-eu">Etorri gurera</h2>
            <p class="footer01__text">Asteartetik igandera. Astelehenetan itxita.</p>
            <p class="footer01__text">Galdetu edozein alergenori buruz.</p>
            <a class="footer01__link" href="<?= url("/eu/harremanetarako") ?>" title="Ordutegi osoa eta nola iritsi">Ordutegia eta nola iritsi</a>
        </section>
    </div>
    <div class="footer01__bottom">
        <p>Bitácora · Jatetxea · Taberna &copy; <?= date("Y") ?></p>
    </div>
</footer>
