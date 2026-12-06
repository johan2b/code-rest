<?php

return [
    "langs" => ["es", "eu"],
    "lang_default" => env("LANG_DEFAULT", "es"),
    "global_routes" => [
        "/showroom" => ["view" => "showroom.php", "resources" => "src/assets/js/showroom.js"],
        // Panel privado (contraseña en ADMIN_PASSWORD_HASH): reservas recibidas y menú del día.
        "/admin" => ["view" => "admin.php", "resources" => "src/assets/js/admin.js"],
        "/admin/reservas" => ["view" => "admin-reservas.php", "resources" => "src/assets/js/admin.js"],
        "/admin/menu" => ["view" => "admin-menu.php", "resources" => "src/assets/js/admin.js"],
    ],
    "post_routes" => [
        "/app/artForm02" => "app/artForm02.php",
        "/app/reserva" => "app/reserva.php",
        "/app/admin-entrar" => "app/admin-entrar.php",
        "/app/admin-menu" => "app/admin-menu.php",
        "/app/admin-salir" => "app/admin-salir.php",
        "/app/admin-reserva" => "app/admin-reserva.php",
    ],
    // Las rutas equivalentes es/eu ocupan la misma posición: el selector de idioma
    // (ruta_homologa) busca la equivalencia por posición, no por nombre.
    "routes" => [
        "es" => [
            "/es" => ["view" => "inicio.php", "resources" => "src/assets/js/inicio.js"],
            "/es/carta" => ["view" => "carta.php", "resources" => "src/assets/js/carta.js"],
            "/es/menu-del-dia" => ["view" => "menu-del-dia.php", "resources" => "src/assets/js/menu-del-dia.js"],
            "/es/historia-y-eventos" => ["view" => "historia.php", "resources" => "src/assets/js/historia.js"],
            "/es/contacto" => ["view" => "contacto.php", "resources" => "src/assets/js/contacto.js"],
            "/es/aviso-legal" => ["view" => "aviso-legal.php", "resources" => "src/assets/js/legal.js"],
            "/es/politica-privacidad" => ["view" => "politica-privacidad.php", "resources" => "src/assets/js/legal.js"],
            "/es/cookies" => ["view" => "cookies.php", "resources" => "src/assets/js/legal.js"],
            "/es/404" => ["view" => "404.php", "resources" => "src/assets/js/404.js"],
        ],
        "eu" => [
            "/eu" => ["view" => "inicio.php", "resources" => "src/assets/js/inicio.js"],
            "/eu/karta" => ["view" => "carta.php", "resources" => "src/assets/js/carta.js"],
            "/eu/eguneko-menua" => ["view" => "menu-del-dia.php", "resources" => "src/assets/js/menu-del-dia.js"],
            "/eu/historia-eta-ekitaldiak" => ["view" => "historia.php", "resources" => "src/assets/js/historia.js"],
            "/eu/harremanetarako" => ["view" => "contacto.php", "resources" => "src/assets/js/contacto.js"],
            "/eu/lege-oharra" => ["view" => "aviso-legal.php", "resources" => "src/assets/js/legal.js"],
            "/eu/pribatutasun-politika" => ["view" => "politica-privacidad.php", "resources" => "src/assets/js/legal.js"],
            "/eu/cookieak" => ["view" => "cookies.php", "resources" => "src/assets/js/legal.js"],
            "/eu/404" => ["view" => "404.php", "resources" => "src/assets/js/404.js"],
        ],
    ],
];
