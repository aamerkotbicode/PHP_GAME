<?php
$ver = 0;
$hor = 0;
$atk = false;
system('stty -icanon -echo');

echo "Press an arrow key (press q to quit)\n";
move("up");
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

        case "q":
            system('stty sane');
            exit;
        
        case "z":
            $atk = true;
            move('z');



        default:
            // Ignore other keys
            break;
    }
}
function move($direction) {
    global $ver, $hor, $atk;{
system('clear');
if ($direction == 'up') {
    $ver--;
} elseif ($direction == 'down') {
    $ver++;
} elseif ($direction == 'left') {
    $hor--;
} elseif ($direction == 'right') {
    $hor++;
} elseif ($direction == 'z') {
    $atk = true;
} else {
    echo "Use arrow keys to move.";
}
for ($i = 0; $i < $ver; $i++) {
    echo "\n";
}
for ($i = 0; $i < $hor; $i++) {
    echo " ";
}
if ($atk) {
    echo "⚔︎웃";
    $atk = false;
} else {
echo"웃";
}
}
}
system('stty sane');
