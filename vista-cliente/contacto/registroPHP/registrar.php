<?php

        if (isset($_SESSION['message'])) {
            
            }
        include("registrar.php");
        ?>
LO DE ARRIBA AL INDEX


<?php

include("con_db.php");

if (isset($_POST['register'])) {
	if (strlen($_POST['name']) >= 1 && strlen($_POST['email']) >= 1 && strlen($_POST['tel']) >= 1 && strlen($_POST['consulta']) >= 1) {
		$name = trim($_POST['name']);
		$email = trim($_POST['email']);
		$tel = trim($_POST['tel']);
		$consulta = trim($_POST['consulta']);
		$fechareg = date("d/m/y");
		$consulta = "INSERT INTO datos(nombre, email, telefono, consulta, fecha_reg) VALUES ('$name','$email','$tel','$consulta''$fechareg')";
		$resultado = mysqli_query($conex,$consulta);

	$result = mysqli_query($conex,$consulta);
		if (!$result) {
			die("query filed");
		}

		$_SESSION['message'] = 'tarea guardada';

	header("Location: index.php");

		if ($resultado) {
			?>
			<h3 class="ok">!SU MENSAJE SE ENTREGO CON EXCITO¡</h3>
			<?php
		}else{
			?>
			<h3 class="bad">!UPS HA OCURRIDO UN ERROR¡</h3>
			<?php
		}
	}else{
		?>
		<h3 class="bad">!PORFAOR COMPLETE LOS CAMPOS¡</h3>
		<?php
	}
} 


?>