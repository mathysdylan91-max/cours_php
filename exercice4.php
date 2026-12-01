<?php

$user = [
    "First_name"=> "Alex", 
    "Last_name" => "Dorgui",
    "email" => "johndorgui@gmail.com",
    
    ];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice4</title>
</head>
<body>
<h1><?=$user["First_name"] ?><?=$user["Last_name"] ?></h1>
<p><?=$user["email"] ?></p>
</body>
</html>