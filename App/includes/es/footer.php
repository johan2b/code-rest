<?php $bitacora = require app_path("includes/datos/bitacora.php"); ?>
<footer class="footer02 fondoNoche">
    <div class="footer02__cta">
        <div>
            <p class="footer02__ctaTitulo">¿Te guardamos mesa?</p>
            <p class="footer02__ctaNota">También puedes pasar sin avisar.</p>
        </div>
        <div class="botonera">
            <a class="boton boton--claro" href="<?= url("/es/contacto") ?>#reservar" title="Reservar mesa en Bitácora">Reservar mesa</a>
            <a class="boton boton--contornoClaro" href="<?= e($bitacora["telefono_href"]) ?>" title="Llamar a Bitácora"><?= e($bitacora["telefono"]) ?></a>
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
            <p class="footer02__lema">Sin prisa. Sin espera.</p>
            <p class="footer02__coordenadas">43°19′ N · 1°59′ O</p>
        </div>

        <nav class="footer02__column" aria-labelledby="footer-navegacion-es">
            <h2 class="footer02__title" id="footer-navegacion-es">Navegación</h2>
            <?php require app_path("includes/es/enlaces.php"); ?>
            <a class="footer02__link" href="<?= url("/es/contacto") ?>#reservar" title="Reservar mesa en Bitácora">Reservar mesa</a>
            <p class="footer02__langs">
                <a class="footer02__lang is-active" href="<?= url(ruta_homologa($url ?? null, "es")) ?>" lang="es" hreflang="es" aria-current="true" title="Castellano">ES</a>
                <span aria-hidden="true">·</span>
                <a class="footer02__lang" href="<?= url(ruta_homologa($url ?? null, "eu")) ?>" lang="eu" hreflang="eu" title="Euskara">EU</a>
            </p>
        </nav>

        <section class="footer02__column" aria-labelledby="footer-contacto-es">
            <h2 class="footer02__title" id="footer-contacto-es">Contacto</h2>
            <address class="footer02__address">
                <span><?= e($bitacora["calle"]) ?><br /><?= e($bitacora["cp_ciudad"]) ?></span>
                <a class="footer02__link" href="<?= e($bitacora["telefono_href"]) ?>" title="Llamar a Bitácora"><?= e($bitacora["telefono"]) ?></a>
                <a class="footer02__link footer02__link--subrayado" href="<?= e($bitacora["mapa"]) ?>" target="_blank" rel="noopener" title="Cómo llegar a Bitácora (se abre en una pestaña nueva)">Cómo llegar</a>
            </address>
        </section>

        <section class="footer02__column" aria-labelledby="footer-horario-es">
            <h2 class="footer02__title" id="footer-horario-es">Horario</h2>
            <?php foreach ($bitacora["filas_horario"] as $fila): ?>
                <p class="footer02__text"><?= e($fila["es"]) ?>: <?= e($fila["horas"] ?? "cerrado") ?></p>
            <?php endforeach; ?>
        </section>
    </div>

    <div class="footer02__legal">
        <ul class="footer02__legalLista">
            <li><a class="footer02__legalLink" href="<?= url("/es/politica-privacidad") ?>#cookies" title="Cookies que usa esta web y cómo gestionarlas">Gestión de cookies</a></li>
            <li><a class="footer02__legalLink" href="<?= url("/es/aviso-legal") ?>" title="Aviso legal de Bitácora">Aviso legal</a></li>
            <li><a class="footer02__legalLink" href="<?= url("/es/politica-privacidad") ?>" title="Política de privacidad de Bitácora">Política de privacidad</a></li>
        </ul>
        <p>&copy; <?= date("Y") ?> Bitácora · Restaurante · Bar</p>
    </div>
</footer>
