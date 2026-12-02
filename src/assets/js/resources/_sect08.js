// Menú del día: se ve solo el menú que toca y su fecha.
// - Martes a viernes: menú del día, «Hoy · miércoles 2 dic».
// - Sábado y domingo: menú de fin de semana.
// - Lunes (cerrado): menú del día de mañana, «Mañana · martes 8 dic», con un
//   aviso y el botón «Reservar para mañana».
// PHP ya lo deja elegido con la hora de Donostia; aquí se repite con el reloj
// del visitante y se vuelve a aplicar a medianoche si la página sigue abierta.

const TEXTOS = {
    es: {
        hoy: "Hoy",
        manana: "Mañana",
        dias: ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"],
        meses: ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sept", "oct", "nov", "dic"],
        etiqueta: (prefijo, dia, num, mes) => `${prefijo} · ${dia} ${num} ${mes}`,
        avisoLunes: "Los lunes cerramos. Este es el menú de mañana, martes.",
        reservarManana: "Reservar para mañana",
    },
    eu: {
        hoy: "Gaur",
        manana: "Bihar",
        dias: ["igandea", "astelehena", "asteartea", "asteazkena", "osteguna", "ostirala", "larunbata"],
        meses: ["urt.", "ots.", "mar.", "api.", "mai.", "eka.", "uzt.", "abu.", "ira.", "urr.", "aza.", "abe."],
        etiqueta: (prefijo, dia, num, mes) => `${prefijo} · ${dia}, ${mes} ${num}`,
        avisoLunes: "Astelehenetan itxita gaude. Hau da biharko menua, asteartekoa.",
        reservarManana: "Erreserbatu biharko",
    },
};

const isoLocal = (fecha) =>
    `${fecha.getFullYear()}-${String(fecha.getMonth() + 1).padStart(2, "0")}-${String(fecha.getDate()).padStart(2, "0")}`;

export function sect08(root = document) {
    const t = TEXTOS[document.documentElement.lang === "eu" ? "eu" : "es"];

    root.querySelectorAll("[data-sect08-menus]").forEach((zona) => {
        if (zona.dataset.sect08Ready) return;
        zona.dataset.sect08Ready = "true";

        const diario = zona.querySelector('[data-sect08="diario"]');
        const finde = zona.querySelector('[data-sect08="finde"]');
        const aviso = zona.querySelector("[data-sect08-aviso]");
        const reservar = zona.querySelector("[data-sect08-reservar]");
        if (!diario || !finde) return;
        const textoReservar = reservar?.textContent;

        const aplicar = () => {
            const hoy = new Date();
            const dia = hoy.getDay();
            const esLunes = dia === 1;
            const menu = dia === 0 || dia === 6 ? finde : diario;
            const fecha = new Date(hoy);
            if (esLunes) fecha.setDate(hoy.getDate() + 1);

            diario.hidden = menu !== diario;
            finde.hidden = menu !== finde;

            const tiempo = menu.querySelector("[data-sect08-hoy] time");
            if (tiempo) {
                tiempo.dateTime = isoLocal(fecha);
                tiempo.textContent = t.etiqueta(
                    esLunes ? t.manana : t.hoy,
                    t.dias[fecha.getDay()],
                    fecha.getDate(),
                    t.meses[fecha.getMonth()],
                );
            }

            if (aviso) {
                aviso.textContent = esLunes ? t.avisoLunes : "";
                aviso.hidden = !esLunes;
            }
            if (reservar) reservar.textContent = esLunes ? t.reservarManana : textoReservar;

            // Vuelve a aplicarse justo después de medianoche.
            const manana = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate() + 1, 0, 0, 5);
            setTimeout(aplicar, manana - hoy);
        };

        aplicar();
    });
}
