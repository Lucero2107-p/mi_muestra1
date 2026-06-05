<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Matrícula</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">

    <h1>SISTEMA DE MATRICULA2</h1>
<?php
if (isset($_GET["error"])) {
  echo "<div class='error'>" . htmlspecialchars($_GET["error"]) . "</div>";
}
?>
    <form action="procesar.php" method="POST">
 <label>Código de estudiante: </label>
 <input type="number" name="codigo" required>

 <label>Nombre completo: </label>
 <input type="text" name="nombre" required>

<label for="carrera">Carrera:</label>
<select id="carrera" name="carrera">
    <option value="">Seleccione una carrera</option>
    <option value="ingenieria_sistemas">Ingeniería de Sistemas</option>
    <option value="administracion">Administración</option>
    <option value="contabilidad">Contabilidad</option>
    <option value="derecho">Mecanica Automotriz</option>
</select>

<label for="ciclo">Ciclo:</label>
<select id="ciclo" name="ciclo">
    <option value="">Seleccione un ciclo</option>
    <option value="1">1.er Ciclo</option>
    <option value="2">2.º Ciclo</option>
    <option value="3">3.er Ciclo</option>
    <option value="4">4.º Ciclo</option>
    <option value="5">5.º Ciclo</option>
    <option value="6">6.º Ciclo</option>
    <option value="7">7.º Ciclo</option>
    <option value="8">8.º Ciclo</option>
    <option value="9">9.º Ciclo</option>
    <option value="10">10.º Ciclo</option>
</select>

<label for="turno">Turno:</label>
<select id="turno" name="turno">
    <option value="">Seleccione un Turno</option>
    <option value="mañana">Turno Mañana</option>
    <option value="tarde">Turno Tarde</option>
    <option value="noche">Turno Noche</option>
</select>

<label>Cursos Matriculados: </label>
<div class ="checkbox">
<input type="checkbox" name="cursos[]" value="programacion" >
Programacion
<br>
<input type="checkbox" name="cursos[]" value="basededatos" >
Base de Datos
<br>
<input type="checkbox" name="cursos[]" value="redes" >
Redes
<br>
<input type="checkbox" name="cursos[]" value="diseñoweb" >
Diseño Web
<br>
<input type="checkbox" name="cursos[]" value="matematica" >
Matemática
<br>
<input type="checkbox" name="cursos[]" value="algoritmos" >
Algoritmos
<br>
<button>Calcular costo de matrícula</button>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const codigo = document.querySelector('input[name="codigo"]');

  codigo.addEventListener("input", function () {
    
    this.value = this.value.replace(/[^0-9]/g, '');
  });
});
</script>
</form>
</body>
</html>