<?php $bitacora = require app_path("includes/datos/bitacora.php"); ?>
<footer class="footer01">
    <div class="footer01__inner">
        <section class="footer01__column" aria-labelledby="footer-marca-es">
            <h2 class="footer01__title" id="footer-marca-es">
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
                <a class="footer01__link" href="<?= e($bitacora["mapa"]) ?>" target="_blank" rel="noopener" title="Ver Bitácora en el mapa">
                    <span><?= e($bitacora["calle"]) ?>, <?= e($bitacora["cp_ciudad"]) ?></span>
                </a>
                <a class="footer01__link" href="<?= e($bitacora["telefono_href"]) ?>" title="Llamar a Bitácora">
                    <span><?= e($bitacora["telefono"]) ?></span>
                </a>
            </address>
        </section>
        <section class="footer01__column" aria-labelledby="footer-navegacion-es">
            <h2 class="footer01__title" id="footer-navegacion-es">Navegación</h2>
            <?php require app_path("includes/es/enlaces.php"); ?>
        </section>
        <section class="footer01__column" aria-labelledby="footer-visita-es">
            <h2 class="footer01__title" id="footer-visita-es">Visítanos</h2>
            <p class="footer01__text">Martes a domingo. Lunes cerrado.</p>
            <p class="footer01__text">Pregúntanos por cualquier alérgeno.</p>
            <a class="footer01__link" href="<?= url("/es/contacto") ?>" title="Horario completo y cómo llegar">Horario y cómo llegar</a>
        </section>
    </div>
    <div class="footer01__bottom">
        <p>Bitácora · Restaurante · Bar &copy; <?= date("Y") ?></p>
    </div>
</footer>
