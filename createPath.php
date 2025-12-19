<?php

$_SESSION["treasureRow"] = 0;
$_SESSION["treasureColumn"] = 0;
$_SESSION["grid"][0][0] = "empty";
$_SESSION["path"] = createPath($_SESSION["grid"]);

require('./createLabyrinth.php');

function createPath($grid)
{
    while ($_SESSION["treasureColumn"] < 19) {
        $neighbors = [];
        if (!empty($grid[$_SESSION["treasureRow"] - 1][$_SESSION["treasureColumn"]]) && $grid[$_SESSION["treasureRow"] - 1][$_SESSION["treasureColumn"]] == "square") {
            array_push($neighbors, "up");
        }
        if (!empty($grid[$_SESSION["treasureRow"] + 1][$_SESSION["treasureColumn"]]) && $grid[$_SESSION["treasureRow"] + 1][$_SESSION["treasureColumn"]] == "square") {
            array_push($neighbors, "down");
        }
        if (!empty($grid[$_SESSION["treasureRow"]][$_SESSION["treasureColumn"] - 1]) && $grid[$_SESSION["treasureRow"]][$_SESSION["treasureColumn"] - 1] == "square") {
            array_push($neighbors, "left");
        }
        if (!empty($grid[$_SESSION["treasureRow"]][$_SESSION["treasureColumn"] + 1]) && $grid[$_SESSION["treasureRow"]][$_SESSION["treasureColumn"] + 1] == "square") {
            array_push($neighbors, "right");
        }
        if (count($neighbors) == 0) {
            require("./closeSession.php");
        } else {
            $move = rand(0, (count($neighbors) - 1));
            switch ($neighbors[$move]) {
                case "up":
                    $_SESSION["treasureRow"] -= 1;
                    break;
                case "down":
                    $_SESSION["treasureRow"] += 1;
                    break;
                case "left":
                    $_SESSION["treasureColumn"] -= 1;
                    break;
                case "right":
                    $_SESSION["treasureColumn"] += 1;
                    break;
            }
            $grid[$_SESSION["treasureRow"]][$_SESSION["treasureColumn"]] = "empty";
        }
    }
    return $grid;
}