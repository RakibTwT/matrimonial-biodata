<?php
// navbar.php - Harvard crimson theme navbar
?>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #A51C30;"> <!-- Harvard Crimson -->
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="/matrimonial-biodata/index.php" style="font-family: 'Crimson Text', serif;">
            Matrimonial Bio-data
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="/matrimonial-biodata/biodata/index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/matrimonial-biodata/auth/logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/matrimonial-biodata/auth/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="/matrimonial-biodata/auth/signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>