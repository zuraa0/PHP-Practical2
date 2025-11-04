<?php
$count = 0;
while ($count < 10) {
    $num = readline("Enter number: ");
    if ($num < 0) {
        echo "Negative number entered. Stopping input.";
        break;
    }
    $count++;
}
?>
