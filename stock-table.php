<?php
// Developer: Usman, Muhammad | GitHub: @AbuTalha63
$name = "Usman, Muhammad";
$email = "Muhammad.Usman61@login.cuny.edu";
$course = "CST-2409";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stock Report</title>
    <link rel="stylesheet" href="./resources/bootstrap-5.1.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="./resources/css/format.css">
    <script src="./resources/bootstrap-5.1.3-dist/js/jquery.min.js"></script>
    <script src="./resources/bootstrap-5.1.3-dist/js/bootstrap.min.js"></script>
    <script>
        function doSomething(pThis) {
            console.log({pThis, value: pThis.value});
            const fromIndustry = document.querySelector("#fromIndustry");
            fromIndustry.submit();
        }
    </script>
</head>

<body>
    <div class="container">
        <div class="row align-items-start">
            <h2>Stock Reports</h2>

                <span>Search by Industry:</span>
                <form id="fromIndustry">
                    <select name="industry" id="industry" onchange="doSomething(this)">
                        <option value="-999">All</option>
                        <?php
                        $count = 0;
                        $handle = fopen("./data/industry-code.csv", "r");
                        while (($row = fgetcsv($handle)) !== FALSE) {
                            if ($count == 0) { //header row skip
                                $count++;
                                continue;
                            }
                        ?>
                        <option value="<?= $row[0] ?>"><?= $row[1] ?></option>
                        <?php
                        }
                        fclose($handle);
                        ?>
                        <option value="-999">All</option>
                    </select>
                </form>

                <p>The table report contains our top stock selections</p>

                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Symbol</th>
                            <th>Name</th>
                            <th>Industry</th>
                            <th>Market Cap</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $industryCode = $_GET["industry"] ?? "-999";

                        $handle = fopen("./data/stocks-2.csv", "r");
                        $count = 0;

                        while (($row = fgetcsv($handle)) !== false):
                            // Skip the header row
                            if ($count === 0) {
                                $count++;
                                continue;
                            }

                            $rowIndustryCode = $row[19];
                            if ($industryCode == "-999" || $industryCode == $rowIndustryCode) {
                                ; //do nothign
                            } else {
                                continue;
                            }
                        ?>
                            <tr>
                                <td><?php echo $row[0] ?></td>
                                <td><?php echo $row[1] ?></td>
                                <td><?php echo $row[2] ?></td>
                                <td data-industry-code="<?php echo $rowIndustryCode?>"><?php echo $row[7] ?></td>
                                <td class="money"><?php echo number_format($row[9], 2) ?></td>
                            </tr>
                        <?php
                        endwhile;

                        fclose($handle);
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>

</html>