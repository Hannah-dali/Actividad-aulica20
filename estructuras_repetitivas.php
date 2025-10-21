<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Estructuras repetitivas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Estructuras repetitivas (for - while - do/while)</h1>
    </header>
    <main>
        <?php

        echo "Tabla del 2 con el for";
        echo "<br>";
        for ($f = 2; $f <= 20; $f = $f + 2) {
            echo $f;
            echo "-";
        }
        echo "<br>";
        echo "Tabla del 2 con el while";
        echo "<br>";
        $f = 2;
        while ($f <= 20) {
            echo $f;
            echo "-";
            $f = $f + 2;
        }
        echo "<br>";
        echo "Tabla del 2 con el do/while";
        echo "<br>";
        $f = 2;
        do {
            echo $f;
            echo "-";
            $f = $f + 2;
        } while ($f <= 20);

        ?>
    </main>
</body>
</html>