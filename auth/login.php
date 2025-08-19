<?php
require_once "../config/init.php";

if (is_logged_in()) {
    redirect("../dashboard.php");
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = "Invalid CSRF token!";
    } else {
        $email    = sanitize($_POST['email']);
        $password = $_POST['password'];

        if (empty($email) || empty($password)) {
            $errors[] = "All fields are required!";
        } else {
            $stmt = $conn->prepare("SELECT id, password, name FROM users WHERE email=? LIMIT 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($id, $hash, $name);
                $stmt->fetch();
                if (password_verify($password, $hash)) {
                    $_SESSION['user_id'] = $id;
                    $_SESSION['user_name'] = $name;
                    set_flash("success", "Welcome back, $name!");
                    redirect("../dashboard.php");
                } else {
                    $errors[] = "Invalid credentials!";
                }
            } else {
                $errors[] = "No account found!";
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
        <h2 class="title">Login</h2>

        <?php foreach ($errors as $e): ?>
            <p class="error"><?= $e ?></p>
        <?php endforeach; ?>

        <form method="POST" class="form-card">
            <?php csrf_field(); ?>
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn btn-crimson">Login</button>
            <p>Don’t have an account? <a href="signup.php">Sign Up</a></p>
        </form>
    </div>

    <?php include "../components/footer.php"; ?>
</body>

</html>