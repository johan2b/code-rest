// Historia y eventos · línea de tiempo con cuerda.
// Lee los momentos del HTML (fuente única: App/includes/datos/historia.php) y:
// - Marca como futuros los que tienen fecha posterior a hoy («Próximo»).
// - Móvil: añade el separador «Hoy · Próximos eventos».
// - Escritorio (≥ 1024 px): monta tramos de cuatro momentos sobre una cuerda
//   horizontal con los botones Mirar atrás · Hoy · Seguir rumbo. El último
//   tramo termina en el barquero.
// Los textos de las etiquetas llegan en data-* del HTML de cada idioma.

const POR_TRAMO = 4;

const aFecha = (valor) => (/^\d{4}$/.test(valor) ? new Date(Number(valor), 0, 1) : new Date(`${valor}T00:00`));

export function artLineaTiempo01(root = document) {
    root.querySelectorAll("[data-art-linea-tiempo01]").forEach((seccion) => {
        if (seccion.dataset.artLineaTiempo01Ready) return;
        const zona = seccion.querySelector(".artLineaTiempo01__zona");
        const lista = seccion.querySelector(".artLineaTiempo01__lista");
        const nav = seccion.querySelector(".artLineaTiempo01__navegar");
        if (!zona || !lista) return;
        seccion.dataset.artLineaTiempo01Ready = "true";

        const textos = seccion.dataset;
        const hoy = new Date();
        hoy.setHours(0, 0, 0, 0);

        const items = [...lista.querySelectorAll(".artLineaTiempo01__item")];
        items.forEach((item) => {
            const futuro = aFecha(item.dataset.fecha) > hoy;
            item.classList.toggle("artLineaTiempo01__item--futuro", futuro);
            if (futuro) {
                const etiqueta = document.createElement("span");
                etiqueta.className = "artLineaTiempo01__etiqueta";
                etiqueta.textContent = textos.etiquetaProximo;
                item.querySelector(".artLineaTiempo01__fecha")?.append(" ", etiqueta);
            }
        });

        /* ---------- Móvil: separador de hoy ---------- */
        const primerFuturo = items.find((item) => item.classList.contains("artLineaTiempo01__item--futuro"));
        if (primerFuturo) {
            const separador = document.createElement("li");
            separador.className = "artLineaTiempo01__separadorHoy";
            const marca = document.createElement("span");
            marca.className = "artLineaTiempo01__marcaHoy";
            marca.textContent = textos.etiquetaHoy;
            const texto = document.createElement("span");
            texto.className = "rotulo artLineaTiempo01__textoHoy";
            texto.textContent = textos.etiquetaProximos;
            separador.append(marca, texto);
            lista.insertBefore(separador, primerFuturo);
        }

        /* ---------- Escritorio: tramos ---------- */
        const tramos = [];
        for (let i = 0; i < items.length; i += POR_TRAMO) tramos.push(items.slice(i, i + POR_TRAMO));

        let ultimoPasado = -1;
        items.forEach((item, i) => {
            if (!item.classList.contains("artLineaTiempo01__item--futuro")) ultimoPasado = i;
        });
        const tramoHoy = Math.max(0, Math.floor(Math.max(ultimoPasado, 0) / POR_TRAMO));
        let actual = tramoHoy;

        // A partir de aquí el escritorio usa los tramos; sin JS se sigue viendo la lista.
        zona.classList.add("is-tramos");
        if (nav) nav.hidden = false;

        const contenedor = document.createElement("div");
        contenedor.className = "artLineaTiempo01__tramo";
        contenedor.setAttribute("aria-live", "polite");
        zona.append(contenedor);

        const nudo = lista.querySelector(".artLineaTiempo01__nudo");
        const barquero = zona.querySelector(".artLineaTiempo01__barquero");

        function conector(columna) {
            const svgNS = "http://www.w3.org/2000/svg";
            const svg = document.createElementNS(svgNS, "svg");
            svg.setAttribute("class", "artLineaTiempo01__conector");
            svg.setAttribute("viewBox", "0 0 40 96");
            svg.setAttribute("aria-hidden", "true");
            svg.style.gridColumn = columna;
            const linea = document.createElementNS(svgNS, "line");
            linea.setAttribute("x1", "20");
            linea.setAttribute("y1", "0");
            linea.setAttribute("x2", "20");
            linea.setAttribute("y2", "96");
            linea.setAttribute("stroke", "#6f7f97");
            linea.setAttribute("stroke-width", "1.5");
            svg.append(linea);
            if (nudo) {
                const copia = nudo.cloneNode(true);
                copia.removeAttribute("class");
                copia.setAttribute("x", "1");
                copia.setAttribute("y", "29");
                copia.setAttribute("width", "38");
                copia.setAttribute("height", "38");
                svg.append(copia);
            }
            return svg;
        }

        function pintar() {
            const grupo = tramos[actual];
            const esUltimo = actual === tramos.length - 1;
            const conBarquero = esUltimo && grupo.length < POR_TRAMO && barquero;
            contenedor.replaceChildren();

            const cuerda = document.createElement("div");
            cuerda.className = "artLineaTiempo01__tramoCuerda";
            cuerda.setAttribute("aria-hidden", "true");
            if (conBarquero) {
                cuerda.classList.add("corta");
                cuerda.style.gridColumn = `1 / ${grupo.length + 1}`;
            }
            contenedor.append(cuerda);

            grupo.forEach((item, k) => {
                const columna = String(k + 1);
                const textoArriba = k % 2 === 1; // 1.º foto arriba, 2.º texto arriba…
                const momento = item.querySelector(".artLineaTiempo01__momento").cloneNode(true);
                momento.querySelectorAll("[id]").forEach((el) => el.removeAttribute("id"));
                momento.removeAttribute("aria-labelledby");
                const foto = momento.querySelector(":scope > img, :scope > .moduloFotoPendiente01");
                foto?.remove();
                momento.querySelector(".artLineaTiempo01__nudo")?.remove();
                momento.classList.toggle("abajo", !textoArriba);
                momento.style.gridColumn = columna;
                momento.style.animationDelay = `${k * 60}ms`;

                const hueco = document.createElement("div");
                hueco.className = `artLineaTiempo01__fotoTramo${textoArriba ? " abajo" : ""}`;
                hueco.style.gridColumn = columna;
                hueco.style.animationDelay = `${k * 60}ms`;
                if (foto) {
                    foto.style.margin = "0";
                    hueco.append(foto);
                }

                contenedor.append(hueco, momento, conector(columna));
            });

            if (conBarquero) {
                const barco = document.createElement("div");
                barco.className = "artLineaTiempo01__barqueroTramo";
                barco.style.gridColumn = String(grupo.length + 1);
                const imagen = barquero.cloneNode(true);
                imagen.removeAttribute("class");
                imagen.alt = textos.etiquetaBarquero ?? "";
                barco.append(imagen);
                contenedor.append(barco);
            }

            if (nav) {
                nav.querySelector('[data-tiempo="atras"]').disabled = actual === 0;
                nav.querySelector('[data-tiempo="rumbo"]').disabled = esUltimo;
                const botonHoy = nav.querySelector('[data-tiempo="hoy"]');
                const enHoy = actual === tramoHoy;
                botonHoy.textContent = enHoy ? textos.etiquetaHoyBoton : textos.etiquetaVolver;
                botonHoy.setAttribute("aria-pressed", String(enHoy));
            }
        }

        nav?.addEventListener("click", (evento) => {
            const boton = evento.target.closest("[data-tiempo]");
            if (!boton || boton.disabled) return;
            const accion = boton.dataset.tiempo;
            if (accion === "atras") actual = Math.max(0, actual - 1);
            if (accion === "rumbo") actual = Math.min(tramos.length - 1, actual + 1);
            if (accion === "hoy") actual = tramoHoy;
            pintar();
        });

        const escritorio = window.matchMedia("(min-width: 1024px)");
        document.addEventListener("keydown", (evento) => {
            if (!escritorio.matches || evento.target.closest("input, textarea, select")) return;
            if (evento.key === "ArrowLeft" && actual > 0) {
                actual -= 1;
                pintar();
            }
            if (evento.key === "ArrowRight" && actual < tramos.length - 1) {
                actual += 1;
                pintar();
            }
        });

        pintar();
    });
}
