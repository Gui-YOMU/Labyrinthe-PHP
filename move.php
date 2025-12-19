<?php
session_start();

if (isset($_POST) && !empty($_POST)) {
    $_SESSION["labyrinth"][$_SESSION["namiRow"]][$_SESSION["namiColumn"]] = "empty";
    if ($_POST["direction"] == "up" && $_SESSION["namiRow"] > 0 && $_SESSION["labyrinth"][$_SESSION["namiRow"] - 1][$_SESSION["namiColumn"]] != "wall") {
        $_SESSION["namiRow"] -= 1;
    } elseif ($_POST["direction"] == "down" && $_SESSION["namiRow"] < ($_SESSION["lines"] - 1) && $_SESSION["labyrinth"][$_SESSION["namiRow"] + 1][$_SESSION["namiColumn"]] != "wall") {
        $_SESSION["namiRow"] += 1;
    } elseif ($_POST["direction"] == "left" && $_SESSION["namiColumn"] > 0 && $_SESSION["labyrinth"][$_SESSION["namiRow"]][$_SESSION["namiColumn"] - 1] != "wall") {
        $_SESSION["namiColumn"] -= 1;
    } elseif ($_POST["direction"] == "right" && $_SESSION["namiColumn"] < ($_SESSION["columns"] - 1) && $_SESSION["labyrinth"][$_SESSION["namiRow"]][$_SESSION["namiColumn"] + 1] != "wall") {
        $_SESSION["namiColumn"] += 1;
    }
    $_SESSION["labyrinth"][$_SESSION["namiRow"]][$_SESSION["namiColumn"]] = "nami";
}

header("Location: ./index.php");
