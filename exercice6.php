<?php
function calculateArea($longueur, $largeur) {
    return $longueur * $largeur;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 6</title>
</head>
<body>
    <h1>Surface des pièces</h1>
    <p>Chambre : <?php echo calculateArea(3, 3); ?> m²</p>
    <p>Salon : <?php echo calculateArea(5, 4); ?> m²</p>
</body>
</html>