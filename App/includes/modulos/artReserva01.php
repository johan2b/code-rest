<?php
// artReserva01: formulario de reserva. POST a /app/reserva (App/app/reserva.php).
// Requiere $lang ("es" | "eu"). Horas, máximo de personas y tramos de apertura
// salen de App/includes/datos/bitacora.php, igual que en el controlador.
$bitacora = require app_path("includes/datos/bitacora.php");
$reservaTextos = [
    "es" => [
        "titulo" => "Reserva una mesa",
        "personas" => "Personas",
        "persona" => "%d persona",
        "personas_n" => "%d personas",
        "mas" => "Para más de %d, llámanos.",
        "dia" => "Día",
        "hora" => "Hora",
        "nombre" => "Nombre",
        "nombre_ph" => "Tu nombre",
        "telefono" => "Teléfono",
        "enviar" => "Reservar mesa",
        "nota" => "Te llamaremos para confirmar la reserva.",
    ],
    "eu" => [
        "titulo" => "Erreserbatu mahai bat",
        "personas" => "Pertsonak",
        "persona" => "Pertsona %d",
        "personas_n" => "%d pertsona",
        "mas" => "%d baino gehiago bazarete, deitu iezaguzu.",
        "dia" => "Eguna",
        "hora" => "Ordua",
        "nombre" => "Izena",
        "nombre_ph" => "Zure izena",
        "telefono" => "Telefonoa",
        "enviar" => "Erreserbatu mahaia",
        "nota" => "Deituko dizugu erreserba berresteko.",
    ],
][$lang];
?>
<section class="artReserva01" id="reservar" aria-labelledby="reserva-titulo-<?= e($lang) ?>">
    <h2 class="artReserva01__titulo" id="reserva-titulo-<?= e($lang) ?>"><?= e($reservaTextos["titulo"]) ?></h2>
    <form
        class="artReserva01__form"
        action="<?= e(app_url("/app/reserva")) ?>"
        method="post"
        novalidate
        data-art-reserva01
        data-tramos="<?= e(json_encode($bitacora["tramos"])) ?>"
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
            <p class="nota"><?= e(sprintf($reservaTextos["mas"], $bitacora["personas_max"])) ?></p>
        </div>
        <div class="artReserva01__campo">
            <label for="reserva-dia-<?= e($lang) ?>"><?= e($reservaTextos["dia"]) ?></label>
            <input
                id="reserva-dia-<?= e($lang) ?>"
                name="dia"
                type="date"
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
            <button class="boton" type="submit"><?= e($reservaTextos["enviar"]) ?></button>
            <p class="nota"><?= e($reservaTextos["nota"]) ?></p>
        </div>
        <p class="moduloAviso01" role="status" tabindex="-1" hidden></p>
    </form>
</section>
