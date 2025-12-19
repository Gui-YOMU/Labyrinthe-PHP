<?php
session_start();

if (empty($_SESSION)) {
    require("./createGrid.php");
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Labyrinthe</title>
    <link rel="stylesheet" href="./styles/style.css">
</head>

<body>
    <?php require("./header.php"); ?>
    <main>
        <?php
        require("./displayLabyrinth.php");
        require("./control.php");
        ?>
    </main>
    <?php require("./footer.php"); ?>
</body>


</html>