<?php
// config/auth_check.php
require_once __DIR__ . "/init.php";

if (!is_logged_in()) {
    set_flash("error", "You must log in first!");
    redirect("/matrimonial-biodata/auth/login.php");
}
