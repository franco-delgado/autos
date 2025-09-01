<?php
include "../../conexionDB/conexionDB.php";
    if(isset($_POST['eliminar'])){
        $id = $_POST['id'];
        $delete = "DELETE FROM descripcion WHERE id ='$id'";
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