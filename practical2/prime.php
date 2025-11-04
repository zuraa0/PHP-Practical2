<?php
for ($num = 2; $num <= 50; $num++) {
    $prime = true;
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) {
            $prime = false;
            break;
        }
    }
    if ($prime) {
        echo $num . " ";
    }
}
?>
