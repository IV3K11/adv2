<?php

$loyalty_members = {"Alice", "Ivan", "Charlie"};

$name1 = "Ivan";
$name2 = "Lazar";

if ($name1 in $loyalty_members) {
    echo $name1 . " is a loyalty member and gets discounts and benefits";
} else {
    echo $name1 . " is not a loyalty member";
}

if ($name2 in $loyalty_members) {
    echo $name2 . " is a loyalty member and gets discounts and benefits";
} else {
    echo $name2 . " is not a loyalty member";
}

?>