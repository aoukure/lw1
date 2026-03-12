<?php

$a = readline("Введите число a: ");
$b = readline("Введите число b: ");
$c = readline("Введите число c: ");

if ($a >= $b && $a >= $c) {
    $max = $a;
} elseif ($b >= $a && $b >= $c) {
    $max = $b;
} else {
    $max = $c;
}

echo "Наибольшое число: " . $max;