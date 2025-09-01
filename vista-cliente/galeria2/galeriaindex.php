<?php
include "../conexionDB/conexionDB.php";
$id = $_GET["id"];
$salidaDeDatos = "SELECT * FROM autos WHERE id = '$id'";

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="initial-scale=1, width=device-width">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
    <link rel="stylesheet" href="estilos/style-modificar.css">
</head>
<body class="bodyactualizar">
    <form class="modificar" action="editar.php" method="post" enctype="multipart/form-data">
<?php
$result = mysqli_query($conex, $salidaDeDatos);
while($row=mysqli_fetch_assoc($result)){?>
        <input type="text" class="nombre" name="nombre" placeholder="<?php echo $row['nombre'];?>"/>
        <div class="contSuperior">
            <input type="hidden" class="contenido-i" value="<?php echo $row['id'];?>" name="id">
            <img class="imagen-muestra" src="data:image/jpeg;base64,<?php echo base64_encode($row['imagen']);?>"/>
            <textarea class="textoIngresado" name="descripcion"><?php echo $row['descripcion'];?></textarea>
        </div>
<?php } mysqli_free_result($result);?>
        <div class="contInferior">
            <input type="submit" value="Actualizar" id="enviar" class="submit">
<?php
    $result = mysqli_query($conex, $salidaDeDatos);
    while($row=mysqli_fetch_assoc($result)){
?>
            <button type="submit" onclick="eliminar(<?php echo $row['id'];?>)" id="eliminar" class="submit" name="eliminar">Eliminar</button>
        </div>
        <?php    } mysqli_free_result($result);?>
    </form>
    <script src="codigo.js"></script>
</body>
</html>