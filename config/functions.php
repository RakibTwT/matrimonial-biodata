<?php
// config/functions.php

// Sanitize input
function sanitize($data)
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Redirect with header
function redirect($url)
{
    header("Location: $url");
    exit;
}

// Flash messages (store in session)
function set_flash($key, $message)
{
    $_SESSION['flash'][$key] = $message;
}

function get_flash($key)
{
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

// Check if logged in
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}
