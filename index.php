<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auto</title>
</head>
<body>
<?php
require 'vendor/autoload.php';
use Ntenk\UebungAuto\Auto;

$a1 = new Auto("Porsche",3);
echo $a1->getLand();
echo "<br>";
echo 'Ihre nächsten Service-Termine:<br>';
foreach ($a1->getService() as $service) {
    echo date("d.m.Y H:i:s", $service) . "<br>";
}

?>
</body>
</html>

