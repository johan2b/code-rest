// Tabla de mareas: resalta la fila de hoy y escribe «Abierto ahora · hasta las HH:MM»
// o «Cerrado ahora · abrimos …». Reutiliza la lógica de horario de _moduloHorario01.js.
// El estado (p.moduloMareas01__estado) puede estar dentro del módulo o en un
// antecesor con data-mareas-zona, para colocarlo en otra columna de la sección.
import { estadoApertura, leerTramos, textosHorario } from "./_moduloHorario01.js";

export function moduloMareas01(root = document) {
    root.querySelectorAll(".moduloMareas01").forEach((modulo) => {
        if (modulo.dataset.moduloMareas01Ready) return;
        modulo.dataset.moduloMareas01Ready = "true";

        const hoy = String(new Date().getDay());
        const fila = modulo.querySelector(`.moduloMareas01__fila[data-dia="${hoy}"]`);
        if (fila) {
            fila.classList.add("moduloMareas01__fila--hoy");
            const etiqueta = document.createElement("span");
            etiqueta.className = "moduloMareas01__hoy";
            etiqueta.textContent = textosHorario().hoy;
            fila.querySelector("th")?.append(" ", etiqueta);
        }

        const zona = modulo.closest("[data-mareas-zona]") ?? modulo;
        const { abierto, texto } = estadoApertura(leerTramos(modulo));
        zona.querySelectorAll(".moduloMareas01__estado").forEach((estado) => {
            estado.dataset.abierto = String(abierto);
            estado.textContent = texto;
        });
    });
}
