<?php

$age = 18;

if ($age >= 18) {
    echo "You can vote.";
} else {
    echo "You cannot vote yet.";
}

$temperature = 28;

if ($temperature > 30) {
    echo "It's a hot day, stay hydrated";
} elseif (20 <= $temperature && $temperature <= 30) {
    echo "The weather is pleasant";
} else {
    echo "It's a cold day, bundle up";
}

$number = 7;

if ($number % 2 == 0) {
    echo "The number is even";
} else {
    echo "The number is odd";
}

?>