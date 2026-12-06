<?php
// Menú del día editable desde /admin/menu.
// Los platos guardados viven en App/storage/menu-del-dia.json (privado, fuera de la
// carpeta pública). Si el archivo no existe o está dañado, se usan los platos de
// App/includes/datos/menu-del-dia-inicial.php.
//
// Formato «compacto» que se guarda y se edita:
// ["diario" => ["precio" => "15,50" | null, "primeros" => ["Plato", ...], ...], "finde" => [...]]
// Los platos se escriben solo en castellano: la vista en euskera los muestra igual
// (con lang="es"); los títulos de los grupos sí se traducen.

const MENU_MAX_PLATOS = 12;
const MENU_MAX_CARACTERES = 120;

// Grupos de cada menú, en el orden en que se muestran.
function menu_grupos(): array
{
    $grupos = [
        "primeros" => ["es" => "Primeros", "eu" => "Lehenengoak"],
        "segundos" => ["es" => "Segundos", "eu" => "Bigarrenak"],
        "postres" => ["es" => "Postres", "eu" => "Postreak"],
        "bebidas" => ["es" => "Bebidas", "eu" => "Edariak"],
    ];

    return [
        "diario" => $grupos,
        "finde" => array_diff_key($grupos, ["bebidas" => true]),
    ];
}

function menu_nombres(): array
{
    return [
        "diario" => "Menú del día · martes a viernes",
        "finde" => "Menú de fin de semana · sábado y domingo",
    ];
}

function menu_archivo(): string
{
    return app_path("storage/menu-del-dia.json");
}

// Menú guardado desde el panel, o null si todavía no se ha guardado ninguno.
function menu_leer(): ?array
{
    $archivo = menu_archivo();

    if (!is_file($archivo)) {
        return null;
    }

    $datos = json_decode((string) file_get_contents($archivo), true);

    if (!is_array($datos) || !isset($datos["diario"], $datos["finde"])) {
        error_log("menu: App/storage/menu-del-dia.json no es válido; se usa el menú inicial.");
        return null;
    }

    return $datos;
}

function menu_actual(): array
{
    return menu_leer() ?? require app_path("includes/datos/menu-del-dia-inicial.php");
}

// Escritura atómica: se escribe un temporal y se renombra, para que una visita
// nunca lea un archivo a medio guardar.
function menu_guardar(array $menu): bool
{
    $carpeta = dirname(menu_archivo());

    if (!is_dir($carpeta) && !mkdir($carpeta, 0775, true)) {
        return false;
    }

    $menu["actualizado"] = date("c");
    $json = json_encode($menu, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $temporal = menu_archivo() . ".tmp";

    if ($json === false || file_put_contents($temporal, $json, LOCK_EX) === false) {
        return false;
    }

    return rename($temporal, menu_archivo());
}

// Convierte el formato compacto en el que usan las vistas (sect06, sect08 e inicio).
function menu_estructura(array $compacto): array
{
    $estructura = [];

    foreach (menu_grupos() as $clave => $grupos) {
        $estructura[$clave] = ["precio" => $compacto[$clave]["precio"] ?? null, "grupos" => []];

        foreach ($grupos as $grupo => $titulos) {
            // Un plato guardado como [es, eu] (formato anterior) se queda con el castellano.
            $platos = array_map(
                static fn($plato) => is_array($plato) ? (string) ($plato[0] ?? "") : (string) $plato,
                $compacto[$clave][$grupo] ?? [],
            );

            if ($platos !== []) {
                $estructura[$clave]["grupos"][] = $titulos + ["platos" => $platos];
            }
        }
    }

    return $estructura;
}

// Lee el formulario del panel. Devuelve [menú compacto, errores].
// Las filas vacías se ignoran.
function menu_desde_formulario(array $post): array
{
    $menu = [];
    $errores = [];
    $nombres = menu_nombres();

    foreach (menu_grupos() as $clave => $grupos) {
        $precio = trim((string) ($post[$clave]["precio"] ?? ""));

        if ($precio === "") {
            $menu[$clave]["precio"] = null;
        } elseif (preg_match('/^\d{1,3}([.,]\d{1,2})?$/', $precio)) {
            // 15 → "15"; 15.5 o 15,5 → "15,50".
            $numero = (float) str_replace(",", ".", $precio);
            $menu[$clave]["precio"] = floor($numero) == $numero ? (string) (int) $numero : number_format($numero, 2, ",", "");
        } else {
            $menu[$clave]["precio"] = $precio;
            $errores[] = "{$nombres[$clave]}: el precio debe ser un número, por ejemplo 15 o 15,50.";
        }

        foreach ($grupos as $grupo => $titulos) {
            $filas = $post[$clave][$grupo] ?? [];
            $platos = [];

            foreach (is_array($filas) ? $filas : [] as $fila) {
                $plato = trim(preg_replace('/\s+/u', " ", (string) (is_array($fila) ? $fila["es"] ?? "" : $fila)));

                if ($plato === "") {
                    continue;
                }

                $platos[] = $plato;

                if (mb_strlen($plato) > MENU_MAX_CARACTERES) {
                    $errores[] = "{$nombres[$clave]} · {$titulos["es"]}: «" . mb_substr($plato, 0, 30) . "…» supera los " . MENU_MAX_CARACTERES . " caracteres.";
                }
            }

            if ($grupo !== "bebidas" && $platos === []) {
                $errores[] = "{$nombres[$clave]}: añade al menos un plato en «{$titulos["es"]}».";
            }

            if (count($platos) > MENU_MAX_PLATOS) {
                $errores[] = "{$nombres[$clave]} · {$titulos["es"]}: como máximo " . MENU_MAX_PLATOS . " platos.";
            }

            $menu[$clave][$grupo] = $platos;
        }
    }

    return [$menu, $errores];
}
