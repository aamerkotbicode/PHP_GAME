<?php
$ver = 0;
$hor = 0;
$atk = false;

$npcY = 5;
$npcX = 10;

$dialogue = false;

system('stty -icanon -echo');

echo "Arrow keys = move | z = attack | e = interact | q = quit\n";

move("none");

while (true) {
    $key = fread(STDIN, 3);

    switch ($key) {

        case "\033[A":
            move('up');
            break;

        case "\033[B":
            move('down');
            break;

        case "\033[C":
            move('right');
            break;

        case "\033[D":
            move('left');
            break;

        case "z":
            $atk = true;
            move('attack');
            break;

        case "e":
            interact();
            break;

        case "q":
            system('stty sane');
            exit;

        default:
            break;
    }
}


function move($direction) {
    global $ver, $hor, $atk;

    system('clear');

    if ($direction == 'up') {
        $ver--;
    } 
    elseif ($direction == 'down') {
        $ver++;
    } 
    elseif ($direction == 'left') {
        $hor--;
    } 
    elseif ($direction == 'right') {
        $hor++;
    }

    // Prevent leaving the screen
    $ver = max(0, min($ver, 20));
    $hor = max(0, min($hor, 40));


    drawWorld();


    if ($atk) {
        echo "\n⚔︎웃";
        $atk = false;
    }
}


function drawWorld() {
    global $ver, $hor, $npcY, $npcX;

    for ($y = 0; $y < 25; $y++) {

        for ($x = 0; $x < 50; $x++) {

            if ($y == $ver && $x == $hor) {
                echo "웃"; // player
            }
            elseif ($y == $npcY && $x == $npcX) {
                echo "☺"; // NPC
            }
            else {
                echo " ";
            }
        }

        echo "\n";
    }

    echo "\nNPC: ☺  (press e near NPC)";
}


function interact() {
    global $ver, $hor, $npcY, $npcX;

    $distance = abs($ver - $npcY) + abs($hor - $npcX);

    if ($distance <= 1) {

        system('clear');

        echo "
+--------------------------------+
|                                |
|  ☺ Old Man:                    |
|                                |
|    slohaty slohat              |
|                صلوحاتي         |
|                                |
|                                |
+--------------------------------+

Press any key to continue...
";

        fread(STDIN, 1);

        move("none");

    } else {
        echo "\nNobody nearby...\n";
        usleep(700000);
        move("none");
    }
}


system('stty sane');
?>