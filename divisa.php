<?php

$url = "https://open.er-api.com/v6/latest/USD";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);
$valor=$data['rates']['MXN'];


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cantidad = floatval($_POST['cantidad']);

    $convertido = $cantidad * $valor;

    echo "<h2>Resultado de la conversión:</h2>";

    echo "<p>$" . number_format($cantidad, 2) . " USD son $" . number_format($convertido, 2) . " MXN</p>";

}

?>

<!DOCTYPE html>

<head>

    <meta charset="UTF-8">

    <title>Conversión de moneda</title>
    <style>
    
    @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap');

    body {
        background-color: #fffdf0; 
        background-image: 
            linear-gradient(45deg, #ffffff 25%, transparent 25%, transparent 75%, #ffffff 75%, #ffffff),
            linear-gradient(45deg, #ffffff 25%, transparent 25%, transparent 75%, #ffffff 75%, #ffffff);
        background-size: 60px 60px;
        background-position: 0 0, 30px 30px; 
        font-family: 'Quicksand', sans-serif;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 50px;
        margin: 0;
        color: #5d5d5d;
    }
    h2, p {
        background: white;
        border-radius: 20px;
        padding: 15px 25px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        border: 1px solid #fcf3cf;
        text-align: center;
        max-width: 400px;
    }

    h1 {
        color: #f1c40f;
        font-size: 1.8rem;
        letter-spacing: 2px;
        margin-bottom: 20px;
    }

    form {
        background: #ffffff;
        padding: 30px;
        border-radius: 30px;
        box-shadow: 0 10px 30px rgba(241, 196, 15, 0.15);
        width: 320px;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }
    form::before {
        content: "🌸";
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 1.2rem;
        opacity: 0.6;
    }

    label {
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 0.9rem;
        color: #9b9b9b;
        text-transform: uppercase;
    }

    input[type="number"] {
        background-color: #fffef2;
        border: 2px solid #fef9e7;
        padding: 15px;
        border-radius: 15px;
        font-size: 1rem;
        color: #5d5d5d;
        outline: none;
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }

    input[type="number"]:focus {
        border-color: #f1c40f;
        background-color: #fff;
    }

    button {
        background: #f1c40f; 
        color: white;
        border: none;
        padding: 15px;
        border-radius: 15px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(241, 196, 15, 0.3);
    }

    button:hover {
        background: #d4ac0d;
        transform: translateY(-2px);
    }
    body::after {
        content: "円 • ドル"; 
        position: fixed;
        bottom: 30px;
        font-size: 0.8rem;
        color: #d1d1d1;
        letter-spacing: 5px;
    }
</style>

</head>

<body>

    <h1>TODO BIEN </h1>

    <h2>Tipo de cambio de USD a otras monedas:</h2>

    <form method="post" apache_get_version="">

        <label> Cantidad:</label>

        <input type="number" name="cantidad" required>

        <br>

        <button type="submit">Convertir</button>

</form>
</body>
</html>