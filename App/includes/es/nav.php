<a class="saltar" href="#contenido">Saltar al contenido</a>
<nav class="nav01" aria-label="Navegación principal" data-nav01>
    <div class="nav01__inner">
        <a class="nav01__brand" href="<?= url("/es") ?>" aria-label="Bitácora, ir al inicio" title="Bitácora, ir al inicio">
            <img class="nav01__brandSimbolo" src="<?= asset("assets/img/bitacora/bitacora-simbolo-tinta.svg") ?>" alt="" width="48" height="40" />
            <img class="nav01__brandLetra" src="<?= asset("assets/img/bitacora/bitacora-letra-tinta.svg") ?>" alt="" width="171" height="26" />
        </a>

        <button
            class="nav01__toggle"
            type="button"
            aria-controls="nav01-menu-es"
            aria-expanded="false"
            aria-label="Abrir menú"
            data-nav01-toggle
            data-nav01-label-open="Abrir menú"
            data-nav01-label-close="Cerrar menú"
        >
            <span class="nav01__toggleLine"></span>
            <span class="nav01__toggleLine"></span>
            <span class="nav01__toggleLine"></span>
        </button>

        <div class="nav01__panel" id="nav01-menu-es" data-nav01-menu>
            <div class="nav01__panelInner">
                <?php require app_path("includes/es/enlaces.php"); ?>

                <div class="nav01__langs" aria-label="Idiomas">
                    <a
                        class="nav01__lang is-active"
                        href="<?= url(ruta_homologa($url ?? null, "es")) ?>"
                        lang="es"
                        hreflang="es"
                        aria-current="true"
                        title="Castellano"
                        >ES</a
                    >
                    <a
                        class="nav01__lang"
                        href="<?= url(ruta_homologa($url ?? null, "eu")) ?>"
                        lang="eu"
                        hreflang="eu"
                        title="Euskara"
                        >EU</a
                    >
                </div>

                <a class="boton nav01__cta" href="<?= url("/es/contacto") ?>#reservar" title="Reservar mesa en Bitácora">Reservar</a>
            </div>
        </div>
    </div>
</nav>
