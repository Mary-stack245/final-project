<?<?php
// includes/helpers.php

function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
// Format currency
function format_currency($amount) {
    return '$' . number_format($amount, 2);
}
?>
