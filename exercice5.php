<?php
$films = [
    [
        "titre" => "Inception",
        "annee" => 2010,
        "realisateur" => "Christopher Nolan"
    ],
    [
        "titre" => "Le Parrain",
        "annee" => 1972,
        "realisateur" => "Francis Ford Coppola"
    ],
    [
        "titre" => "Pulp Fiction",
        "annee" => 1994,
        "realisateur" => "Quentin Tarantino"
    ]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 5</title>
</head>
<body>
    <h1>Ma liste de films</h1>

    <ul>
        <?php foreach ($films as $film): ?>
            <li>
                <?= $film["titre"] ?> (<?= $film["annee"] ?>)
                - réalisé par <?= $film["realisateur"] ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>