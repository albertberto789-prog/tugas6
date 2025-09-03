<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74b9ff, #a29bfe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .calc-container {
            background: #fff;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
            text-align: center;
            width: 300px;
        }
        .calc-container h2 {
            margin-bottom: 15px;
            color: #2d3436;
        }
        input[type="text"] {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            text-align: center;
            font-size: 16px;
        }
        label {
            margin: 0 5px;
            font-weight: bold;
            color: #2d3436;
        }
        input[type="radio"] {
            margin-right: 10px;
        }
        input[type="submit"] {
            margin-top: 15px;
            padding: 10px 20px;
            background: #0984e3;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: #74b9ff;
        }
        .hasil {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
            color: #d63031;
        }
    </style>
</head>
<body>
    <div class="calc-container">
        <h2>Kalkulator</h2>
        <form method="GET">
            <input type="text" required name="angka1" placeholder="Angka pertama"><br>
            <input type="text" required name="angka2" placeholder="Angka kedua"><br>
            <label>+</label>
            <input type="radio" value="+" name="op">
            <label>-</label>
            <input type="radio" value="-" name="op">
            <label>*</label>
            <input type="radio" value="*" name="op">
            <label>/</label>
            <input type="radio" value="/" name="op"><br>
            <input type="submit" value="Hitung">
        </form>

        <?php
        if(isset($_GET['angka1']) && isset($_GET['angka2']) && isset($_GET['op'])){
            $op = $_GET['op'];
            $hasil = 0;
            switch ($op) {
                case "+":
                    $hasil = $_GET['angka1'] + $_GET['angka2'];
                    break;
                case "-":
                    $hasil = $_GET['angka1'] - $_GET['angka2'];
                    break;
                case "*":
                    $hasil = $_GET['angka1'] * $_GET['angka2'];
                    break;
                case "/":
                    if($_GET['angka2'] != 0){
                        $hasil = $_GET['angka1'] / $_GET['angka2'];
                    } else {
                        $hasil = "Tidak bisa dibagi 0!";
                    }
                    break;
            }
            echo "<div class='hasil'>Hasil: $hasil</div>";
        }
        ?>
    </div>
</body>
</html>
