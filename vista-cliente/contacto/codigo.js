const movil = document.querySelector(".movil");
const opcion = document.querySelector(".opcion");
const cerrar = document.querySelector(".cerrar");

movil.addEventListener("click", menu);
function menu() {
    let ancho = -30;
    setInterval(frame, 1);
    function frame() {
        if (ancho <= 0) {
            ancho++;
            opcion.style.left = ancho + "vh";
            movil.style.display = "none";
        }
    }
}

cerrar.addEventListener("click", close);
function close() {
    let ancho = 0;
    setInterval(fram, 4);
    function fram() {
        if (ancho >= -30) {
            ancho--;
            opcion.style.left = ancho + "vh";
            movil.style.display = "inline-block";
        }
    }
}