<?php
require_once "../config/init.php";

session_unset();
session_destroy();

set_flash("success", "You have been logged out.");
redirect("login.php");
