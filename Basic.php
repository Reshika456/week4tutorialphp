<?php
echo "Your Name: Reshika<br>";
echo "Today: " . date("Y-m-d") . "<br>";

$hour = date("H");
if ($hour < 12) {
    echo "Morning";
} elseif ($hour < 18) {
    echo "Afternoon";
} else {
    echo "Evening";
}
?>
