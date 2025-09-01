<?php
include "../conexionDB/conexionDB.php";
    $nombre = $_POST['nombre'];
    $id = $_POST['id'];
    $descripcion = $_POST['descripcion'];
    
    $actualizar = "UPDATE autos SET nombre='$nombre', descripcion='$descripcion' WHERE id='$id'";
    $resultado = $conex->query($actualizar);
    if($resultado){
        echo "<script>location='index.php';</script>";
    }

//if para eliminar
    if(isset($_POST['eliminar'])){
        $id = $_POST['id'];
        $delete = "DELETE FROM autos WHERE id ='$id'";
        $eliminado = $conex->query($delete);
        if($eliminado){
            echo "<script>alert('eliminado');</script>";
            echo "correct";
        }else{
            echo "<script>alert('ERROR');</script>";
            echo " ERROR";
        }
        echo "no encontrado";
    }


?>
<script>
/*    alert("conect")
    setTimeout(() => {
        location='index.php';
    }, 500);*/
</script>