<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POO EN PHP</title>
</head>
<body>
    <h2>Ejemplo de Programación Orientada a Objetos</h2>

<?php
class Estudiante {
    public $nombre;
    public $carrera;

public function mostrarDatos(){
    return "Nombre: ".$this->nombre."<br>"."Carrera: ".$this->carrera;
}
}

$alumno = new Estudiante ();

$alumno->nombre = "Lucero";
$alumno->carrera = "Ingenieria de Software";

echo $alumno->mostrarDatos();

?>
    
</body>
</html>