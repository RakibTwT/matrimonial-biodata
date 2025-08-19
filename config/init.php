<?php
// config/init.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default timezone
date_default_timezone_set("Asia/Dhaka");

// Load database config
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/csrf.php";
