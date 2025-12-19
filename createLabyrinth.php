<?php

$_SESSION["namiRow"] = 0;
$_SESSION["namiColumn"] = 0;
$_SESSION["path"][$_SESSION["namiRow"]][$_SESSION["namiColumn"]] = "nami";
$_SESSION["path"][$_SESSION["treasureRow"]][$_SESSION["treasureColumn"]] = "treasure";

function createLabyrinth($path)
{
  for ($i = 0; $i < 8; $i++) {
    for ($j = 0; $j < 20; $j++) {
      if ($path[$i][$j] == "square") {
        $randomWall = rand(1, 100);
        if ($randomWall <= 35) {
          $path[$i][$j] = "empty";
        } else {
          $path[$i][$j] = "wall";
        }
      }
    }
  }
  return $path;
}

$_SESSION["labyrinth"] = createLabyrinth($_SESSION["path"]);
