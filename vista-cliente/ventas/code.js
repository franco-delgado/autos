function back() {
  location.href = "../index.html"
}
const allMarcas = document.querySelectorAll('.imagenMarca');
const estilo1 = document.querySelector('.marca1')
const estilo2 = document.querySelector('.marca2')
const estilo3 = document.querySelector('.marca3')
const estilo4 = document.querySelector('.marca4')

// Recorre la lista de elementos y agrega el "escuchador de eventos" a cada uno
allMarcas.forEach(function(marca) {
  marca.addEventListener("click", function() {
  location.href = "../galeria2";
  });
});

let marca1= "off";
let marca2= "off";
let marca3= "off";
let marca4= "off";
//CODIGO PARA ESTILIZAR LOS CHECKBOX
document.addEventListener('DOMContentLoaded', (event) => {
  const checkboxes = document.querySelectorAll('.opciones');

  checkboxes.forEach(checkbox => {
    checkbox.addEventListener('change', function() {
      // Si este checkbox está marcado, desmarca todos los demás
      if (this.checked) {
        checkboxes.forEach(otherCheckbox => {
          if (otherCheckbox !== this) {
            otherCheckbox.checked = false;
          }
        });
      }
    });
  });
});

function click1() {
  if(marca1 === "off"){
    allMarcas.forEach(marca => {
      if (marca.classList.contains("marca1")) {
        marca.style.display = 'block';
      } else {
        marca.style.display = 'none';
      }
    });
    marca1 = "on";
    marca2 = "off";
    marca3 = "off";
    marca4 = "off";
  }else{
    allMarcas.forEach(jj => {
      jj.style.display = 'block'
    })
    marca1 = "off";
    marca2 = "off";
    marca3 = "off";
    marca4 = "off";
  }
}

function click2() {
  if(marca2 === "off"){
    allMarcas.forEach(marca => {
      if (marca.classList.contains("marca2")) {
        marca.style.display = 'block';
      } else {
        marca.style.display = 'none';
      }
    });
    marca1 = "off";
    marca2 = "on";
    marca3 = "off";
    marca4 = "off";
  }else{
    allMarcas.forEach(jj => {
      jj.style.display = 'block'
    })
    marca1 = "off";
    marca2 = "off";
    marca3 = "off";
    marca4 = "off";
  }
}

function click3() {
  if(marca3 === "off"){
    allMarcas.forEach(marca => {
      if (marca.classList.contains("marca3")) {
        marca.style.display = 'block';
      } else {
        marca.style.display = 'none';
      }
    });
    marca1 = "off";
    marca2 = "off";
    marca3 = "on";
    marca4 = "off";
  }else{
    allMarcas.forEach(jj => {
      jj.style.display = 'block'
    })
    marca1 = "off";
    marca2 = "off";
    marca3 = "off";
    marca4 = "off";
  }
}

function click4() {
  if(marca4 === "off"){
    allMarcas.forEach(marca => {
      if (marca.classList.contains("marca4")) {
        marca.style.display = 'block';
      } else {
        marca.style.display = 'none';
      }
    });
    marca1 = "off";
    marca2 = "off";
    marca3 = "off";
    marca4 = "on";
  }else{
    allMarcas.forEach(jj => {
      jj.style.display = 'block'
    })
    marca1 = "off";
    marca2 = "off";
    marca3 = "off";
    marca4 = "off";
  }
}

var nombremarca="libre";

function hideAllExcept(selectedMarca) {
  if(nombremarca == "libre"){
    nombremarca = selectedMarca
    allMarcas.forEach(marca => {
      if (marca.classList.contains(selectedMarca)) {
        marca.style.display = 'block';
      } else {
        marca.style.display = 'none';
      }
    });
  }else if(nombremarca !== "libre" || nombremarca !== selectedMarca){
    nombremarca = selectedMarca
      allMarcas.forEach(marca => {
        if (marca.classList.contains(selectedMarca)) {
          marca.style.display = 'block';
        } else {
          marca.style.display = 'none';
        }
      });
  }else{
    nombremarca = "libre"
    allMarcas.forEach(marca => {
      marca.style.display = 'block';
    });
  }
}
