<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Estructura condicional (if)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>GRAN SORTEO DE @BLOOM.DISTRIBUCIONES </h1>
        <p>Estructura condicional (if)</p>
    </header>
    <main>
    <?php
      // Sorteo del 1 al 100
      $num = rand(1, 100);
      echo "<p>El ganador es el número <strong>$num</strong>.</p>";
    ?>
    
    </main>
</body>
</html>