const Divimagen = document.querySelector(".Div");
const menuDesplegable = document.querySelector(".menuDesplegable");
const botonesMenu1 = document.querySelector(".botonesMenu1");
const botonesMenu2 = document.querySelector(".botonesMenu2");
const botonesMenu3 = document.querySelector(".botonesMenu3");
const botonesMenu4 = document.querySelector(".botonesMenu4");
const botonesMenu5 = document.querySelector(".botonesMenu5");


function clickmenu(){
    if(menuDesplegable.style.display != "flex"){
        menuDesplegable.style.display = "flex";
        let id = null;
        let pos = 0;
        clearInterval(id);
        id = setInterval(frame, 5);
        function frame() {
            if (pos == 140) {
                clearInterval(id);
                botonesMenu1.style.display = "block";
                botonesMenu2.style.display = "block";
                botonesMenu3.style.display = "block";
                botonesMenu4.style.display = "block";
                botonesMenu5.style.display = "block";
            }
            else {
                pos++;
                menuDesplegable.style.height = pos + 'px';
            }
        }
    }else{
        let id = null;
        let pos = 140;
        clearInterval(id);
        id = setInterval(frame, 5);
        function frame() {
            if (pos == 0) {
                clearInterval(id);
                menuDesplegable.style.display = "none";
            } else {
                botonesMenu1.style.display = "none";
                botonesMenu2.style.display = "none";
                botonesMenu3.style.display = "none";
                botonesMenu4.style.display = "none";
                botonesMenu5.style.display = "none";
                pos--;
                menuDesplegable.style.height = pos + 'px';
            }
        }
    }
}


function contacto(){
    location.href ="contacto/";
}
function galeria(){
    location.href ="galeria";
}
function segundagaleria(){
    location.href = "galeria2";
}
function autos(){
    location.href = "ventas";
}
function nosotros(){
    location.href = "nosotros";
}
