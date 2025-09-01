<?php
include "../../conexionDB/conexionDB.php";
    if(ISSET($_POST['id'])){
        $id = $_POST['id'];
        $marcaModelo = $_POST['marcaModelo'];
        $clase = $_POST['clase'];
        $valor = $_POST['valor'];
        $actualizar = "UPDATE descripcion SET `marca-modelo`='$marcaModelo', `clase`='$clase', `valor`='$valor' WHERE `id`='$id'";
        $con = $conex->query($actualizar);
        
    }


    if(ISSET($_POST['claseNuevo'])){
        $modelo = $_POST['modelo'];
        $claseNuevo = $_POST['claseNuevo'];
        $valorNuevo = $_POST['valorNuevo'];
        $actualiza = "INSERT INTO descripcion(`marca-modelo`, `clase`, `valor`) VALUES ('$modelo', '$claseNuevo', '$valorNuevo')";
        $sin = $conex->query($actualiza);
        
    }else{
        echo "Error nuevo";
    }


?>
<script>
    setTimeout(() => {
        location='../index.php';
    }, 100);
</script>