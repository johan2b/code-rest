<?php
// artReserva01: formulario de reserva. POST a /app/reserva (App/app/reserva.php).
// Requiere $lang ("es" | "eu"). Horas, máximo de personas y tramos de apertura
// salen de App/includes/datos/bitacora.php, igual que en el controlador.
// Se presenta dentro de una pizarra (moduloPizarra01): campos sobre papel claro
// y botón cuerda. La validación y el envío no cambian (_artReserva01.js).
$bitacora = require app_path("includes/datos/bitacora.php");
require_once app_path("includes/fechas.php");
// Primer día que se puede reservar desde la web (el JS lo recalcula con la hora del navegador).
$reservaPrimerDia = bitacora_hoy()->modify("+" . (int) $bitacora["antelacion_dias"] . " days")->format("Y-m-d");
$reservaTextos = [
    "es" => [
        "titulo" => "Reservar mesa",
        "entradilla" => "Para comer o cenar. Para más de %d, llámanos.",
        "personas" => "Personas",
        "persona" => "%d persona",
        "personas_n" => "%d personas",
        "dia" => "Día",
        "hora" => "Hora",
        "nombre" => "Nombre",
        "nombre_ph" => "Tu nombre",
        "telefono" => "Teléfono",
        "enviar" => "Pedir mesa",
        "nota" => "Te llamaremos para confirmar la reserva.",
        "hoy" => "Para hoy mismo, mejor llámanos al",
        "privacidad" => "Responsable: [Nombre]. Usamos tu nombre y teléfono solo para gestionar la reserva. Más información en la",
        "privacidad_enlace" => "política de privacidad",
        "privacidad_url" => "/es/politica-privacidad",
    ],
    "eu" => [
        "titulo" => "Erreserbatu mahaia",
        "entradilla" => "Bazkaltzeko edo afaltzeko. %d baino gehiago bazarete, deitu iezaguzu.",
        "personas" => "Pertsonak",
        "persona" => "Pertsona %d",
        "personas_n" => "%d pertsona",
        "dia" => "Eguna",
        "hora" => "Ordua",
        "nombre" => "Izena",
        "nombre_ph" => "Zure izena",
        "telefono" => "Telefonoa",
        "enviar" => "Eskatu mahaia",
        "nota" => "Deituko dizugu erreserba berresteko.",
        "hoy" => "Gaur bertarako, hobe deitu iezaguzu zenbaki honetara:",
        "privacidad" => "Arduraduna: [Nombre]. Zure izena eta telefonoa erreserba kudeatzeko baino ez ditugu erabiltzen. Informazio gehiago:",
        "privacidad_enlace" => "pribatutasun-politika",
        "privacidad_url" => "/eu/pribatutasun-politika",
    ],
][$lang];
?>
<section class="artReserva01 moduloPizarra01" id="reservar" aria-labelledby="reserva-titulo-<?= e($lang) ?>">
    <h2 class="moduloPizarra01__titulo artReserva01__titulo" id="reserva-titulo-<?= e($lang) ?>"><?= e($reservaTextos["titulo"]) ?></h2>
    <p class="moduloPizarra01__nota artReserva01__entradilla"><?= e(sprintf($reservaTextos["entradilla"], $bitacora["personas_max"])) ?></p>
    <form
        class="artReserva01__form"
        action="<?= e(app_url("/app/reserva")) ?>"
        method="post"
        novalidate
        data-art-reserva01
        data-tramos="<?= e(json_encode($bitacora["tramos"])) ?>"
        data-antelacion="<?= (int) $bitacora["antelacion_dias"] ?>"
        data-telefono="<?= e($bitacora["telefono"]) ?>"
        data-telefono-href="<?= e($bitacora["telefono_href"]) ?>"
    >
        <div class="artReserva01__campo">
            <label for="reserva-personas-<?= e($lang) ?>"><?= e($reservaTextos["personas"]) ?></label>
            <select id="reserva-personas-<?= e($lang) ?>" name="personas">
                <?php for ($p = 1; $p <= $bitacora["personas_max"]; $p++): ?>
                    <option value="<?= $p ?>" <?= $p === 2 ? "selected" : "" ?>>
                        <?= e(sprintf($p === 1 ? $reservaTextos["persona"] : $reservaTextos["personas_n"], $p)) ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="artReserva01__campo">
            <label for="reserva-dia-<?= e($lang) ?>"><?= e($reservaTextos["dia"]) ?></label>
            <input
                id="reserva-dia-<?= e($lang) ?>"
                name="dia"
                type="date"
                min="<?= e($reservaPrimerDia) ?>"
                required
                aria-describedby="reserva-dia-error-<?= e($lang) ?>"
            />
            <p class="artReserva01__error" id="reserva-dia-error-<?= e($lang) ?>"></p>
        </div>
        <fieldset class="artReserva01__campo artReserva01__campo--entero">
            <legend><?= e($reservaTextos["hora"]) ?></legend>
            <div class="artReserva01__horas">
                <?php foreach ($bitacora["horas_reserva"] as $h => $horaReserva): ?>
                    <input type="radio" name="hora" id="reserva-hora-<?= e($lang) ?>-<?= $h ?>" value="<?= e($horaReserva) ?>" />
                    <label for="reserva-hora-<?= e($lang) ?>-<?= $h ?>"><?= e($horaReserva) ?></label>
                <?php endforeach; ?>
            </div>
            <p class="artReserva01__error" data-error-hora aria-live="polite"></p>
        </fieldset>
        <div class="artReserva01__campo">
            <label for="reserva-nombre-<?= e($lang) ?>"><?= e($reservaTextos["nombre"]) ?></label>
            <input
                id="reserva-nombre-<?= e($lang) ?>"
                name="nombre"
                type="text"
                autocomplete="name"
                required
                minlength="2"
                maxlength="40"
                placeholder="<?= e($reservaTextos["nombre_ph"]) ?>"
                aria-describedby="reserva-nombre-error-<?= e($lang) ?>"
            />
            <p class="artReserva01__error" id="reserva-nombre-error-<?= e($lang) ?>"></p>
        </div>
        <div class="artReserva01__campo">
            <label for="reserva-telefono-<?= e($lang) ?>"><?= e($reservaTextos["telefono"]) ?></label>
            <input
                id="reserva-telefono-<?= e($lang) ?>"
                name="telefono"
                type="tel"
                autocomplete="tel"
                inputmode="tel"
                required
                placeholder="612 345 678"
                pattern="[0-9 +]{9,15}"
                aria-describedby="reserva-telefono-error-<?= e($lang) ?>"
            />
            <p class="artReserva01__error" id="reserva-telefono-error-<?= e($lang) ?>"></p>
        </div>
        <input type="hidden" name="lang" value="<?= e($lang) ?>" />
        <div class="artReserva01__campo artReserva01__campo--entero">
            <button class="boton boton--cuerda" type="submit"><?= e($reservaTextos["enviar"]) ?></button>
            <p class="artReserva01__nota">
                <?= e($reservaTextos["nota"]) ?>
                <?= e($reservaTextos["hoy"]) ?>
                <a href="<?= e($bitacora["telefono_href"]) ?>"><?= e($bitacora["telefono"]) ?></a>.
            </p>
            <p class="artReserva01__nota artReserva01__privacidad">
                <?= e($reservaTextos["privacidad"]) ?>
                <a href="<?= url($reservaTextos["privacidad_url"]) ?>#finalidad" title="<?= e($reservaTextos["privacidad_enlace"]) ?>"><?= e($reservaTextos["privacidad_enlace"]) ?></a>.
            </p>
        </div>
        <p class="moduloAviso01" role="status" tabindex="-1" hidden></p>
    </form>
</section>
