<?php
// Nav-ak eta footer-ak euskaraz partekatzen duten zerrenda.
// href bakoitza App/config/config.php fitxategiko ibilbide batekin bat dator.
// Uneko orriaren estekak is-active eta aria-current="page" jasotzen ditu.
$enlaces = [
    ["/eu", "Hasiera", "[Nombre], taberna Donostian"],
    ["/eu/karta", "Karta", "[Nombre]-ko karta: pintxoak, errazioak, arrainak eta haragiak"],
    ["/eu/eguneko-menua", "Eguneko menua", "Eguneko menua eta asteburuko menua"],
    ["/eu/historia-eta-ekitaldiak", "Historia eta ekitaldiak", "[Nombre]-ren historia eta hurrengo ekitaldiak"],
    ["/eu/harremanetarako", "Harremanetarako", "Helbidea, ordutegia eta erreserbak"],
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
