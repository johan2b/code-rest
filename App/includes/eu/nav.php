<a class="saltar" href="#contenido">Joan edukira</a>
<nav class="nav01" aria-label="Nabigazio nagusia" data-nav01>
    <div class="nav01__inner">
        <a class="nav01__brand" href="<?= url("/eu") ?>" aria-label="Bitácora, joan hasierara" title="Bitácora, joan hasierara">
            <img class="nav01__brandSimbolo" src="<?= asset("assets/img/bitacora/bitacora-simbolo-tinta.svg") ?>" alt="" width="48" height="40" />
            <img class="nav01__brandLetra" src="<?= asset("assets/img/bitacora/bitacora-letra-tinta.svg") ?>" alt="" width="171" height="26" />
        </a>

        <button
            class="nav01__toggle"
            type="button"
            aria-controls="nav01-menu-eu"
            aria-expanded="false"
            aria-label="Ireki menua"
            data-nav01-toggle
            data-nav01-label-open="Ireki menua"
            data-nav01-label-close="Itxi menua"
        >
            <span class="nav01__toggleLine"></span>
            <span class="nav01__toggleLine"></span>
            <span class="nav01__toggleLine"></span>
        </button>

        <div class="nav01__panel" id="nav01-menu-eu" data-nav01-menu>
            <div class="nav01__panelInner">
                <?php require app_path("includes/eu/enlaces.php"); ?>

                <div class="nav01__langs" aria-label="Hizkuntzak">
                    <a
                        class="nav01__lang"
                        href="<?= url(ruta_homologa($url ?? null, "es")) ?>"
                        lang="es"
                        hreflang="es"
                        title="Castellano"
                        >ES</a
                    >
                    <a
                        class="nav01__lang is-active"
                        href="<?= url(ruta_homologa($url ?? null, "eu")) ?>"
                        lang="eu"
                        hreflang="eu"
                        aria-current="true"
                        title="Euskara"
                        >EU</a
                    >
                </div>

                <a class="boton nav01__cta" href="<?= url("/eu/harremanetarako") ?>#reservar" title="Erreserbatu mahaia Bitácoran">Erreserbatu</a>
            </div>
        </div>
    </div>
</nav>
