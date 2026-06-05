<!DOCTYPE html>
<html>
<head>
    <title>Formulario</title>
</head>
<body>

<h2>Registrar formulario</h2>
<form method="POST">

<label>Nombre:</label><br>
<input type="text" name="nombre" required><br>

<label>Edad:</label><br>
<input type="num" name="edad" required><br>

<label>Carrera:</label><br>
<input type="text" name="carrera" required><br>

<br>
<button>
Regristrar
</button>
<br>

<?php

if($_POST){

$nombre = $_POST["nombre"];
$edad = $_POST["edad"];
$carrera = $_POST["carrera"];

echo "Nombre: " . $nombre;
echo"<br>";
echo "Edad: " . $edad;
echo"<br>";
echo "Carrera: " . $carrera;
}

?>
    
</body>
</html>