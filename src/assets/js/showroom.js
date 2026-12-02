import "../scss/showroom.scss";
import "./resources/_global.js";

import "./resources/_artForm02.js";

import artSlider from "./resources/_artSlider.js";

import { artAcordeon01 } from "./resources/_artAcordeon01.js";
import { moduloHorario01 } from "./resources/_moduloHorario01.js";
import { sect06 } from "./resources/_sect06.js";
import { artReserva01 } from "./resources/_artReserva01.js";
import { artCarta01 } from "./resources/_artCarta01.js";
import { artLineaTiempo01 } from "./resources/_artLineaTiempo01.js";

document.addEventListener("DOMContentLoaded", () => {
    artAcordeon01();
    artSlider();
    moduloHorario01();
    sect06();
    artReserva01();
    artCarta01();
    artLineaTiempo01();
});
