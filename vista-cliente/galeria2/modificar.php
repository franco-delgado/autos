<?php
include "../conexionDB/conexionDB.php";

//if para nuevos datos
if(isset($_POST['descripcionnueva'])){
    $descripcionnueva = $_POST['descripcionnueva'];
    $imagennueva = addslashes(file_get_contents($_FILES['imagennueva']['tmp_name']));
    $actualizar = "INSERT INTO autos(imagen, descripcion) VALUES ('$imagennueva','$descripcionnueva')";
        $resultado = $conex->query($actualizar);
        if($resultado){
            echo "<script>alert('LISTO');</script>";
        }else{
            echo "<script>alert('ERROR');</script>";
        }
} /*else {
    echo "No se ha seleccionado una imagen o ha ocurrido un error al subirla.";
}*/

//if para modificar
    if(isset($_POST['modificacion'])){
        $id = $_POST['id'];
        $descripcion = $_POST['descripcion'];
        $actualizar = "UPDATE autos SET descripcion='$descripcion' WHERE id='$id'";
        $resultado = $conex->query($actualizar);
        if($resultado){
            echo $id,"  ",$descripcion;
        }else{
            echo "<script>alert('ERROR');</script>";
        }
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
    setTimeout(() => {
        location='index.php';
    }, 500)
</script>