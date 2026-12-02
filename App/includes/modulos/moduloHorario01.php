<?php
// moduloHorario01: tabla de horario + estado «Abierto ahora».
// Requiere $lang ("es" | "eu"). Los datos salen de App/includes/datos/bitacora.php
// y los tramos viajan al JS en data-tramos.
$bitacora = require app_path("includes/datos/bitacora.php");
$horarioTextos = [
    "es" => ["caption" => "Horario de apertura", "cerrado" => "Cerrado"],
    "eu" => ["caption" => "Irekiera-ordutegia", "cerrado" => "Itxita"],
][$lang];
?>
<div class="moduloHorario01" data-tramos="<?= e(json_encode($bitacora["tramos"])) ?>">
    <table class="moduloHorario01__tabla">
        <caption class="solo-lectores"><?= e($horarioTextos["caption"]) ?></caption>
        <tbody>
            <?php foreach ($bitacora["filas_horario"] as $fila): ?>
                <tr data-dias="<?= e(implode(",", $fila["dias"])) ?>">
                    <th scope="row"><?= e($fila[$lang]) ?></th>
                    <td><?= e($fila["horas"] ?? $horarioTextos["cerrado"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="moduloHorario01__estado" aria-live="polite"></p>
</div>
