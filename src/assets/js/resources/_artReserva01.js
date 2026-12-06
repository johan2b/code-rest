// Formulario de reserva
// - Validación con mensajes en el idioma de la vista.
// - No deja elegir días antes de la antelación mínima (data-antelacion, en días;
//   1 = desde mañana) ni días cerrados, y desactiva las horas fuera del horario
//   (última mesa una hora antes del cierre) o que ya han pasado hoy.
// - Envía con fetch al action (POST /app/reserva) y muestra la respuesta JSON
//   { mensaje, fallo, param3 }. Si el envío falla, ofrece el teléfono.
// Los tramos de apertura llegan en data-tramos desde App/includes/datos/bitacora.php.

import { aMinutos, leerTramos } from "./_moduloHorario01.js";

const TEXTOS = {
    es: {
        valueMissing: "Este campo es obligatorio.",
        typeMismatch: "Revisa el formato.",
        patternMismatch: "Escribe un teléfono válido (solo números).",
        tooShort: "Es demasiado corto.",
        diaCerrado: "Ese día cerramos. Elige otro, por favor.",
        diaPasado: (dias) =>
            dias > 0
                ? `Las reservas desde la web se hacen con al menos ${dias === 1 ? "un día" : `${dias} días`} de antelación. Para antes, llámanos.`
                : "Elige un día a partir de hoy.",
        elegirHora: "Elige una hora.",
        enviando: "Enviando…",
        fallo: (tel, href) => `No hemos podido enviar la reserva. Llámanos al <a href="${href}">${tel}</a>.`,
    },
    eu: {
        valueMissing: "Eremu hau derrigorrezkoa da.",
        typeMismatch: "Berrikusi formatua.",
        patternMismatch: "Idatzi baliozko telefono bat (zenbakiak bakarrik).",
        tooShort: "Laburregia da.",
        diaCerrado: "Egun horretan itxita gaude. Aukeratu beste bat, mesedez.",
        diaPasado: (dias) =>
            dias > 0
                ? `Webgunetik gutxienez ${dias === 1 ? "egun bateko" : `${dias} eguneko`} aurrerapenarekin erreserbatu behar da. Lehenago bada, deitu iezaguzu.`
                : "Aukeratu gaurtik aurrerako egun bat.",
        elegirHora: "Aukeratu ordu bat.",
        enviando: "Bidaltzen…",
        fallo: (tel, href) => `Ezin izan dugu erreserba bidali. Deitu <a href="${href}">${tel}</a> zenbakira.`,
    },
};

const VALIDACIONES = ["valueMissing", "typeMismatch", "patternMismatch", "tooShort"];

const aISO = (d) =>
    `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;

export function artReserva01(root = document) {
    const t = TEXTOS[document.documentElement.lang === "eu" ? "eu" : "es"];

    root.querySelectorAll("[data-art-reserva01]").forEach((form) => {
        if (form.dataset.artReserva01Ready) return;
        form.dataset.artReserva01Ready = "true";

        const tramos = leerTramos(form);
        const antelacion = Math.max(0, Number.parseInt(form.dataset.antelacion ?? "0", 10) || 0);
        const campoDia = form.querySelector('input[name="dia"]');
        const radios = [...form.querySelectorAll('input[name="hora"]')];
        const errorHora = form.querySelector("[data-error-hora]");
        const aviso = form.querySelector(".moduloAviso01");
        const boton = form.querySelector('[type="submit"]');
        const campos = [...form.querySelectorAll("input:not([type='radio']):not([type='hidden']), select")];
        const telefono = form.dataset.telefono ?? "";
        const telefonoHref = form.dataset.telefonoHref ?? "";

        function validarCampo(campo) {
            const salida = campo.closest(".artReserva01__campo")?.querySelector(".artReserva01__error");
            let mensaje = "";
            if (!campo.validity.valid) {
                const motivo = VALIDACIONES.find((clave) => campo.validity[clave]);
                mensaje = campo.validity.customError ? campo.validationMessage : (t[motivo] ?? campo.validationMessage);
            }
            campo.setAttribute("aria-invalid", mensaje ? "true" : "false");
            if (salida) salida.textContent = mensaje;
            return !mensaje;
        }

        function actualizarHoras() {
            const valor = campoDia?.value ?? "";
            const fecha = valor ? new Date(`${valor}T00:00`) : null;
            const ahora = new Date();
            const esHoy = valor === aISO(ahora);
            const delDia = fecha ? (tramos[fecha.getDay()] ?? []) : [];

            radios.forEach((radio) => {
                const minutos = aMinutos(radio.value);
                // Última mesa una hora antes de cerrar.
                const dentro = delDia.some(([a, c]) => minutos >= aMinutos(a) && minutos <= aMinutos(c) - 60);
                const pasada = esHoy && minutos <= ahora.getHours() * 60 + ahora.getMinutes() + 30;
                radio.disabled = !!fecha && (!dentro || pasada);
                if (radio.disabled && radio.checked) radio.checked = false;
            });
        }

        if (campoDia) {
            const primerDia = new Date();
            primerDia.setDate(primerDia.getDate() + antelacion);
            campoDia.min = aISO(primerDia);
            campoDia.addEventListener("change", () => {
                const fecha = campoDia.value ? new Date(`${campoDia.value}T00:00`) : null;
                if (fecha && campoDia.value < campoDia.min) {
                    campoDia.setCustomValidity(t.diaPasado(antelacion));
                } else if (fecha && (tramos[fecha.getDay()] ?? []).length === 0) {
                    campoDia.setCustomValidity(t.diaCerrado);
                } else {
                    campoDia.setCustomValidity("");
                }
                validarCampo(campoDia);
                actualizarHoras();
            });
        }

        radios.forEach((radio) =>
            radio.addEventListener("change", () => {
                if (errorHora) errorHora.textContent = "";
            }),
        );

        campos.forEach((campo) => {
            campo.addEventListener("blur", () => {
                if (campo.value) validarCampo(campo);
            });
            campo.addEventListener("input", () => {
                if (campo.getAttribute("aria-invalid") === "true") validarCampo(campo);
            });
        });

        function mostrarAviso(html, esHtml = false) {
            if (!aviso) return;
            if (esHtml) aviso.innerHTML = html;
            else aviso.textContent = html;
            aviso.hidden = false;
        }

        form.addEventListener("submit", async (evento) => {
            evento.preventDefault();
            let valido = campos.map(validarCampo).every(Boolean);

            const elegida = radios.some((r) => r.checked);
            if (errorHora) errorHora.textContent = elegida ? "" : t.elegirHora;
            valido = valido && elegida;

            if (!valido) {
                form.querySelector('[aria-invalid="true"], input[name="hora"]:not(:disabled)')?.focus();
                return;
            }

            const textoBoton = boton.textContent;
            boton.disabled = true;
            boton.textContent = t.enviando;

            try {
                const respuesta = await fetch(form.action, {
                    method: "POST",
                    body: new FormData(form),
                    headers: { Accept: "application/json" },
                });
                const datos = await respuesta.json();
                if (datos.fallo === true && datos.param3 !== "envio") {
                    // Error de validación del servidor: mensaje concreto.
                    mostrarAviso(datos.mensaje);
                } else if (!respuesta.ok || datos.fallo === true) {
                    throw new Error(datos.mensaje);
                } else {
                    mostrarAviso(datos.mensaje);
                    form.reset();
                    actualizarHoras();
                }
            } catch {
                mostrarAviso(t.fallo(telefono, telefonoHref), true);
            } finally {
                boton.disabled = false;
                boton.textContent = textoBoton;
                aviso?.focus();
            }
        });

        actualizarHoras();
    });
}
