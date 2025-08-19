<?php
require_once "config/init.php";

// Redirect logged-in users to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
include "components/head.php";
include "components/navbar.php";
?>

<div class="container text-center mt-5">
    <h1>Welcome to the Matrimonial Bio-data System</h1>
    <p class="lead">Digitize and manage your marriage biodata securely.</p>
    <a href="auth/signup.php" class="btn btn-lg btn-crimson mt-3">Sign Up</a>
    <a href="auth/login.php" class="btn btn-lg btn-outline-dark mt-3">Login</a>
</div>

<?php include "components/footer.php"; ?>