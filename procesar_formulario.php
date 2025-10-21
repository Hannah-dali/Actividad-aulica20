<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Resultado del formulario</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Resultado</h1>
  </header>
  <main>
  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesar envío
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $edad = isset($_POST['edad']) ? intval($_POST['edad']) : null;

    if ($nombre === '' || $edad === null) {
      echo "<p>Faltan datos. <a href=\"procesar_formulario.php\">Volver</a></p>";
    } else {
      $esMayor = $edad >= 18 ? 'sí' : 'no';
      echo "<p>La persona <strong>" . htmlspecialchars($nombre) . "</strong> tiene <strong>" . $edad . "</strong> años.</p>";
      echo "<p>¿Es mayor de edad? <strong>" . $esMayor . "</strong></p>";
    }
  } else {
    // Mostrar formulario
  ?>

  <form action="procesar_formulario.php" method="post">
    <label for="nombre">Nombre:</label><br>
    <input type="text" id="nombre" name="nombre" required><br><br>

    <label for="edad">Edad:</label><br>
    <input type="number" id="edad" name="edad" min="0" required><br><br>

    <button type="submit">Enviar</button>
  </form>

  <?php
  }
  ?>
  </main>
</body>
</html>
