// Aviso legal y política de privacidad (es/eu).
import "../scss/legal.scss";
import "./resources/_global.js";

// «Configurar cookies» reabre el panel de CookieLad pulsando su botón flotante
// (#liquidGlart-container), que el script inyecta de forma asíncrona. El botón
// queda oculto si CookieLad no se carga (sin COOKIELAD_API_KEY o sin conexión).
const configurarCookies = document.querySelectorAll("[data-cookies-configurar]");

if (configurarCookies.length > 0) {
    const activar = (botonPanel) => {
        configurarCookies.forEach((bloque) => {
            bloque.hidden = false;
            bloque.querySelector("button")?.addEventListener("click", () => botonPanel.click());
        });
    };

    const botonPanel = document.getElementById("liquidGlart-container");

    if (botonPanel) {
        activar(botonPanel);
    } else {
        const observador = new MutationObserver(() => {
            const boton = document.getElementById("liquidGlart-container");
            if (boton) {
                observador.disconnect();
                activar(boton);
            }
        });
        observador.observe(document.body, { childList: true, subtree: true });
        setTimeout(() => observador.disconnect(), 15000);
    }
}
