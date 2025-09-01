<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, .user-scalable=no,.initial-scale=1.0,.minimum-scale=1.0">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="estilo.css?04022022">
    <link rel="stylesheet" href="normalize.css">
    <link rel="icon" href="icon.jpg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"
        integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous">
    <title>DELGADOWEBS</title>
</head>
<body>
    

    <div class="barraSuperior">
        <div class="titulo">
            <div class="menu" onclick="back()"></div>
            <h1 title="titulo">LA WEB</h1>
        </div>
    </div>

    <script src="base.js?14102022"></script>
    <form method="post">
    	<h2>¡DEJANOS TU MENSAJE!</h2>
        <div class="contInterno">
        	<input type="text" name="name" placeholder="Nombre completo">
        	<input type="email" name="email" placeholder="Email">
            <input type="tel" name="tel" placeholder="N° tel:">
            <textarea type="text-area" name="consulta" placeholder="dejenos su mensaje"></textarea>
        </div>
            <input type="submit" name="register">
    </form>

<?php
include("correo.php");
?>

</body>
</html>