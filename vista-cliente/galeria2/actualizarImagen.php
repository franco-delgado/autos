<?php
include "../conexionDB/conexionDB.php";
$id = $_GET["id"];
$baseDatos = "SELECT * FROM autos WHERE id = '$id'";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" type="image/x-icon" href="../../imagenes/aromaslogo.png">
</head>
<body class="bodyactualizar">
<div id="contenedor">
    <form class="modificar" action="editarFoto.php" method="post" enctype="multipart/form-data">
        
        <div class="contenedor-superior">
<?php
// readonly=»readonly»
$result = mysqli_query($conex, $baseDatos);
while($row=mysqli_fetch_assoc($result)){?>
    <input type="hidden" class="contenido-i" value="<?php echo $row['id'];?>" name="id">
            
        </div>
        <div class="contenedor-inferior">
            <input class="imagen" type="file" name="imagen" value= img height="110px" src="data:image/jpeg;base64,<?php echo base64_encode($row['imagen']);?>"><br><br>
<?php } mysqli_free_result($result);?>
            <input type="submit" value="Actualizar" id="enviar" class="submit">
        </div>
    </form>
</div>

    <!--script src="codigo.js"></script-->
</body>
</html>