<?php
$handle = fopen("stocks.csv", "r");

while (($row = fgetcsv($handle)) !== FALSE) {

    print_r($row);
}
fclose($handle);
?>