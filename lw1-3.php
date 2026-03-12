<?php

$income = (float)readline("Введите сумму вашего доход: ");

if ($income <= 20000) {
    $tax = $income * 0.10;
} elseif ($income > 20000 && $income <= 50000) {
    $tax = 2000 + ($income - 20000) * 0.15;
} else {
    $tax = 6500 + ($income - 50000) * 0.20;
}

echo "Сумма вашего дохода: " . $income . "\n";
echo "Сумма вашего налога: " . $tax . "\n";