// Horario: marca la fila de hoy y escribe si el local está abierto ahora.
// Los tramos llegan desde PHP en data-tramos (App/includes/datos/bitacora.php),
// así el horario se edita en un solo sitio.

const TEXTOS = {
    es: {
        hoy: "HOY",
        abierto: (cierre) => `Abierto ahora · hasta las ${cierre}`,
        cerrado: "Cerrado ahora",
        proximo: (cuando, hora) => `Cerrado ahora · abrimos ${cuando} a las ${hora}`,
        hoyCuando: "hoy",
        mananaCuando: "mañana",
        dias: ["el domingo", "el lunes", "el martes", "el miércoles", "el jueves", "el viernes", "el sábado"],
    },
    eu: {
        hoy: "GAUR",
        abierto: (cierre) => `Orain irekita · ${cierre}ak arte`,
        cerrado: "Orain itxita",
        proximo: (cuando, hora) => `Orain itxita · ${cuando} irekiko dugu, ${hora}ean`,
        hoyCuando: "gaur",
        mananaCuando: "bihar",
        dias: ["igandean", "astelehenean", "asteartean", "asteazkenean", "ostegunean", "ostiralean", "larunbatean"],
    },
};

export const textosHorario = () => TEXTOS[document.documentElement.lang === "eu" ? "eu" : "es"];

export const aMinutos = (hora) => {
    const [h, m] = hora.split(":").map(Number);
    return h * 60 + m;
};

export function leerTramos(elemento) {
    try {
        return JSON.parse(elemento.dataset.tramos ?? "{}");
    } catch {
        return {};
    }
}

export function estadoApertura(tramos, ahora = new Date()) {
    const t = textosHorario();
    const dia = ahora.getDay();
    const minutos = ahora.getHours() * 60 + ahora.getMinutes();
    const deHoy = tramos[dia] ?? [];
    const abierto = deHoy.find(([a, c]) => minutos >= aMinutos(a) && minutos < aMinutos(c));

    if (abierto) {
        const cierre = abierto[1] === "24:00" ? "00:00" : abierto[1];
        return { abierto: true, texto: t.abierto(cierre) };
    }

    // Busca la próxima apertura en los próximos siete días.
    for (let i = 0; i < 8; i += 1) {
        const d = (dia + i) % 7;
        const proximo = (tramos[d] ?? []).find(([a]) => i > 0 || aMinutos(a) > minutos);
        if (proximo) {
            const cuando = i === 0 ? t.hoyCuando : i === 1 ? t.mananaCuando : t.dias[d];
            return { abierto: false, texto: t.proximo(cuando, proximo[0]) };
        }
    }

    return { abierto: false, texto: t.cerrado };
}

export function moduloHorario01(root = document) {
    root.querySelectorAll(".moduloHorario01").forEach((modulo) => {
        if (modulo.dataset.moduloHorario01Ready) return;
        modulo.dataset.moduloHorario01Ready = "true";

        const hoy = String(new Date().getDay());
        modulo.querySelectorAll("tr[data-dias]").forEach((fila) => {
            if (!fila.dataset.dias.split(",").includes(hoy)) return;
            fila.classList.add("moduloHorario01__fila--hoy");
            const etiqueta = document.createElement("span");
            etiqueta.className = "moduloHorario01__hoy";
            etiqueta.textContent = textosHorario().hoy;
            fila.querySelector("th")?.append(etiqueta);
        });

        const estado = modulo.querySelector(".moduloHorario01__estado");
        if (estado) {
            const { abierto, texto } = estadoApertura(leerTramos(modulo));
            estado.dataset.abierto = String(abierto);
            estado.textContent = texto;
        }
    });
}
