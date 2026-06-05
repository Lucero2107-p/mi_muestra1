<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ficha de Matrícula</title>
  <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="container">

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $codigo = trim($_POST["codigo"]);
  $nombre = trim($_POST["nombre"]);
  $carrera = $_POST["carrera"];
  $ciclo = $_POST["ciclo"];
  $turno = $_POST["turno"];

 
  if (empty($codigo) || empty($nombre) || empty($carrera) || empty($ciclo) || empty($turno)) {
    echo "<div class='error'>Todos los campos son obligatorios.</div>";
    echo "<a href='index.php' class='volver'>Volver</a>";
    exit;
  }

 $error = "";

if (!isset($_POST["cursos"])) {
  $error = "Debe seleccionar mínimo 3 cursos.";
} else {
  $cursos = $_POST["cursos"];
  $cantidadCursos = count($cursos);

  if ($cantidadCursos < 3) {
    $error = "Debe seleccionar mínimo 3 cursos.";
  }
}

if ($error != "") {
  header("Location: index.php?error=" . urlencode($error));
  exit;
}

  
  $costoCurso = 150;
  $subtotal = $cantidadCursos * $costoCurso;


  $descuento = 0;
  if ($cantidadCursos > 5) {
    $descuento = $subtotal * 0.10;
  }

  
  $recargo = 0;
  if ($turno == "noche") {
    $recargo = $subtotal * 0.05;
  }

  $total = $subtotal - $descuento + $recargo;
?>

<h1>Ficha de Matrícula</h1>

<div class="ficha">

  <p><strong>Código del estudiante:</strong> <?= $codigo ?></p>
  <p><strong>Nombre:</strong> <?= $nombre ?></p>
  <p><strong>Carrera:</strong> <?= $carrera ?></p>
  <p><strong>Ciclo:</strong> <?= $ciclo ?></p>
  <p><strong>Turno:</strong> <?= $turno ?></p>

  <p><strong>Cursos seleccionados:</strong></p>
  <ul>
    <?php foreach ($cursos as $curso): ?>
      <li><?= $curso ?></li>
    <?php endforeach; ?>
  </ul>

  <p><strong>Cantidad de cursos:</strong> <?= $cantidadCursos ?></p>
  <p><strong>Subtotal:</strong> S/ <?= number_format($subtotal, 2) ?></p>
  <p><strong>Descuento:</strong> S/ <?= number_format($descuento, 2) ?></p>
  <p><strong>Recargo:</strong> S/ <?= number_format($recargo, 2) ?></p>

  <h2>Total a pagar: S/ <?= number_format($total, 2) ?></h2>

</div>

<a href="index.php" class="volver">Nueva matrícula</a>

<?php } ?>

</div>

</body>
</html>