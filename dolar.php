<?php
//CODIGO BACKEND
$url = "https://open.er-api.com/v6/latest/USD";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);
$rate=$data['rates']['MXN'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dolares = floatval($_POST['dolares']);
    $pesos = $dolares * $rate;
    echo "<h2>" . number_format($dolares, 2) . " Dolares equivalen a " . number_format($pesos, 2) . " Pesos Mexicanos.</h2>";
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Conversor de Dolares a Pesos</title>
     </head>
     <body>
        <h1>Conversor de Dolares a Pesos</h1>
        <form method="post" action="">
            <label for="dolares">Cantidad de Dolares:</label>
            <input type="number" id="dolares" name="dolares" step="0.01" required>
            <button type="submit">Convertir</button>
        </form>
     </body>
</html