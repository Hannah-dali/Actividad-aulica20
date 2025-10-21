<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Un programita más útil que Hola Mundo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>¿Es mayor o menor que 50?</h1>
    </header>
<?php
  $num = rand(1, 100);
  echo $num;
  echo "<br>";
  if ($num <= 50) {
    echo "El número es menor o igual a 50.";
  } else {
    echo "El número es mayor a 50.";
  }
  ?>
</body>
</html>