// Menú del día: muestra solo el menú que toca según el día.
// - Martes a viernes: menú del día.
// - Sábado y domingo: menú de fin de semana.
// - Lunes (cerrado): menú de mañana, martes, con un aviso.
// Sin JS se ve el menú del día (el de fin de semana lleva hidden en el HTML).

const TEXTOS = {
    es: {
        hoy: "Hoy",
        manana: "Mañana",
        dias: ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"],
        meses: ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sept", "oct", "nov", "dic"],
        fecha: (prefijo, dia, num, mes) => `${prefijo}, ${dia} ${num} ${mes}`,
        avisoLunes: "Los lunes cerramos. Este es el menú de mañana, martes.",
        reservarManana: "Reservar para mañana",
    },
    eu: {
        hoy: "Gaur",
        manana: "Bihar",
        dias: ["igandea", "astelehena", "asteartea", "asteazkena", "osteguna", "ostirala", "larunbata"],
        meses: ["urt.", "ots.", "mar.", "api.", "mai.", "eka.", "uzt.", "abu.", "ira.", "urr.", "aza.", "abe."],
        fecha: (prefijo, dia, num, mes) => `${prefijo}, ${dia}, ${mes} ${num}`,
        avisoLunes: "Astelehenetan itxita gaude. Hau da biharko menua, asteartekoa.",
        reservarManana: "Erreserbatu biharko",
    },
};

export function sect06(root = document) {
    const t = TEXTOS[document.documentElement.lang === "eu" ? "eu" : "es"];

    root.querySelectorAll("[data-sect06-menus]").forEach((zona) => {
        if (zona.dataset.sect06Ready) return;
        zona.dataset.sect06Ready = "true";

        const diario = zona.querySelector('[data-sect06="diario"]');
        const finde = zona.querySelector('[data-sect06="finde"]');
        const aviso = zona.querySelector("[data-sect06-aviso]");
        const reservar = zona.querySelector("[data-sect06-reservar]");
        if (!diario || !finde) return;

        const mostrar = (menu, fecha, prefijo) => {
            diario.hidden = menu !== diario;
            finde.hidden = menu !== finde;
            const destino = menu.querySelector("[data-sect06-fecha]");
            if (destino) {
                destino.textContent = t.fecha(
                    prefijo,
                    t.dias[fecha.getDay()],
                    fecha.getDate(),
                    t.meses[fecha.getMonth()],
                );
            }
        };

        const hoy = new Date();
        const dia = hoy.getDay();

        if (dia === 0 || dia === 6) {
            mostrar(finde, hoy, t.hoy);
        } else if (dia === 1) {
            const manana = new Date(hoy);
            manana.setDate(hoy.getDate() + 1);
            mostrar(diario, manana, t.manana);
            if (aviso) {
                aviso.textContent = t.avisoLunes;
                aviso.hidden = false;
            }
            if (reservar) reservar.textContent = t.reservarManana;
        } else {
            mostrar(diario, hoy, t.hoy);
        }
    });
}
