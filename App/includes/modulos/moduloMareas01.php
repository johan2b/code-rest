<?php
// moduloMareas01: «tabla de mareas», el horario dibujado como barras sobre un
// eje 12:00 → 00:00, una fila por día. Requiere $lang ("es" | "eu").
// Datos: "tramos" de App/includes/datos/bitacora.php (viajan al JS en data-tramos).
// Las barras son decorativas; el dato accesible es el texto de la hora.
// El estado «Abierto ahora» es un p.moduloMareas01__estado que la vista coloca
// dentro del módulo o de un antecesor con data-mareas-zona (_moduloMareas01.js).
require_once app_path("includes/fechas.php");
$bitacora = require app_path("includes/datos/bitacora.php");
$mareasTextos = [
    "es" => ["caption" => "Horario de apertura por día", "cerrado" => "Cerrado"],
    "eu" => ["caption" => "Irekiera-ordutegia egunez egun", "cerrado" => "Itxita"],
][$lang];
$mareasDias = bitacora_dias($lang);
$mareasEje = ["12:00", "15:00", "18:00", "21:00", "00:00"];

// «12:30» → 12.5. El eje va de 12 a 24 horas.
$mareasHoras = static function (string $hora): float {
    [$h, $m] = array_map("intval", explode(":", $hora));

    return $h + $m / 60;
};
$mareasPorcentaje = static fn(float $valor): string => rtrim(rtrim(number_format($valor, 3, ".", ""), "0"), ".") . "%";
?>
<div class="moduloMareas01" data-tramos="<?= e(json_encode($bitacora["tramos"])) ?>">
    <div class="moduloMareas01__eje" aria-hidden="true">
        <span></span>
        <span class="moduloMareas01__ejeHoras">
            <?php foreach ($mareasEje as $marca): ?>
                <span><?= e($marca) ?></span>
            <?php endforeach; ?>
        </span>
    </div>
    <table class="moduloMareas01__tabla">
        <caption class="solo-lectores"><?= e($mareasTextos["caption"]) ?></caption>
        <tbody>
            <?php foreach ([1, 2, 3, 4, 5, 6, 0] as $diaSemana): ?>
                <?php
                $tramosDia = $bitacora["tramos"][$diaSemana] ?? [];
                $textoHoras = implode(
                    ", ",
                    array_map(
                        static fn($tramo) => bitacora_hora_visible($tramo[0]) . " – " . bitacora_hora_visible($tramo[1]),
                        $tramosDia,
                    ),
                );
                $finUltimo = $tramosDia === [] ? 0 : ($mareasHoras(end($tramosDia)[1]) - 12) / 12 * 100;
                ?>
                <tr class="moduloMareas01__fila" data-dia="<?= $diaSemana ?>">
                    <th class="moduloMareas01__dia" scope="row"><?= e(mb_convert_case($mareasDias[$diaSemana], MB_CASE_TITLE)) ?></th>
                    <td class="moduloMareas01__celda">
                        <span class="moduloMareas01__pista">
                            <?php foreach ($tramosDia as [$abre, $cierra]): ?>
                                <span
                                    class="moduloMareas01__barra"
                                    style="--inicio: <?= $mareasPorcentaje(($mareasHoras($abre) - 12) / 12 * 100) ?>; --ancho: <?= $mareasPorcentaje(($mareasHoras($cierra) - $mareasHoras($abre)) / 12 * 100) ?>"
                                    aria-hidden="true"
                                ></span>
                            <?php endforeach; ?>
                            <?php if ($tramosDia === []): ?>
                                <span class="moduloMareas01__horas moduloMareas01__horas--cerrado"><?= e($mareasTextos["cerrado"]) ?></span>
                            <?php else: ?>
                                <span class="moduloMareas01__horas" style="--fin: <?= $mareasPorcentaje($finUltimo) ?>"><?= e($textoHoras) ?></span>
                            <?php endif; ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
