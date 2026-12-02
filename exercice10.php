<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Exemple Post</h1>
    <form action="" method="post">
        <p>    
        <label for="first_name">Entrez votre first name </label>
        <input type="text" name = "first_name" id = "first_name">;
        <label for="last_name">Entrez votre last name</label>
        <input type="text" name = "last_name" id = "last_name">
        </p>
        <input type="submit" value="Envoyer">
        <?php if (isset ($_post["prenom"])): ?>
<?php endif ?>
    </form>
      <section>
        <h2>Affichage des données</h2>
        <p>Prénom :<?= htmlspecialchars($_POST["first_name"]) ?></p>
        <p>Nom:<?= htmlspecialchars($_POST["last_name"]) ?></p>
    </section>
    </body>
</html>