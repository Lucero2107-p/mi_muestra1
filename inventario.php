<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario</title>
</head>
<body>
    <h2>Sistema de Inventario de Productos</h2>
    <form method="POST">

Nombre Producto: 
<input type="text" name="producto">
<br><br>

Stock: 
<input type="number" name="stock">
<br><br>

Ventas:
<input type="number" name="ventas">
<br><br>

<button>
Verificar Stock
</button>
<br>

</form>

<?php

function estado ($ventas, $stock){
    if ($ventas > $stock){
        return "No hay suficiente stock";

    }else{
        $restante = $stock - $ventas;
        return "Stock restante: " . $restante;
    }
}

if ($_POST){
    $producto = $_POST["producto"];
    $stock = $_POST["stock"];
    $ventas = $_POST["ventas"];

    echo "Producto: " . $producto;
    echo "<br>";
    echo "Stock: " . $stock;
    echo "<br>";
    echo "Ventas: " . $ventas;
    echo "<br>";
    echo estado ($ventas, $stock);
}

?> 
</body>
</html>

<!DOCTYPE html>
<html lang="es0">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POO EN PHP</title>
</head>
<body>
    <h2>Ejemplo de Programación Orientada a Objetos</h2>


<?php
class Estudiante {
  public  $nombre;
  public $carrera;


  public function mostrarDatos() {
        echo "Nombre: " . $this->nombre . "<br>";
        echo "Carrera: " . $this->carrera;
    }
}

$alumno = new Estudiante();

$alumno->nombre = "Carlos";
$alumno->carrera = "Ingenieria de Sistemas";

echo $alumno->mostrarDatos();


?>
    
</body>
</html>