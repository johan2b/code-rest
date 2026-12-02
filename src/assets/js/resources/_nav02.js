// nav02: abre y cierra el panel de navegación (a pantalla completa en móvil).
// Cierra con un enlace, con Escape, al pulsar fuera y al pasar a escritorio.
// Mismo contrato que _nav01.js (is-open + aria-expanded), sin submenús.

// Debe coincidir con $desktop de _config.scss.
const ESCRITORIO = "(min-width: 1200px)";

export function nav02(root = document) {
    root.querySelectorAll("[data-nav02]").forEach((nav) => {
        const toggle = nav.querySelector("[data-nav02-toggle]");
        const panel = nav.querySelector("[data-nav02-menu]");
        if (!toggle || !panel || nav.dataset.nav02Ready) return;
        nav.dataset.nav02Ready = "true";

        const setOpen = (isOpen, devolverFoco = false) => {
            nav.classList.toggle("is-open", isOpen);
            toggle.setAttribute("aria-expanded", String(isOpen));
            toggle.setAttribute(
                "aria-label",
                isOpen ? (toggle.dataset.nav02LabelClose ?? "Cerrar menú") : (toggle.dataset.nav02LabelOpen ?? "Abrir menú"),
            );
            if (!isOpen && devolverFoco) toggle.focus();
        };

        toggle.addEventListener("click", () => setOpen(!nav.classList.contains("is-open")));

        nav.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", () => setOpen(false));
        });

        document.addEventListener("click", (evento) => {
            if (nav.classList.contains("is-open") && !nav.contains(evento.target)) setOpen(false);
        });

        document.addEventListener("keydown", (evento) => {
            if (evento.key === "Escape" && nav.classList.contains("is-open")) setOpen(false, true);
        });

        window.matchMedia(ESCRITORIO).addEventListener("change", (evento) => {
            if (evento.matches) setOpen(false);
        });
    });
}
