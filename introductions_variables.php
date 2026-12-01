<?php

$prenom = "Mathys";

echo $prenom;
$age = 18;

?>

<h1>Le prenoms est :<?= $prenom ?> </h1>

<?php
    if ($age >=18) {
    echo "Vous pouvez jouer à GTA VI";
} else {
    echo "vous ne pouvez pas jouer à GTA VI";
}
?>