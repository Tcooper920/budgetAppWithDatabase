<?php

function calculatePercentageAndRound(int|float $category_amount, int|float $current_income): float
{
    if ($category_amount == 0 || $category_amount == 0.0) {
        return 0.0;
    }

    return round((($category_amount / $current_income) * 100), 2);
}
