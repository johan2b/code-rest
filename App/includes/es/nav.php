<a class="saltar" href="#contenido">Saltar al contenido</a>
<nav class="nav02" aria-label="Navegación principal" data-nav02>
    <div class="nav02__inner">
        <a class="nav02__brand" href="<?= url("/es") ?>" aria-label="Bitácora, ir al inicio" title="Bitácora, ir al inicio">
            <img class="nav02__brandSimbolo" src="<?= asset("assets/img/bitacora/bitacora-simbolo-tinta.svg") ?>" alt="" width="48" height="40" />
            <img class="nav02__brandLetra" src="<?= asset("assets/img/bitacora/bitacora-letra-tinta.svg") ?>" alt="" width="171" height="26" />
        </a>

        <a class="boton nav02__ctaMovil" href="<?= url("/es/contacto") ?>#reservar" title="Reservar mesa en Bitácora">Reservar</a>

        <button
            class="nav02__toggle"
            type="button"
            aria-controls="nav02-menu-es"
            aria-expanded="false"
            aria-label="Abrir menú"
            data-nav02-toggle
            data-nav02-label-open="Abrir menú"
            data-nav02-label-close="Cerrar menú"
        >
            <span class="nav02__toggleLine"></span>
            <span class="nav02__toggleLine"></span>
            <span class="nav02__toggleLine"></span>
        </button>

        <div class="nav02__panel" id="nav02-menu-es" data-nav02-menu>
            <div class="nav02__panelInner">
                <?php require app_path("includes/es/enlaces.php"); ?>

                <div class="nav02__pie">
                    <a class="boton nav02__cta" href="<?= url("/es/contacto") ?>#reservar" title="Reservar mesa en Bitácora">Reservar<span class="nav02__ctaMesa">&nbsp;mesa</span></a>

                    <div class="nav02__langs" role="group" aria-label="Idiomas">
                        <a
                            class="nav02__lang is-active"
                            href="<?= url(ruta_homologa($url ?? null, "es")) ?>"
                            lang="es"
                            hreflang="es"
                            aria-current="true"
                            title="Castellano"
                            >ES</a
                        >
                        <span aria-hidden="true">·</span>
                        <a
                            class="nav02__lang"
                            href="<?= url(ruta_homologa($url ?? null, "eu")) ?>"
                            lang="eu"
                            hreflang="eu"
                            title="Euskara"
                            >EU</a
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
