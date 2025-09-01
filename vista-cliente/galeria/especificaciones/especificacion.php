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
    <h2>Ficha Tecnica del <?php echo $nombre;?></h2>
<?php
// readonly=»readonly»
$result = mysqli_query($conex, $salidaDeDescripcion);
?> <table class="fichaTecnica"> <?php
while($row=mysqli_fetch_assoc($result)){
    if($nombre == $row['marca-modelo']){ ?>
        <tr class="contenedor">
            <td class="clase"><?php echo $row['clase'];?></td>
            <td class="texto"><?php echo $row['valor'];?></td>
        </tr>
<?php }
} mysqli_free_result($result);?>
    </table>
</body>
</html>