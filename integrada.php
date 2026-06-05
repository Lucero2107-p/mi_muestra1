<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluación</title>
</head>
<body>
    <h2>Registro de nota</h2>
    <form method="POST">

Nombre:
<input type="text"  name="Nombre">
<br><br>

Nota: 
<input type="number" name="Nota">
<br><br>

<button>
Evaluar
</button> 
<br> 

</form>
<?php

function estado ($Nota){
    if ($Nota >=11) {
        return "Aprobado";

    }else{
        return "Desaprobado";
    }
}

if ($_POST) {
    $Nota = $_POST["Nota"];
    $Nombre = $_POST["Nombre"];

    echo "<h3> Resultado</h3>";
    echo "Alumno: " . $Nombre;
    echo "<br>";
    echo estado ($Nota);
}




?>
    
</body>
</html>