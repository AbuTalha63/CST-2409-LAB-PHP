<?php
// Developer: Usman, Muhammad
$name = "Usman, Muhammad";
$email = "Muhammad.Usman61@login.cuny.edu";
$course = "CST-2409";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $name . " | " . $course ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: .25in .75in .25in .75in;
        }

        h1,
        h2 {
            font-size: 20px;
        }

        ul {
            list-style-type: disc;
            margin-left: 20px;
        }

        div.stock,
        div.stock-expensive,
        div.stock-inexpensive {
            /* color: #2E86C1; */
            text-align: center;
            border: 1px solid #ccc;
            margin-top: 6px;
            width: 1.9in;
            padding: 8px;
            display: inline-block;
            white-space: nowrap;
            vertical-align: top;
        }

        div.stock-expensive {
            color: white;
            background-color: black;
        }

        div.stock-inexpensive {
            color: white;
            background-color: green;
        }

        sup {
            vertical-align: super;
            font-size: smaller;
            font-weight: bolder;
        }

        div.stock>span,
        div.stock-expensive>span,
        stock-inexpensive>span {
            font-weight: bold;
            font-size: 15px;
            display: inline-block;
            padding-right: 4px;
            padding-left: 4px;
        }
        .expensive, .cheap {
            width: 28px;
            height: 28px;
        }
    </style>
</head>

<body>
    <h1 style="text-align: center;">Introduction to options as of <?= date("Y-m-d") ?>
        <br> with the following stocks <br> by: <?= $name ?> | <?= $email ?>
    </h1>

    <?php
    $limit = $_GET['booboo'] ?? 20;
    
    $length = 0;
    $stocks = array();
    $handle = fopen("./data/stocks.csv", "r");
    $count = 0;
    $imageCheap = "./resources/cheap-penny.png";
    $htmlCheap = "<img src='$imageCheap' alt='Penny Stock' title='Penny Stock' class='cheap' />";

    $imageExpensive = "./resources/expensive-moneybag.png";
    $htmlExpensive = "<img src='$imageExpensive' alt='Expensive Stock' title='Expensive Stock' class='expensive' />";

    



    while (($row = fgetcsv($handle)) !== FALSE) {
        if ($count == 0) { //header row skip
            $count++;
            continue;
        }
        /*
            0 = rank
            1 = symbol
            2 = Commpany Name
            9 = Market cap in billions
        */
        
        $rank = $row[0];
        $sup = "<sup>" . ($rank) . "</sup>";
        $currentStockSymbol = $row[1];
        $price = $row[3];
        $sub = "<sub>$price</sub>";
        if ($price > 100) {
            $stockClass = "stock-expensive";
        } else if ($price < 20) {
            $stockClass = "stock-inexpensive";
        } else {
            $stockClass = "stock";
        }

        $displayImage = "";
        $marketCap = $row[9];
        // if ($marketCap >= 100) {
        //     $displayImage = $htmlExpensive;
        // } else {
        //     $displayImage = $htmlCheap;
        // }

        $displayImage = $marketCap > 100 ? $htmlExpensive : $htmlCheap;


        echo "<div class='$stockClass'>$sub<span>$currentStockSymbol</span> $sup $displayImage </div> ";
        $length++;
        if ($length >= $limit) {
            break;
        }
    }
    fclose($handle);
    ?>
    <hr>
    <p>Number of stocks: <?= $length ?></p>

</body>

</html>