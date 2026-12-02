// Historia y eventos · línea de tiempo con cuerda.
// El orden (pasado → HOY → próximos → barquero) ya llega de PHP, así que sin
// JavaScript y en móvil la lista se ve entera en vertical.
// Escritorio (≥ 1024 px, $laptop): la pista se arrastra con GSAP Draggable e
// InertiaPlugin, acotada entre el primer momento y el barquero (no es infinita).
// Botones «Mirar atrás» / «Seguir rumbo» (4 momentos), «Hoy» (centra la marca)
// y flechas ←/→ con la zona enfocada (1 momento).
// gsap.matchMedia() crea el Draggable solo en escritorio y lo destruye al bajar
// de $laptop; con «reducir movimiento» no hay inercia ni animación.
import { gsap } from "gsap";
import { Draggable } from "gsap/Draggable";
import { InertiaPlugin } from "gsap/InertiaPlugin";

gsap.registerPlugin(Draggable, InertiaPlugin);

const MOMENTOS_POR_SALTO = 4;

export function artLineaTiempo02(root = document) {
    root.querySelectorAll("[data-art-linea-tiempo02]").forEach((seccion) => {
        if (seccion.dataset.artLineaTiempo02Ready) return;
        const zona = seccion.querySelector(".artLineaTiempo02__zona");
        const pista = seccion.querySelector(".artLineaTiempo02__pista");
        const nav = seccion.querySelector(".artLineaTiempo02__navegar");
        const ayuda = seccion.querySelector(".artLineaTiempo02__ayuda");
        const marcaHoy = pista?.querySelector(".artLineaTiempo02__hoy");
        if (!zona || !pista) return;
        seccion.dataset.artLineaTiempo02Ready = "true";

        const mm = gsap.matchMedia();

        mm.add(
            { escritorio: "(min-width: 1024px)", reducir: "(prefers-reduced-motion: reduce)" },
            (contexto) => {
                const { escritorio, reducir } = contexto.conditions;
                if (!escritorio) return undefined;

                seccion.classList.add("is-arrastre");
                zona.tabIndex = 0;
                zona.setAttribute("role", "region");
                zona.setAttribute("aria-label", seccion.dataset.etiquetaZona ?? "");
                if (nav) nav.hidden = false;
                if (ayuda) ayuda.hidden = false;

                const bounds = () => ({ minX: Math.min(0, zona.clientWidth - pista.scrollWidth), maxX: 0 });
                const limitar = (x) => gsap.utils.clamp(bounds().minX, 0, x);
                const xActual = () => Number(gsap.getProperty(pista, "x")) || 0;
                const anchoMomento = () => pista.querySelector(".artLineaTiempo02__item")?.offsetWidth ?? 290;
                const xHoy = () =>
                    marcaHoy ? -(marcaHoy.offsetLeft - zona.clientWidth / 2 + marcaHoy.offsetWidth / 2) : 0;

                const botonAtras = nav?.querySelector('[data-tiempo="atras"]');
                const botonRumbo = nav?.querySelector('[data-tiempo="rumbo"]');
                const actualizarBotones = () => {
                    const x = xActual();
                    if (botonAtras) botonAtras.disabled = x >= -1;
                    if (botonRumbo) botonRumbo.disabled = x <= bounds().minX + 1;
                };

                let tocada = false; // el visitante ya ha movido la pista
                const [drag] = Draggable.create(pista, {
                    type: "x",
                    bounds: bounds(),
                    inertia: !reducir, // sigue por inercia al soltar
                    edgeResistance: 0.65, // resistencia al pasar de los extremos
                    dragClickables: false,
                    onPress() {
                        tocada = true;
                        gsap.killTweensOf(pista);
                    },
                    onDrag: actualizarBotones,
                    onThrowUpdate: actualizarBotones,
                    onThrowComplete: actualizarBotones,
                    onDragEnd: actualizarBotones,
                });

                const ir = (x) => {
                    tocada = true;
                    return gsap.to(pista, {
                        x: limitar(x),
                        duration: reducir ? 0 : 0.7,
                        ease: "power3.out",
                        onUpdate: () => {
                            drag.update();
                            actualizarBotones();
                        },
                        onComplete: actualizarBotones,
                    });
                };

                // Al cargar, la marca HOY centrada y sin animación. Se coloca en el
                // siguiente fotograma, fuera del contexto de matchMedia: si este se
                // relanza (p. ej. al cambiar «reducir movimiento»), su reversión no
                // deshace la posición. «activo» evita que actúe una ejecución revertida.
                let activo = true;
                gsap.set(pista, { x: limitar(xHoy()) });
                requestAnimationFrame(() => {
                    if (activo) alRedimensionar();
                });

                const alPulsar = (evento) => {
                    const boton = evento.target.closest("[data-tiempo]");
                    if (!boton || boton.disabled) return;
                    const salto = anchoMomento() * MOMENTOS_POR_SALTO;
                    if (boton.dataset.tiempo === "atras") ir(xActual() + salto);
                    if (boton.dataset.tiempo === "rumbo") ir(xActual() - salto);
                    if (boton.dataset.tiempo === "hoy") ir(xHoy());
                };

                const alTeclear = (evento) => {
                    if (evento.key === "ArrowLeft") {
                        evento.preventDefault();
                        ir(xActual() + anchoMomento());
                    }
                    if (evento.key === "ArrowRight") {
                        evento.preventDefault();
                        ir(xActual() - anchoMomento());
                    }
                };

                // Nuevos límites y posición acotada (applyBounds no recoloca la pista).
                // Mientras no se haya tocado, la marca HOY sigue centrada.
                const alRedimensionar = () => {
                    drag.applyBounds(bounds());
                    gsap.set(pista, { x: tocada ? limitar(xActual()) : limitar(xHoy()) });
                    drag.update();
                    actualizarBotones();
                };

                nav?.addEventListener("click", alPulsar);
                zona.addEventListener("keydown", alTeclear);
                // Ventana, fuentes o fotos que cambian el ancho de la pista o de la
                // zona: se recalculan los límites y la posición.
                const observador = new ResizeObserver(() => {
                    if (activo) alRedimensionar();
                });
                observador.observe(pista);
                observador.observe(zona);

                return () => {
                    activo = false;
                    nav?.removeEventListener("click", alPulsar);
                    zona.removeEventListener("keydown", alTeclear);
                    observador.disconnect();
                    gsap.killTweensOf(pista);
                    drag.kill();
                    gsap.set(pista, { clearProps: "x,transform" });
                    seccion.classList.remove("is-arrastre");
                    zona.removeAttribute("tabindex");
                    zona.removeAttribute("role");
                    zona.removeAttribute("aria-label");
                    if (nav) nav.hidden = true;
                    if (ayuda) ayuda.hidden = true;
                };
            },
        );
    });
}
