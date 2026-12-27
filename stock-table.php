<!DOCTYPE html>
<html lang="en">
<head>
  <title>Stock Report</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="./resources/bootstrap-5.1.3-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="./resources/css/format.css">
  <script src="./resources/bootstrap-5.1.3-dist/js/jquery.min.js"></script>
  <script src="./resources/bootstrap-5.1.3-dist/js/bootstrap.min.js"></script>
</head>
<body>

<div class="container">
  <h2>Stock Reports</h2>
  <p>The .table contains our top stocks reporting:</p>            
  <table class="table">
    <thead>
        <tr>
            <th colspan="4"></th>
            <th>Billions</th>
        </tr>
      <tr>
        <th>#</th>
        <th>Symbol</th>
        <th>Name</th>
        <th>Industry</th>
        <th>Market Cap. (Billions)</th>
      </tr>
    </thead>
    <tbody>
    

<?php
        $handle = fopen("./data/stocks.csv", "r");
        $count = 0;
        while (($row = fgetcsv($handle)) !== FALSE) {
            if ($count == 0) { //header row skip
                $count++;
                continue;
            }
        
?>
      <tr>
        <td><?= $row[0] ?></td>
        <td><?= $row[1] ?></td>
        <td><?= $row[2] ?></td>
        <td><?= $row[7] ?></td>
        <td class="money"><?= number_format($row[9], 2) ?></td>
      </tr>

<?php
        }
fclose($handle);
?>

    </tbody>
  </table>
</div>

</body>
</html>