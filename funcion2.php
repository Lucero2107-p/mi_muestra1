<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>¿Aprobado o desaprobado?</h2>

<form method="POST">
Nota: 
<input type="number" name="nota">

<button>Ver</button>

</form>


<?php
//Crear una funcion que indique si un estudiante aprobó.
if($_POST){
$nota = $_POST["nota"];
echo estado($nota);

}
function estado($nota){
    
if($nota >= 11){
    return "Aprobado";
}
else {
    return "Desaprobado";
}

}



?>
    
</body>
</html>