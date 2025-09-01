<?php
$destino = 'delgadofranco992@gmail.com';
if (isset($_POST['register'])){
    if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['tel']) && !empty($_POST['consulta'])){
        $name = $_POST['name'];
		$email = $_POST['email'];
		$tel = $_POST['tel'];
		$consulta = $_POST['consulta'];
        $mensaje = "Nombre: " . $name . "\r\n" . "Email: " . $email . "\r\n" . "Tel: " . $tel;
        $header = "from: noreplay@example.com";
        mail($destino,$mensaje,$consulta,$header);
        if (mail){
            echo "<script>alert('correo enviado exitosamente')</script>";
            echo "<script> setTimeout(\"location.hreft='index.php'\",1000)</script>";
        }
    }
}

?>