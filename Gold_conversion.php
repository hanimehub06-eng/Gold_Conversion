<?php

/* GOLD CONVERSION
  BY : BOLAÑOS, ASHLEY
       IGNACIO, KEANE
*/ 

// Initialize variables to avoid undefined errors
$goldweight = 0.0;
$price = 0.0;
$error = "";

  // ===== INPUT VALIDATION =====
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $goldweight = $_POST["goldweight"];
    $price = $_POST["price"];
}

if ($goldweight === "" || $price === "") {
        $error = "Please enter both numbers.";

    } elseif (!is_numeric($goldweight) || !is_numeric($price)) {
        $error = "Please enter a valid numeric values.";

    // Computation Logic
    } else { 
        $ounces = round ($goldweight / 28.3495, 2);
        $kilograms = round ($goldweight / 1000, 2);
        $totalvalue = round($goldweight * $price, 2);
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gold Value Calculator</title>

    <!-- Embedded CSS for simple and clean UI -->
    <style>
        body {
            background-color: #1a1919;
            color: white;
            width: 500px;
            margin: 50px auto;
            text-align: center;
        }

        h1 {
            color: gold;
        }

        form {
            background: #f2f2f2;
            color: black;
            margin-top: 20px;
            padding: 20px;
            border-radius: 12px;
        }

        input {
            width: 90%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
            text-align: center;
        }

        button {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            background: gold;
            border: none;
            border-radius: 20px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #d4af37;
        }

        section {
            margin-top: 15px;
            background: #f2f2f2;
            color: black;
            padding: 15px;
            border-radius: 12px;
        }

        strong.total {
            display: block;
            background: gold;
            padding: 8px;
            border-radius: 20px;
            margin-top: 10px;
        }
    </style>

</head>
<body>

<h1>GOLD VALUE CALCULATOR</h1>
    <p>Gold Measurement and Value Calculation</p>
<hr>

<!-- Calculator Form -->

<form method="POST">
    <input type="text" name = "goldweight" placeholder="Enter gold weight in grams">
    <input type="text" name = "price" placeholder="Enter price per gram">
    <button type="submit">COMPUTE VALUE</button>
</form>

<section>
    <h3>Conversion Results</h3>

        <!--Display error message if exists-->

        <?php if($error != ""){
            echo "Error Found : $error ";

        // Display result if calculation is successful
        } else{
            echo "<p><strong>Gold Weight:</strong> {$goldweight} g</p>";
            echo "<p><strong>Ounces:</strong> {$ounces} oz</p>";
            echo "<p><strong>Kilograms:</strong> {$kilograms} kg</p>";
            echo "<strong class=total> Total Gold Value: ₱" .number_format($totalvalue, 2). "</strong>";
        }
        ?>
</section>

</body>
</html>

