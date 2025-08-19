<?php
require_once "../config/init.php";

// If user already logged in
if (is_logged_in()) {
    redirect("../dashboard.php");
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = "Invalid CSRF token!";
    } else {
        $name     = sanitize($_POST['name']);
        $email    = sanitize($_POST['email']);
        $password = $_POST['password'];
        $confirm  = $_POST['confirm_password'];

        if (empty($name) || empty($email) || empty($password)) {
            $errors[] = "All fields are required!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format!";
        } elseif ($password !== $confirm) {
            $errors[] = "Passwords do not match!";
        } else {
            // Check duplicate email
            $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $errors[] = "Email already exists!";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $hash);
                if ($stmt->execute()) {
                    set_flash("success", "Registration successful! Please login.");
                    redirect("login.php");
                } else {
                    $errors[] = "Something went wrong!";
                }
            }
            $stmt->close();
        }
    }
}
?>

<?php include "../components/head.php"; ?>

<body>
    <?php include "../components/navbar.php"; ?>

    <div class="container">
        <h2 class="title">Create Account</h2>

        <?php foreach ($errors as $e): ?>
            <p class="error"><?= $e ?></p>
        <?php endforeach; ?>

        <form method="POST" class="form-card">
            <?php csrf_field(); ?>
            <label>Full Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>

            <button type="submit" class="btn btn-crimson">Sign Up</button>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>

    <?php include "../components/footer.php"; ?>
</body>

</html>