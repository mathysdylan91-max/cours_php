<?php
function getPriceWithVAT($price, $vat) {
    return $price + $price * $vat / 100;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 7</title>
</head>
<body>
    <?php
    $priceWithTax = getPriceWithVAT(1000, 20);
    echo "PC Portable Dell : 1000 euros HT soit " . $priceWithTax . " euros TTC";
    ?>
</body>
</html>