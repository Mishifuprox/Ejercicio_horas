<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reloj en el Espejo</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 380px;
            background: white;
            padding: 35px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            animation: aparecer 0.6s ease;
        }

        @keyframes aparecer {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        h2 {
            margin-bottom: 10px;
            color: #333;
        }

        .icon {
            font-size: 50px;
            margin-bottom: 10px;
        }

        input[type=text] {
            width: 85%;
            padding: 12px;
            margin: 15px 0;
            font-size: 18px;
            border-radius: 10px;
            border: 1px solid #ccc;
            text-align: center;
            outline: none;
        }

        input[type=text]:focus {
            border-color: #667eea;
        }

        input[type=submit] {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 30px;
            font-size: 16px;
            transition: 0.3s;
        }

        input[type=submit]:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .resultado {
            margin-top: 20px;
            font-size: 22px;
            color: #120f56ff;
            font-weight: bold;
        }

        .footer {
            margin-top: 15px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="icon">🪞🕒</div>
    <h2>Reloj en el Espejo</h2>
    <p>Ingresa la hora 🪞</p>

    <form method="POST">
        <input type="text" name="hora" placeholder="" required>
        <br>
        <input type="submit" value="Calcular hora real">
    </form>

    <?php
    if ($_POST) {
        $hora = $_POST["hora"];

        list($h, $m) = explode(":", $hora);
        $h = intval($h);
        $m = intval($m);

        $total_espejo = $h * 60 + $m;
        $total_real = 11 * 60 + 60 - $total_espejo;

        if ($total_real < 0) {
            $total_real += 12 * 60;
        }

        $hora_real = intdiv($total_real, 60);
        $min_real = $total_real % 60;

        $hora_real = str_pad($hora_real, 2, "0", STR_PAD_LEFT);
        $min_real = str_pad($min_real, 2, "0", STR_PAD_LEFT);

        echo "<div class='resultado'>";
        echo "Hora real: $hora_real:$min_real";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>