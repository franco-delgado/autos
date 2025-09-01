const modelo1 = document.getElementById('modelo1');
const modelo2 = document.getElementById('modelo2');
let description = document.querySelector('.descripcion');

//const carousel = document.querySelector(".carousel");
const salidas = document.querySelectorAll(".salida");

function eliminar(e){
  alert("ID: "+e);
  var id = e;
  $.post('modificar.php',{
    eliminar: "eliminar",
    id: id
  },
  function(date){
    console.log(date);
  });
}

function back(){
  location.href = "../index.html";
}

//NUEVO

let slideWidth = salidas[0].offsetWidth;
let currentSlide = 0;

function nextSlide() {
  currentSlide++;
  if (currentSlide >= salidas.length) {
    currentSlide = 0;
  }
  updateCarousel();
}

function updateCarousel() {
  const offset = -currentSlide * slideWidth;
  carousel.style.transition = "transform 0.6s ease-in-out"; // Transición suave
  carousel.style.transform = `translateX(${offset}px)`;
}

function resetTransition() {
  carousel.style.transition = "none"; // Elimina la transición para el cambio inmediato
  setTimeout(() => {
    updateCarousel();
  }, 0);
}

setInterval(nextSlide, 900); // Cambia de imagen cada 5 segundos
carousel.addEventListener("transitionend", resetTransition);
