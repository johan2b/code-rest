<?php
// Listado compartido por el nav y el footer en castellano.
// Cada href coincide con una ruta definida en App/config/config.php.
// El enlace de la página actual recibe is-active y aria-current="page".
$enlaces = [
    ["/es", "Inicio", "Bitácora, restaurante y bar en Donostia"],
    ["/es/carta", "Carta", "Carta de Bitácora: pintxos, raciones, pescados y carnes"],
    ["/es/menu-del-dia", "Menú del día", "Menú del día y menú de fin de semana"],
    ["/es/historia-y-eventos", "Historia y eventos", "Historia de Bitácora y próximos eventos"],
    ["/es/contacto", "Contacto", "Dirección, horario y reservas"],
];
?>
<ul class="enlaces01">
    <?php foreach ($enlaces as [$ruta, $texto, $titulo]): ?>
        <?php $esActual = ($url ?? null) === $ruta; ?>
        <li class="enlaces01__item">
            <a
                class="enlaces01__link<?= $esActual ? " is-active" : "" ?>"
                href="<?= url($ruta) ?>"
                title="<?= e($titulo) ?>"
                <?= $esActual ? 'aria-current="page"' : "" ?>
            >
                <span><?= e($texto) ?></span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
