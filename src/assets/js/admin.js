// Panel /admin/menu: añadir y quitar platos y avisar si se sale sin guardar.
// Sin JavaScript el formulario sigue funcionando: trae filas vacías y un plato
// se quita borrando sus dos nombres. No importa _global.js: la vista no tiene nav.
import "../scss/admin.scss";

const form = document.querySelector("[data-admin-menu]");

if (form) {
    let siguiente = 1000; // índice libre para filas nuevas (PHP solo necesita que no se repita)
    let cambios = false;

    const renumerar = (grupo) => {
        const titulo = grupo.querySelector("legend").textContent.replace(" (opcional)", "");
        grupo.querySelectorAll("[data-admin-plato]").forEach((fila, n) => {
            fila.querySelector("input").setAttribute("aria-label", `${titulo} ${n + 1}`);
        });
    };

    const prepararFila = (fila, grupo) => {
        const quitar = fila.querySelector("[data-admin-quitar]");
        quitar.hidden = false;
        quitar.addEventListener("click", () => {
            const lista = fila.parentElement;
            const siguienteFoco = fila.nextElementSibling ?? fila.previousElementSibling;
            if (lista.children.length > 1) {
                fila.remove();
            } else {
                fila.querySelector("input").value = "";
            }
            cambios = true;
            renumerar(grupo);
            (siguienteFoco?.querySelector("input") ?? grupo.querySelector("[data-admin-anadir]")).focus();
        });
    };

    form.querySelectorAll("[data-admin-grupo]").forEach((grupo) => {
        const lista = grupo.querySelector("[data-admin-platos]");
        const anadir = grupo.querySelector("[data-admin-anadir]");
        const prefijo = grupo.dataset.adminGrupo;

        lista.querySelectorAll("[data-admin-plato]").forEach((fila) => prepararFila(fila, grupo));

        anadir.hidden = false;
        anadir.addEventListener("click", () => {
            const fila = lista.lastElementChild.cloneNode(true);
            const indice = siguiente++;
            const input = fila.querySelector("input");
            input.value = "";
            input.name = `${prefijo}[${indice}]`;
            lista.append(fila);
            prepararFila(fila, grupo);
            renumerar(grupo);
            fila.querySelector("input").focus();
        });
    });

    form.addEventListener("input", () => (cambios = true));
    form.addEventListener("submit", () => (cambios = false));
    window.addEventListener("beforeunload", (evento) => {
        if (cambios) evento.preventDefault();
    });
}
