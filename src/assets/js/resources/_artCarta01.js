// Carta
// - Móvil/tableta: índice fijo que resalta la sección visible y que también se
//   arrastra con el ratón (con el dedo ya se desplaza de forma nativa).
// - Escritorio (≥ 1200 px, $desktop): libro de dos páginas que se pasan con
//   animación. Las páginas se montan copiando las secciones de la lista, así
//   que platos y precios solo se editan en App/includes/datos/carta.php.
//   Portada, contraportada y guarda salen de <template> del HTML (por idioma).

// Qué secciones van en cada pliego del libro (ids de App/includes/datos/carta.php).
const PLIEGOS = [
    { clave: "portada", izq: null, der: "portada" },
    { izq: ["pintxos"], der: ["raciones"], n: [1, 2] },
    { izq: ["tostas", "para-compartir"], der: ["ensaladas", "risotto"], n: [3, 4] },
    { izq: ["pescados", "carnes"], der: ["combinados"], n: [5, 6] },
    { izq: ["entre-pan"], der: ["txikis"], n: [7, 8] },
    { izq: ["alergenos"], der: "guarda", n: [9] },
    { clave: "contra", izq: "contra", der: null },
];
const TOTAL_PAGINAS = 9;
const ESPECIALES = ["portada", "contra", "guarda"];

const TEXTOS = {
    es: {
        portada: "Portada",
        portadaDetalle: "Bitácora · restaurante",
        contra: "Contraportada",
        contraDetalle: "Dirección y teléfono",
        pliego: (n) => (n.length === 2 ? `Págs. ${n[0]}–${n[1]}` : `Pág. ${n[0]}`),
        estado: (n) =>
            n.length === 2 ? `Páginas ${n[0]}–${n[1]} de ${TOTAL_PAGINAS}` : `Página ${n[0]} de ${TOTAL_PAGINAS}`,
    },
    eu: {
        portada: "Azala",
        portadaDetalle: "Bitácora · jatetxea",
        contra: "Kontrazala",
        contraDetalle: "Helbidea eta telefonoa",
        pliego: (n) => (n.length === 2 ? `${n[0]}–${n[1]} or.` : `${n[0]}. or.`),
        estado: (n) =>
            n.length === 2 ? `${n[0]}–${n[1]} orrialdeak / ${TOTAL_PAGINAS}` : `${n[0]}. orrialdea / ${TOTAL_PAGINAS}`,
    },
};

// Arrastre con ratón de la barra de secciones (móvil y tableta), con inercia al
// soltar. El táctil usa el desplazamiento nativo. Un arrastre no activa el
// enlace sobre el que se suelta; un clic sin mover sí.
function arrastrarIndice(lista) {
    const sinMovimiento = window.matchMedia("(prefers-reduced-motion: reduce)");
    let gesto = null;
    let arrastrado = false;
    let inercia = 0;

    const parar = () => cancelAnimationFrame(inercia);

    lista.addEventListener("pointerdown", (evento) => {
        if (evento.pointerType !== "mouse" || evento.button !== 0) return;
        parar();
        gesto = { x: evento.clientX, scroll: lista.scrollLeft, muestras: [{ x: evento.clientX, t: performance.now() }] };
        arrastrado = false;
    });

    window.addEventListener("pointermove", (evento) => {
        if (!gesto) return;
        const dx = evento.clientX - gesto.x;
        if (!arrastrado && Math.abs(dx) < 5) return;
        if (!arrastrado) {
            arrastrado = true;
            lista.classList.add("is-arrastrando");
        }
        lista.scrollLeft = gesto.scroll - dx;
        const t = performance.now();
        gesto.muestras.push({ x: evento.clientX, t });
        while (gesto.muestras.length > 2 && t - gesto.muestras[0].t > 100) gesto.muestras.shift();
    });

    window.addEventListener("pointerup", () => {
        if (!gesto) return;
        const { muestras } = gesto;
        gesto = null;
        if (!arrastrado) return;

        const primera = muestras[0];
        const ultima = muestras[muestras.length - 1];
        let velocidad = sinMovimiento.matches ? 0 : ((ultima.x - primera.x) / Math.max(16, ultima.t - primera.t)) * 16;
        const frenar = () => {
            velocidad *= 0.92;
            lista.scrollLeft -= velocidad;
            if (Math.abs(velocidad) > 0.5) inercia = requestAnimationFrame(frenar);
            else lista.classList.remove("is-arrastrando");
        };
        frenar();
    });

    // Tras un arrastre, el clic que lo cierra no navega.
    lista.addEventListener(
        "click",
        (evento) => {
            if (!arrastrado) return;
            evento.preventDefault();
            evento.stopPropagation();
            arrastrado = false;
        },
        true,
    );

    // Evita el arrastre nativo de enlaces del navegador.
    lista.addEventListener("dragstart", (evento) => evento.preventDefault());
}

function iniciarIndiceMovil(carta) {
    const lista = carta.querySelector(".artCarta01__indice ul");
    if (lista) arrastrarIndice(lista);

    const enlaces = [...carta.querySelectorAll(".artCarta01__indice a")];
    if (!enlaces.length || !("IntersectionObserver" in window)) return;
    const porId = new Map(enlaces.map((a) => [a.hash.slice(1), a]));

    const observador = new IntersectionObserver(
        (entradas) => {
            entradas.forEach((entrada) => {
                if (!entrada.isIntersecting) return;
                enlaces.forEach((a) => a.classList.remove("is-active"));
                const activo = porId.get(entrada.target.id);
                if (activo) {
                    activo.classList.add("is-active");
                    // No se recoloca la barra mientras el visitante la está arrastrando.
                    if (!activo.closest(".is-arrastrando")) {
                        activo.scrollIntoView({ block: "nearest", inline: "nearest", behavior: "smooth" });
                    }
                }
            });
        },
        { rootMargin: "-30% 0px -65% 0px" },
    );

    carta.querySelectorAll(".artCarta01__movil .artCarta01__seccion[id]").forEach((s) => observador.observe(s));
}

function iniciarLibro(carta) {
    const t = TEXTOS[document.documentElement.lang === "eu" ? "eu" : "es"];
    const zona = carta.querySelector("[data-libro-zona]");
    const libro = carta.querySelector("[data-libro]");
    const estado = carta.querySelector("[data-libro-estado]");
    const anterior = carta.querySelector("[data-libro-anterior]");
    const siguiente = carta.querySelector("[data-libro-siguiente]");
    const indice = carta.querySelector("[data-libro-indice]");
    if (!zona || !libro || !estado || !anterior || !siguiente || !indice || zona.dataset.listo) return;

    const escritorio = window.matchMedia("(min-width: 1200px)");
    const sinMovimiento = window.matchMedia("(prefers-reduced-motion: reduce)");
    let actual = 0;
    let girando = false;

    const seccion = (id) => carta.querySelector(`.artCarta01__movil [data-seccion="${id}"]`);
    const tituloDe = (id) => seccion(id)?.querySelector("h2")?.textContent.trim() ?? "";

    function copiarSeccion(id) {
        const copia = seccion(id).cloneNode(true);
        copia.removeAttribute("id");
        copia.removeAttribute("aria-labelledby");
        copia.querySelectorAll("[id]").forEach((el) => el.removeAttribute("id"));
        return copia;
    }

    function crearPagina(def, numero) {
        const pagina = document.createElement("div");
        pagina.className = "artCarta01__pagina";

        if (def === null) {
            pagina.classList.add("artCarta01__pagina--vacia");
        } else if (ESPECIALES.includes(def)) {
            pagina.classList.add(`artCarta01__pagina--${def}`);
            const plantilla = carta.querySelector(`template[data-libro-${def}]`);
            if (plantilla) pagina.append(plantilla.content.cloneNode(true));
        } else {
            def.forEach((id) => pagina.append(copiarSeccion(id)));
            if (numero) {
                const n = document.createElement("p");
                n.className = "artCarta01__numero";
                n.textContent = `— ${numero} —`;
                pagina.append(n);
            }
        }
        return pagina;
    }

    const izquierda = (i) => crearPagina(PLIEGOS[i].izq, PLIEGOS[i].n?.[0]);
    const derecha = (i) => crearPagina(PLIEGOS[i].der, PLIEGOS[i].n?.[1]);

    // Reduce la letra de una página hasta que quepa entera.
    function ajustar(pagina) {
        if (pagina.classList.contains("artCarta01__pagina--vacia")) return;
        let tam = 15;
        pagina.style.fontSize = `${tam}px`;
        while (pagina.scrollHeight > pagina.clientHeight + 1 && tam > 11) {
            tam -= 0.5;
            pagina.style.fontSize = `${tam}px`;
        }
    }

    const nombrePliego = (p) => (p.clave ? t[p.clave] : t.pliego(p.n));
    const textoEstado = (i) => (PLIEGOS[i].n ? t.estado(PLIEGOS[i].n) : nombrePliego(PLIEGOS[i]));

    function montar(izq, der) {
        libro.replaceChildren(izq, der);
        libro.classList.toggle(
            "sin-lomo",
            izq.classList.contains("artCarta01__pagina--vacia") || der.classList.contains("artCarta01__pagina--vacia"),
        );
        [izq, der].forEach(ajustar);
    }

    function actualizarControles() {
        estado.textContent = textoEstado(actual);
        anterior.disabled = actual === 0;
        siguiente.disabled = actual === PLIEGOS.length - 1;
        indice.querySelectorAll("button").forEach((b, i) => {
            if (i === actual) b.setAttribute("aria-current", "page");
            else b.removeAttribute("aria-current");
        });
    }

    function mostrar(i) {
        actual = i;
        montar(izquierda(i), derecha(i));
        actualizarControles();
    }

    // Gira una hoja hacia el pliego contiguo. «duracion» (ms) acelera el giro
    // cuando el índice salta varias páginas seguidas.
    function pasar(direccion, duracion = null) {
        const destino = actual + direccion;
        if (girando || destino < 0 || destino >= PLIEGOS.length) return;
        if (sinMovimiento.matches) {
            mostrar(destino);
            return;
        }

        girando = true;
        const adelante = direccion > 0;
        // Debajo: la mitad que no gira ya muestra el destino.
        if (adelante) montar(izquierda(actual), derecha(destino));
        else montar(izquierda(destino), derecha(actual));

        const hoja = document.createElement("div");
        hoja.className = `artCarta01__hoja ${adelante ? "artCarta01__hoja--adelante" : "artCarta01__hoja--atras"}`;
        if (duracion) hoja.style.transitionDuration = `${duracion}ms`;
        const frente = adelante ? derecha(actual) : izquierda(actual);
        const dorso = adelante ? izquierda(destino) : derecha(destino);
        dorso.classList.add("dorso");
        hoja.append(frente, dorso);
        libro.append(hoja);
        [frente, dorso].forEach(ajustar);

        requestAnimationFrame(() => requestAnimationFrame(() => hoja.classList.add("gira")));
        hoja.addEventListener(
            "transitionend",
            () => {
                girando = false;
                mostrar(destino);
                seguirHaciaObjetivo();
            },
            { once: true },
        );
    }

    // Índice: pasa las hojas una a una hasta el pliego elegido, más deprisa si
    // son varias. Si se elige otro pliego a mitad del recorrido, cambia de rumbo.
    // Con «reducir movimiento» salta directamente.
    const DURACION_RAFAGA = 317; // ms por hoja en los saltos del índice
    let objetivo = null;
    let rafaga = false;

    function seguirHaciaObjetivo() {
        if (objetivo === null || objetivo === actual) {
            objetivo = null;
            rafaga = false;
            libro.removeAttribute("aria-busy");
            return;
        }
        pasar(Math.sign(objetivo - actual), rafaga ? DURACION_RAFAGA : null);
    }

    function irA(i) {
        if (sinMovimiento.matches) {
            if (i !== actual) mostrar(i);
            return;
        }
        if (i === actual && !girando) return;
        objetivo = i;
        rafaga = rafaga || Math.abs(i - actual) > 1;
        // Las páginas intermedias no se anuncian una a una.
        if (rafaga) libro.setAttribute("aria-busy", "true");
        if (!girando) seguirHaciaObjetivo();
    }

    zona.dataset.listo = "true";
    zona.hidden = false;

    indice.innerHTML = "";
    PLIEGOS.forEach((p, i) => {
        const detalle = p.clave
            ? t[`${p.clave}Detalle`]
            : [...[].concat(p.izq ?? []), ...[].concat(p.der ?? [])]
                  .filter((id) => !ESPECIALES.includes(id))
                  .map(tituloDe)
                  .join(" · ");
        const li = document.createElement("li");
        const boton = document.createElement("button");
        boton.type = "button";
        boton.dataset.ir = String(i);
        const num = document.createElement("span");
        num.className = "num";
        num.textContent = nombrePliego(p);
        const texto = document.createElement("span");
        texto.textContent = detalle;
        boton.append(num, texto);
        li.append(boton);
        indice.append(li);
    });

    indice.addEventListener("click", (evento) => {
        const boton = evento.target.closest("[data-ir]");
        if (!boton) return;
        irA(Number(boton.dataset.ir));
    });

    anterior.addEventListener("click", () => pasar(-1));
    siguiente.addEventListener("click", () => pasar(1));

    // Pulsar en la hoja: mitad derecha avanza, mitad izquierda retrocede.
    libro.addEventListener("click", (evento) => {
        if (evento.target.closest("a")) return;
        const r = libro.getBoundingClientRect();
        pasar(evento.clientX > r.left + r.width / 2 ? 1 : -1);
    });

    document.addEventListener("keydown", (evento) => {
        if (!escritorio.matches || evento.target.closest("input, textarea, select")) return;
        if (evento.key === "ArrowRight") pasar(1);
        if (evento.key === "ArrowLeft") pasar(-1);
    });

    // Si se entra con un ancla (#pescados), abre el pliego que la contiene.
    const ancla = location.hash.slice(1);
    const desde = PLIEGOS.findIndex((p) => [].concat(p.izq, p.der).includes(ancla));
    mostrar(desde > 0 ? desde : 0);

    window.addEventListener("resize", () => libro.querySelectorAll(".artCarta01__pagina").forEach(ajustar));
    document.fonts?.ready.then(() => libro.querySelectorAll(".artCarta01__pagina").forEach(ajustar));
}

export function artCarta01(root = document) {
    root.querySelectorAll("[data-art-carta01]").forEach((carta) => {
        if (carta.dataset.artCarta01Ready) return;
        carta.dataset.artCarta01Ready = "true";

        iniciarIndiceMovil(carta);

        const escritorio = window.matchMedia("(min-width: 1200px)");
        if (escritorio.matches) iniciarLibro(carta);
        escritorio.addEventListener("change", (evento) => {
            if (evento.matches) iniciarLibro(carta);
        });
    });
}
