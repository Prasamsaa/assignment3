<?php
$foods = ["MoMo", "Pizza", "Pasta", "Noodles", "Sushi"];

echo "My Favorite Foods:<br>";
$count = 1;
foreach ($foods as $food) {
    echo $count . ". " . $food ."<br>";
    $count++;
}
?>