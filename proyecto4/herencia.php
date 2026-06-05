<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Herencia</title>

<style>
/* ===== BASE ===== */
body{
    font-family: 'Segoe UI', Tahoma, sans-serif;
    margin:0;
    padding:40px;
    display:flex;
    justify-content:center;
    background: linear-gradient(135deg, #ffe4ec, #fff0f6);
    color:#333;
}

/* CONTENEDOR */
.contenedor{
    width: 750px;
}

/* TITULO */
h2{
    text-align:center;
    font-size:32px;
    margin-bottom:30px;
    color:#d63384;
}

/* ===== CARD BASE ===== */
.card{
    background: #ffffff;
    border-radius:20px;
    padding:22px;
    margin-bottom:25px;
    box-shadow: 0 10px 25px rgba(214,51,132,0.15);
    border:1px solid #ffd6e7;
    transition: transform 0.35s ease, box-shadow 0.35s ease;
}

/* ZOOM SUAVE */
.card:hover{
    transform: scale(1.04);
    box-shadow: 0 18px 40px rgba(214,51,132,0.25);
}

/* TITULO CARD */
.titulo-card{
    font-size:22px;
    font-weight:600;
    text-align:center;
    margin-bottom:15px;
    color:#c2185b;
}

/* INFO */
.info{
    display:flex;
    justify-content:space-between;
    padding:12px 14px;
    border-radius:12px;
    margin:10px 0;
    background: #fff5f9;
    border:1px solid #ffd6e7;
    font-weight:500;
}

/* ETIQUETA */
.etiqueta{
    color:#a61e4d;
    font-weight:400;
}

/* ===== ESTUDIANTE ===== */
.estudiante{
    border-left:6px solid #ff85a2;
}

/* ===== HERMANA ===== */
.hermana{
    border-left:6px solid #f7a8c4;
}

</style>
</head>

<body>

<div class="contenedor">

<h2> HERENCIA EN PHP </h2>

<?php

class Persona {
    public $nombre;

    public function saludar () {
        return "Hola, soy ".$this->nombre;
    }
}

class Estudiante extends Persona {
    public $carrera;

    public function estudiar(){
        return "Estoy estudiando ".$this->carrera;
    }
}

class Hermana extends Persona {
    public $edad;

    public function jugar() {
        return "Tengo " . $this->edad . " años y me gusta hacer deporte";
    }
}

/* ESTUDIANTE */
$alumno = new Estudiante();
$alumno->nombre = "Milagros";
$alumno->carrera = "Administración de Empresas";

echo "<div class='card estudiante'>";
echo "<div class='titulo-card'>👩‍🎓 Estudiante</div>";
echo "<div class='info'><span class='etiqueta'>Nombre:</span> ".$alumno->nombre."</div>";
echo "<div class='info'><span class='etiqueta'>Mensaje:</span> ".$alumno->saludar()."</div>";
echo "<div class='info'><span class='etiqueta'>Carrera:</span> ".$alumno->estudiar()."</div>";
echo "</div>";

/* HERMANA */
$hermana = new Hermana();
$hermana->nombre = "Deysi";
$hermana->edad = "12";

echo "<div class='card hermana'>";
echo "<div class='titulo-card'>👧 Hermana</div>";
echo "<div class='info'><span class='etiqueta'>Nombre:</span> ".$hermana->nombre."</div>";
echo "<div class='info'><span class='etiqueta'>Mensaje:</span> ".$hermana->saludar()."</div>";
echo "<div class='info'><span class='etiqueta'>Actividad:</span> ".$hermana->jugar()."</div>";
echo "</div>";

?>

</div>

</body>
</html>