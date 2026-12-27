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
    <title><?= $name . " | " . $course?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: .25in .75in .25in .75in;
        }
        h1, h2 {
            font-size: 20px;
        }
        ul {
            list-style-type: disc;
            margin-left: 20px;
        }
        div.stock, div.stock-reverse, div.stock-green {
            /* color: #2E86C1; */
            text-align: center;
            border: 1px solid #ccc;
            margin-top: 6px;
            width: 1.25in;
            padding: 8px;
            display: inline-block;
            white-space: nowrap; 
            vertical-align: top;
        }
        div.stock-reverse {
            color: white;
            background-color: black;
        }
        div.stock-green {
            color: white;
            background-color: green;
        }
        sup {
            vertical-align: super;
            font-size: smaller;
            font-weight: bolder;
        }
        div.stock > span, div.stock-reverse > span, stock-green > span {
            font-weight: bold;
            font-size: 15px;
            display: inline-block;
            padding-right: 4px;
            padding-left: 4px;
        }
        
    </style>
</head>
<body>
    <h1 style="text-align: center;">Introduction to options as of <?= date("Y-m-d") ?>
    <br> with the following stocks <br> by: <?= $name ?> | <?= $email?>
    </h1>

    <?php
    $stocks =  array( "MU", "LITE", "CIEN", "NGD", "COMM", "INDV", "NEM", "CLS", "B","HUT", "BAC", "GM", 
    "EQX", "GFI", "AMZN", "BRK.B", "CRDO", "COHR", "IAG", "PACS", "COF", "ALIZY", "DB", "KGC", "AU", "CIB", 
    "ORLA", "AA", "BVN", "SCBFY", "MFC", "PAAS", "CDE", "INCY", "CGAU", "LTM", "ASX", "CSTM", "GTX", "RY", 
    "LNC", "TTMI", "AXAHY", "CX", "PAA", "GLXY", "ALL", "ATI", "ABEV", "FUTU", "MRK", "ENVA", "AEM", "SYF", 
    "IVZ", "PTCT", "AMD", "ALPMY", "PRM", "AUPH", "SSRM", "IHS", "DTEGY", "HG", "DAVE", "LYG", "EBKDY", "TSEM", 
    "HBM", "THG", "BFH", "SANM", "FANUY", "UBER", "HCI", "ICAGY", "HGTY", "PDD", "ALLY", "AEG", "VIAV", "OMF", "PFE", "BBSEY", "BTSG", "SOBO", "IBDSF", "IBDRY", "NMR", "CMC", "PNC", "SCCO", "CVE", "CM", "DY", "DINO", "VLY", "AER", "FN", "GMED" );

    $stockAndPrice = array("MU"=>343.43,"LITE"=>397.42,"CIEN"=>254.19,"NGD"=>9.52,"COMM"=>18.44,"INDV"=>36.19,"NEM"=>109.2,"CLS"=>305,"B"=>47.74,"HUT"=>58.35,"BAC"=>57.25,"GM"=>82.18,"EQX"=>14.5,"GFI"=>47.22,"AMZN"=>240.93,"BRK.B"=>499.05,"CRDO"=>132.95,"COHR"=>194.11,"IAG"=>16.83,"PACS"=>40.85,"COF"=>257.94,"ALIZY"=>45.84,"DB"=>38.94,"KGC"=>30.39,"AU"=>93.66,"CIB"=>67.14,"ORLA"=>14.16,"AA"=>63.56,"BVN"=>30.14,"SCBFY"=>49.84,"MFC"=>37.4,"PAAS"=>55.51,"CDE"=>19.63,"INCY"=>106.66,"CGAU"=>15.35,"LTM"=>56.53,"ASX"=>17.5,"CSTM"=>19.9,"GTX"=>18.14,"RY"=>170.42,"LNC"=>46.46,"TTMI"=>70.45,"AXAHY"=>47.638,"CX"=>11.92,"PAA"=>18.06,"GLXY"=>26.08,"ALL"=>207.92,"ATI"=>120.86,"ABEV"=>2.51,"FUTU"=>180.32,"MRK"=>108.87,"ENVA"=>161.74,"AEM"=>180.62,"SYF"=>88.47,"IVZ"=>28.25,"PTCT"=>76.7,"AMD"=>214.35,"ALPMY"=>13.48,"PRM"=>28.14,"AUPH"=>15.44,"SSRM"=>22.57,"IHS"=>7.43,"DTEGY"=>32.19,"HG"=>26.74,"DAVE"=>233.25,"LYG"=>5.44,"EBKDY"=>61.02,"TSEM"=>122.28,"HBM"=>21.43,"THG"=>177.17,"BFH"=>80.26,"SANM"=>154.95,"FANUY"=>20.33,"UBER"=>85.54,"HCI"=>174.79,"ICAGY"=>11.61,"HGTY"=>12.98,"PDD"=>122.66,"ALLY"=>47.06,"AEG"=>7.89,"VIAV"=>18.58,"OMF"=>71.37,"PFE"=>25.43,"BBSEY"=>6.85,"BTSG"=>40.67,"SOBO"=>26.35,"IBDSF"=>22.075,"IBDRY"=>87.64,"NMR"=>8.81,"CMC"=>74.61,"PNC"=>218.04,"SCCO"=>160.08,"CVE"=>16.24,"CM"=>91.01,"DY"=>350.31,"DINO"=>48.16,"VLY"=>12.08,"AER"=>147.4,"FN"=>479.17,"GMED"=>93.29);


    $length = count($stocks);
    $sup = "";
    $sub = "";
    $stockClass = "stock";
    for ($x = 0; $x <= 99; $x++) {
        $sup = "<sup>" . ($x + 1) . "</sup>";
        $currentStock = $stocks[$x];
        $price = $stockAndPrice[$currentStock];
        $sub = "<sub>$price</sub>";
        if ($price > 100) {
            $stockClass = "stock-reverse";
        } else if ($price < 20) {
            $stockClass = "stock-green";
        } else {
            $stockClass = "stock";
        }    
        echo "<div class='$stockClass'>$sub <span>$currentStock</span> $sup</div> ";
    }
    ?>
    <hr>
    <p>Number of stocks: <?= $length ?></p>

</body>
</html>