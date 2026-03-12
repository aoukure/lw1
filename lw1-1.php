<?php

echo "Ваш год - ";
$year = 12;


if (($year % 400 === 0) || (($year % 4 === 0) && ($year % 100 !== 0))) { 
    echo "$year високосный.";
} else {
    echo "$year невисокосный.";
}