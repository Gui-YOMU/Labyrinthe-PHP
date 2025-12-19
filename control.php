<?php
echo "<section id='control'>";
echo '<form action="move.php" method="post">
        <button name="direction" value="up"><img src="./images/arrow-up.png" alt=""></button>
        <div>
            <button name="direction" value="left"><img src="./images/arrow-left.png" alt=""></button>
            <button name="direction" value="right"><img src="./images/arrow-right.png" alt=""></button>
        </div>
        <button name="direction" value="down"><img src="./images/arrow-down.png" alt=""></button>
    </form>
<button><a href="./closeSession.php">Recommencer</a></button>';
echo "</section>";
