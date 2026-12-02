import "../scss/contacto.scss";
import "./resources/_global.js";

import "./resources/_artForm02.js";

import { moduloHorario01 } from "./resources/_moduloHorario01.js";
import { artReserva01 } from "./resources/_artReserva01.js";

document.addEventListener("DOMContentLoaded", () => {
    moduloHorario01();
    artReserva01();
});
