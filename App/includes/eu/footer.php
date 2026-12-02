<?php $bitacora = require app_path("includes/datos/bitacora.php"); ?>
<footer class="footer02 fondoNoche">
    <div class="footer02__cta">
        <div>
            <p class="footer02__ctaTitulo">Mahaia gordeko dizugu?</p>
            <p class="footer02__ctaNota">Abisatu gabe ere etor zaitezke.</p>
        </div>
        <div class="botonera">
            <a class="boton boton--claro" href="<?= url("/eu/harremanetarako") ?>#reservar" title="Erreserbatu mahaia Bitácoran">Erreserbatu mahaia</a>
            <a class="boton boton--contornoClaro" href="<?= e($bitacora["telefono_href"]) ?>" title="Deitu Bitácorari"><?= e($bitacora["telefono"]) ?></a>
        </div>
    </div>

    <div class="footer02__cuerda" aria-hidden="true"></div>

    <div class="footer02__inner">
        <div class="footer02__column footer02__column--marca">
            <img
                class="footer02__marca"
                src="<?= asset("assets/img/bitacora/bitacora-letra-blanco.svg") ?>"
                alt="Bitácora"
                width="171"
                height="26"
                loading="lazy"
            />
            <p class="footer02__lema">Presarik gabe. Itxaron gabe.</p>
            <p class="footer02__coordenadas">43°19′ N · 1°59′ W</p>
        </div>

        <nav class="footer02__column" aria-labelledby="footer-navegacion-eu">
            <h2 class="footer02__title" id="footer-navegacion-eu">Nabigazioa</h2>
            <?php require app_path("includes/eu/enlaces.php"); ?>
            <a class="footer02__link" href="<?= url("/eu/harremanetarako") ?>#reservar" title="Erreserbatu mahaia Bitácoran">Erreserbatu mahaia</a>
            <p class="footer02__langs">
                <a class="footer02__lang" href="<?= url(ruta_homologa($url ?? null, "es")) ?>" lang="es" hreflang="es" title="Castellano">ES</a>
                <span aria-hidden="true">·</span>
                <a class="footer02__lang is-active" href="<?= url(ruta_homologa($url ?? null, "eu")) ?>" lang="eu" hreflang="eu" aria-current="true" title="Euskara">EU</a>
            </p>
        </nav>

        <section class="footer02__column" aria-labelledby="footer-contacto-eu">
            <h2 class="footer02__title" id="footer-contacto-eu">Harremanetarako</h2>
            <address class="footer02__address">
                <span>Juan Zaragüeta kalea, 4<br /><?= e($bitacora["cp_ciudad"]) ?></span>
                <a class="footer02__link" href="<?= e($bitacora["telefono_href"]) ?>" title="Deitu Bitácorari"><?= e($bitacora["telefono"]) ?></a>
                <a class="footer02__link footer02__link--subrayado" href="<?= e($bitacora["mapa"]) ?>" target="_blank" rel="noopener" title="Nola iritsi Bitácorara (fitxa berri batean irekitzen da)">Nola iritsi</a>
            </address>
        </section>

        <section class="footer02__column" aria-labelledby="footer-horario-eu">
            <h2 class="footer02__title" id="footer-horario-eu">Ordutegia</h2>
            <?php foreach ($bitacora["filas_horario"] as $fila): ?>
                <p class="footer02__text"><?= e($fila["eu"]) ?>: <?= e($fila["horas"] ?? "itxita") ?></p>
            <?php endforeach; ?>
        </section>
    </div>

    <div class="footer02__legal">
        <ul class="footer02__legalLista">
            <li><a class="footer02__legalLink" href="<?= url("/eu/pribatutasun-politika") ?>#cookies" title="Webgune honek erabiltzen dituen cookieak eta nola kudeatu">Cookieen kudeaketa</a></li>
            <li><a class="footer02__legalLink" href="<?= url("/eu/lege-oharra") ?>" title="Bitácorako lege-oharra">Lege-oharra</a></li>
            <li><a class="footer02__legalLink" href="<?= url("/eu/pribatutasun-politika") ?>" title="Bitácorako pribatutasun-politika">Pribatutasun-politika</a></li>
        </ul>
        <p>&copy; <?= date("Y") ?> Bitácora · Jatetxea · Taberna</p>
    </div>
</footer>
