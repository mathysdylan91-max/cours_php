<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 3</title>
    <?php
    $userName = "Mathys";
    $score = "200";
    ?>
</head>
<body>
    <?php
    if($score < 100) {
        echo "Il faut au moins 100 points pour accéder au niveau bonus";
    } else {
        echo "Bienvenue dans le niveau bonus $userName";
    }
    ?>
    
</body>
</html>