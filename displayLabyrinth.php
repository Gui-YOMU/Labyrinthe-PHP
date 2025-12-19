<?php
echo "<section id='labyrinth'>";
foreach ($_SESSION["labyrinth"] as $key => $line) {
    foreach ($line as $column => $value) {
        if ($value == "nami") {
            echo "<div><img src='./images/nami.png' alt='nami'></div>";
        } else if (abs(($_SESSION["namiRow"] - $key)) == 1 && $_SESSION["namiColumn"] == $column || abs(($_SESSION["namiColumn"] - $column)) == 1 && $_SESSION["namiRow"] == $key) {
            if ($value == "treasure") {
                echo "<div><img src='././images/treasure.png' alt='treasure'></div>";
            } elseif ($value == "wall") {
                echo "<div><img src='./images/wall.png' alt='wall'></div>";
            } elseif ($value == "empty") {
                echo "<div></div>";
            }
        } else {
            echo "<div><img src='./images/fog.png' alt='nami'></div>";
        }
    }
}
echo "</section>";
