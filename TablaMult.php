<!DOCTYPE html>
<html>
<head>
    <title>Tabla de Multiplicar</title>
</head>
<body>
    <h2>Tabla de Multiplicar</h2>
    <form method="POST">

Número: 
<input type="number" name="numero">

<button>Generar
</button>
<br>

<?php

if($_POST){

$numero = (int) $_POST["numero"];

for($i=1; $i<=12; $i++){

echo $numero . " x " . $i . 
" = " . ($numero * $i);

echo "<br>";
}
}




?>

</body>
</html>