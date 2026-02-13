<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Conversion Hub</title>
    <style>
        /* ---------- Global Styles ---------- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        /* ---------- Container ---------- */
        .container {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px 40px;
            border-radius: 15px;
            width: 400px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 28px;
            color: #fff;
        }

        h3 {
            margin-top: 20px;
            font-size: 18px;
            color: #f0f0f0;
        }

        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: none;
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            border: none;
            border-radius: 10px;
            background-color: #ff6b6b;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #ff4757;
        }

        p.result {
            background: rgba(0,0,0,0.3);
            padding: 10px;
            border-radius: 8px;
            margin-top: 10px;
            color: #fff;
        }

        /* Responsive */
        @media(max-width: 450px){
            .container {
                width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Conversion Hub</h2>

    <form method="post">

        <h3>Currency Conversion (PHP → USD)</h3>
        <input type="number" name="peso" step="any" placeholder="Enter Peso">

        <h3>Meter → Millimeter</h3>
        <input type="number" name="meter" step="any" placeholder="Enter Meter">

        <h3>Celsius → Fahrenheit</h3>
        <input type="number" name="celsius" step="any" placeholder="Enter Celsius">

        <input type="submit" name="convert" value="Convert">

    </form>

    <?php
    if(isset($_POST['convert'])){

        // Currency Conversion
        $peso = $_POST['peso'];
        $rate = 51; // example rate
        if($peso != ""){
            $dollar = round($peso / $rate, 2);
            echo "<p class='result'>$peso PHP is equivalent to $dollar USD</p>";
        }

        // Meter to Millimeter
        $meter = $_POST['meter'];
        if($meter != ""){
            $millimeter = $meter * 1000;
            echo "<p class='result'>$meter meter is equivalent to $millimeter millimeter</p>";
        }

        // Celsius to Fahrenheit
        $celsius = $_POST['celsius'];
        if($celsius != ""){
            $fahrenheit = round(($celsius * 9/5) + 32, 2);
            echo "<p class='result'>$celsius °C is equivalent to $fahrenheit °F</p>";
        }
    }
    ?>
</div>

</body>
</html>
