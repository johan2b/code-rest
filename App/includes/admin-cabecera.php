<?php
// Cabecera común del panel. Requiere $adminPagina (ruta de ADMIN_PAGINAS) y $autenticado;
// $adminTitulo (opcional) sustituye al nombre de la página en el H1.
?>
<header class="adminMenu__cabecera">
    <div class="adminMenu__ancho">
        <p class="adminMenu__marca">[Nombre] · administración</p>
        <h1><?= e($adminTitulo ?? ADMIN_PAGINAS[$adminPagina]) ?></h1>
        <?php if ($autenticado): ?>
            <nav class="adminMenu__nav" aria-label="Secciones del panel">
                <?php foreach (ADMIN_PAGINAS as $ruta => $nombre): ?>
                    <a href="<?= url($ruta) ?>"<?= $ruta === $adminPagina ? ' aria-current="page"' : "" ?>><?= e($nombre) ?></a>
                <?php endforeach; ?>
            </nav>
            <form action="<?= e(app_url("/app/admin-salir")) ?>" method="post">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>" />
                <input type="hidden" name="volver" value="<?= e($adminPagina) ?>" />
                <button class="boton boton--contornoClaro" type="submit">Salir</button>
            </form>
        <?php endif; ?>
    </div>
</header>
