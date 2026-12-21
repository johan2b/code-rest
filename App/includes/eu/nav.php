<a class="saltar" href="#contenido">Joan edukira</a>
<nav class="nav02" aria-label="Nabigazio nagusia" data-nav02>
    <div class="nav02__inner">
        <a class="nav02__brand" href="<?= url("/eu") ?>" aria-label="[Nombre], joan hasierara" title="[Nombre], joan hasierara">
            <img class="nav02__brandSimbolo" src="<?= asset("assets/img/bitacora/bitacora-simbolo-tinta.svg") ?>" alt="" width="48" height="40" />
            <img class="nav02__brandLetra" src="<?= asset("assets/img/bitacora/bitacora-letra-tinta.svg") ?>" alt="" width="171" height="26" />
        </a>

        <a class="boton nav02__ctaMovil" href="<?= url("/eu/harremanetarako") ?>#reservar" title="Erreserbatu mahaia [Nombre]-n">Erreserbatu</a>

        <button
            class="nav02__toggle"
            type="button"
            aria-controls="nav02-menu-eu"
            aria-expanded="false"
            aria-label="Ireki menua"
            data-nav02-toggle
            data-nav02-label-open="Ireki menua"
            data-nav02-label-close="Itxi menua"
        >
            <span class="nav02__toggleLine"></span>
            <span class="nav02__toggleLine"></span>
            <span class="nav02__toggleLine"></span>
        </button>

        <div class="nav02__panel" id="nav02-menu-eu" data-nav02-menu>
            <div class="nav02__panelInner">
                <?php require app_path("includes/eu/enlaces.php"); ?>

                <div class="nav02__pie">
                    <a class="boton nav02__cta" href="<?= url("/eu/harremanetarako") ?>#reservar" title="Erreserbatu mahaia [Nombre]-n">Erreserbatu<span class="nav02__ctaMesa">&nbsp;mahaia</span></a>

                    <div class="nav02__langs" role="group" aria-label="Hizkuntzak">
                        <a
                            class="nav02__lang"
                            href="<?= url(ruta_homologa($url ?? null, "es")) ?>"
                            lang="es"
                            hreflang="es"
                            title="Castellano"
                            >ES</a
                        >
                        <span aria-hidden="true">·</span>
                        <a
                            class="nav02__lang is-active"
                            href="<?= url(ruta_homologa($url ?? null, "eu")) ?>"
                            lang="eu"
                            hreflang="eu"
                            aria-current="true"
                            title="Euskara"
                            >EU</a
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
