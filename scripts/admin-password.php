<?php
// Genera la línea ADMIN_PASSWORD_HASH para .env a partir de una contraseña.
// Uso: npm run admin:password   (o: php scripts/admin-password.php)
// La contraseña no se guarda en ningún sitio: solo se imprime su hash.

if (PHP_SAPI !== "cli") {
    exit(1);
}

fwrite(STDOUT, "Nueva contraseña del panel (mínimo 10 caracteres): ");
$ocultar = DIRECTORY_SEPARATOR === "/" && posix_isatty_safe();
if ($ocultar) {
    shell_exec("stty -echo");
}
$password = trim((string) fgets(STDIN));
if ($ocultar) {
    shell_exec("stty echo");
    fwrite(STDOUT, PHP_EOL);
}

if (mb_strlen($password) < 10) {
    fwrite(STDERR, "La contraseña debe tener al menos 10 caracteres." . PHP_EOL);
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

fwrite(STDOUT, PHP_EOL . "Copia esta línea en el .env del servidor (con las comillas simples):" . PHP_EOL . PHP_EOL);
fwrite(STDOUT, "ADMIN_PASSWORD_HASH='" . $hash . "'" . PHP_EOL);

function posix_isatty_safe(): bool
{
    return function_exists("posix_isatty") ? posix_isatty(STDIN) : stream_isatty(STDIN);
}
