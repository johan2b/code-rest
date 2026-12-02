import "./_nav01.js";
import { nav02 } from "./_nav02.js";

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => nav02());
} else {
    nav02();
}
