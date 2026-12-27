<?php
// Developer: Usman, Muhammad | GitHub: @AbuTalha63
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
    <link rel="stylesheet" href="./resources/css/format.css">
</head>

<?php
$limit = $_GET['limit'] ?? 20;
?>

<body>
    <h1 style="text-align: center;">Introduction to options as of <?= date("Y-m-d") ?>
        <br> with the following stocks <br> by: <?= $name ?> | <?= $email ?>
    </h1>

    <form>
        <label for="stock-input">Number of Stocks to Display: </label>
        <input type="number" id="stock-input" name="limit" value= <?= $limit ?> min="1" max="1000">
        <input type="submit" value="Update">
        <br>
    </form>

    <?php
    $length = 0;
    $stocks = array();
    $handle = fopen("./data/stocks.csv", "r");
    $count = 0;
    $imageCheap = "./resources/images/cheap-penny.png";
    $htmlCheap = "<img src='$imageCheap' alt='Penny Stock' title='Penny Stock' class='cheap' />";

    $imageExpensive = "./resources/images/expensive-moneybag.png";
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