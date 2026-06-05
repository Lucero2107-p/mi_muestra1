<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>polimorfismo</title>
</head>
<body>

<h2>Ejemplo de polimorfismo</h2>

<?php
class Animal {
    public function sonido() {
        return "Hace un sonido";
    }
}

class Perro extends Animal {
    public function sonido () {
        return "Gua Guau";
    }

}

class Gato extends Animal {
    public function sonido () {
        return "Miau";
    }
}

$perro = new Perro ();
$gato = new Gato();

echo "Perro: ". $perro->sonido();
echo "<br>";
echo "Gato: ". $gato->sonido();
?>
    
</body>
</html>