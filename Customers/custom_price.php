<?php
function calculate_custom_price($base_price, $fabric, $size, $pocket, $logo_position) {
    // Start with base price
    $price = (float)$base_price;

    // ------ Fabric adjustments ------
    $fabric_lower = strtolower($fabric);
    if (strpos($fabric_lower, 'silk') !== false) {
        $price += 300;
    } elseif (strpos($fabric_lower, 'linen') !== false) {
        $price += 150;
    }

    // ------ Size adjustments ------
    // Rule: add ₹50 per step above S
    // XS/S = +0, M = +50, L = +100, XL = +150, XXL = +200, etc.
    $size_lower = strtolower(trim($size));
    $size_steps = [
        'xs'  => 0,
        's'   => 0,
        'm'   => 1,
        'l'   => 2,
        'xl'  => 3,
        'xxl' => 4,
    ];

    if (isset($size_steps[$size_lower])) {
        $price += $size_steps[$size_lower] * 50;
    }

    // ------ Pocket cost ------
    if ($pocket !== 'none') {
        $price += 50;
    }

    // ------ Logo cost ------
    if ($logo_position !== 'none') {
        $price += 100;
    }

    return (int)round($price);
}