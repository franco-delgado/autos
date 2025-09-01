<?php
include "../conexionDB/conexionDB.php";
    
    $id = $_POST['id'];
    $imagen = addslashes(file_get_contents($_FILES['imagen']['tmp_name']));
    
    $actualizar = "UPDATE autos SET imagen='$imagen' WHERE id='$id'";
    $resultado = $conex->query($actualizar);
    if($resultado){
        echo "<script>location='index.php';</script>";
    }
?>