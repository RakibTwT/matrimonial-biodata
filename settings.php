<?php
require_once "config/init.php";
require_once "config/auth_check.php";

include "components/head.php";
include "components/navbar.php";
include "components/flash.php";

// Fetch user info
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<div class="container mt-4">
    <h2>Profile Settings</h2>
    <form action="update_settings.php" method="POST" class="harvard-form">
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label for="password">New Password (leave blank to keep current)</label>
        <input type="password" name="password" id="password">

        <button type="submit">Update Profile</button>
    </form>
</div>

<?php include "components/footer.php"; ?>