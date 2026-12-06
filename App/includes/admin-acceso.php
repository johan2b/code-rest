<?php
// Mensajes del panel y, sin sesión, el acceso o el aviso de panel desactivado.
// Requiere $adminPagina, $autenticado, $errores, $ok y $aviso ($erroresTitulo, opcional).
?>
<?php if ($ok): ?>
    <p class="adminMenu__mensaje adminMenu__mensaje--ok" role="status"><?= e($ok) ?></p>
<?php endif; ?>
<?php if ($aviso): ?>
    <p class="adminMenu__mensaje" role="status"><?= e($aviso) ?></p>
<?php endif; ?>
<?php if ($errores !== []): ?>
    <div class="adminMenu__mensaje adminMenu__mensaje--error" role="alert">
        <?php if (!empty($erroresTitulo)): ?>
            <p><strong><?= e($erroresTitulo) ?></strong> Revisa esto:</p>
        <?php endif; ?>
        <?php if (count($errores) === 1 && empty($erroresTitulo)): ?>
            <p><?= e($errores[0]) ?></p>
        <?php else: ?>
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if (!admin_configurado()): ?>
    <section class="adminMenu__tarjeta" aria-labelledby="admin-desactivado">
        <h2 id="admin-desactivado">Panel desactivado</h2>
        <p>
            Falta configurar la contraseña del panel (<code>ADMIN_PASSWORD_HASH</code> en <code>.env</code>). Pide a quien
            mantiene la web que la active; los pasos están en el Readme.
        </p>
    </section>
<?php elseif (!$autenticado): ?>
    <section class="adminMenu__tarjeta adminMenu__acceso" aria-labelledby="admin-entrar">
        <h2 id="admin-entrar">Entrar</h2>
        <form action="<?= e(app_url("/app/admin-entrar")) ?>" method="post">
            <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>" />
            <input type="hidden" name="volver" value="<?= e($adminPagina) ?>" />
            <label for="admin-password">Contraseña</label>
            <input id="admin-password" name="password" type="password" autocomplete="current-password" required autofocus />
            <button class="boton" type="submit">Entrar</button>
        </form>
    </section>
<?php endif; ?>
