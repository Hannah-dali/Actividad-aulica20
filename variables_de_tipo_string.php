<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Variables de tipo string</title>
    <link rel="stylesheet" href="style.css">
 </head>
<body>
    <header>
        <h1>Anita la artista </h1>
        <p>Ejemplos sencillos de uso de strings en PHP</p>
    </header>

    <main>
  <?php
  $nombre = "Anita";
  $color1 = "Rojo";
  $color2 = "Amarillo";
  $color3 = "Azul";

 echo $nombre .  " necesita comprar pinturas de los siguientes colores: " . $color1 . ", " . $color2 . " y " . $color3 . " para hacer el color marron.";
  ?>
    </main>

</body>
</html>
