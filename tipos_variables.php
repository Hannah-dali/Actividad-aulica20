<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tipos de variables - String</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>DULCERIA</h1>
        <p>Tipos de variables - Variables de tipo string</p>
    </header>
 <?php
$cantidaddegomitas = 15;
$Tipodegomitas = "Moritas";
$GramosporGomita = 5.5;
$haygomitas = true;

echo "Cantidad de gomitas: " . $cantidaddegomitas . "<br>";
echo "Tipo de gomitas: " . $Tipodegomitas . "<br>";
echo "Gramos por gomita: " . $GramosporGomita . "<br>";
echo "¿Hay gomitas? " . ($haygomitas ? "Sí" : "No") . "<br>";

?>

</body>
</html>