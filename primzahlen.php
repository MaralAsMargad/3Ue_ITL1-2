<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primzahlberechnung</title>
</head>

<body>
    <h1>Primzahlberechnung</h1>

    <form action="/primzahlen.php" method="get">
        <label for="primzahl">Zahl eingeben:</label>
        <input type="number" id="primzahl" name="primzahl" required>
        <input type="submit" value="Prüfen"> <br>
        <label><b>(Alle Primzahlen bis zur eingegebenen Zahl werden unten ausgegeben)</b></label>
    </form>

    <?php

    function isPrim($verify)
    {
        if ($verify < 2)
            return false;

        // Prüft auf alle möglichen Teiler von 2 bis zur Quadratwurzel der Zahl
        for ($i = 2; $i <= sqrt($verify); $i++) {
            // % ist der Restoperator (Modulo)
            if ($verify % $i == 0) {
                return false;
            }
        }
        return true;
    }

    if (isset($_GET["primzahl"])) {
        $primzahl = $_GET["primzahl"];

        echo "<div style='font-size:20px; line-height:1.6;'>";

        // Ausgabe aller Primzahlen bis zur eingegebenen Zahl
        for ($i = 1; $i <= $primzahl; $i++) {
            if (isPrim($i)) {
                echo "$i<br>";
            }
        }
        echo "</div>";
    }
    ?>

    <h1>Natürliche Logarithmus Berechnung</h1>

    <form action="/primzahlen.php" method="get">
        <label for="logzahl">Zahl eingeben:</label>
        <input type="number" id="logzahl" name="logzahl" required>
        <input type="submit" value="Prüfen"> 
    </form>

    <?php

    if (isset($_GET["logzahl"])) {
        $logzahl = $_GET["logzahl"];

        echo "<div style='font-size:20px; line-height:1.6;'>";

        for ($i = 1; $i <= $logzahl; $i++) {

            // natürlicher Logarithmus ln(i)
            $logwert = log($i);
    
            // stellt sicher, dass es nicht negativ wird
            $anzahlSterne = max(0, (int) round($logwert));

            // Sternstring: wenn 0 Sterne, wird statt leer evtl. ein leerer Platz angezeigt
            $sterne = $anzahlSterne > 0 ? str_repeat("*", $anzahlSterne) : "";

            echo htmlspecialchars($i) . " -> " . htmlspecialchars($sterne) . "<br>";
        }
        echo "</div>";
    }
    ?>

</body>
</html>