<?php
include "../../conexionDB/conexionDB.php";
$nombre = $_GET["marca"];
$salidaDeDescripcion = "SELECT * FROM descripcion WHERE 1";

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="initial-scale=1, width=device-width">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
    <link rel="stylesheet" href="../estilos/style-especificaciones.css">
</head>
<body class="bodyactualizar">
    <h2>Editar ficha tecnica</h2>
<?php
// readonly=»readonly»
$result = mysqli_query($conex, $salidaDeDescripcion);
?> <div class="fichaTecnica"> <?php
while($row=mysqli_fetch_assoc($result)){
        if($nombre == $row['marca-modelo']){ ?>
        <form class="modificar" action="editar-especificaciones.php" method="post" enctype="multipart/form-data">
            <div class="contSuperior">
                <input type="hidden" value="<?php echo $row['id'];?>" name="id">
                <input type="hidden" value="<?php echo $nombre;?>" name="marcaModelo">
                <input class="modificarClase" value="<?php echo $row['clase'];?>" name="clase">
                <input class="modificarTexto" value="<?php echo $row['valor'];?>" name="valor">
                <input class="boton" type="submit" value="Modificar">
                <button class="boton" onclick="eliminar(<?php echo $row['id']; ?>)">Eliminar</buttton>
            </div>
        </form>
<?php }
} mysqli_free_result($result);?>
    </div>
    <form class="crear" action="editar-especificaciones.php" method="post" enctype="multipart/form-data">
        <div class="contInferior">
            <input type="hidden" value="<?php echo $nombre;?>" name="modelo">
            <input class="clase" type="text" name="claseNuevo" placeholder="ingresar nueva clase">
            <input class="textoIngresado" type="text" name="valorNuevo" placeholder="Ingrese la descripción">
        </div>
        <input class="cargar" type="submit" value="Cargar">
    </form>
    <script>
        function eliminar(e){
            alert("ID: "+e);
    var id = e;
    $.post('eliminar.php',{
        eliminar: "eliminar",
        id: id},
        function(date){
            console.log(date);
        });
        }
    </script>
</body>
</html>