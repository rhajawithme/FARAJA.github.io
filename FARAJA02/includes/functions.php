<?php

// Format price with currency
function formatPrice($price) {
    return "$" . number_format($price, 2);
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user']);
}

// Redirect helper
function redirect($url) {
    header("Location: " . $url);
    exit;
}
?>
