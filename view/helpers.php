<?php
// VIEW helpers: small display-only functions used by the views.

// Format a number as US currency, e.g. 1234.5 -> $1,234.50
function format_money($amount)
{
    return '$' . number_format((float)$amount, 2);
}

// Escape a value before printing it in HTML.
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
