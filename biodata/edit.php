<?php
require_once "../config/auth_check.php";

$id = (int) $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM biodata WHERE id=? AND user_id=? LIMIT 1");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$biodata = $result->fetch_assoc();

if (!$biodata) {
    set_flash("error", "Biodata not found.");
    redirect("index.php");
}
?>

<?php include "../components/head.php"; ?>

<body>
    <?php include "../components/navbar.php"; ?>

    <div class="container">
        <h2 class="title">Edit Biodata</h2>

        <form action="update.php" method="POST" enctype="multipart/form-data" class="form-card">
            <?php csrf_field(); ?>
            <input type="hidden" name="id" value="<?= $biodata['id'] ?>">

            <label>Full Name</label>
            <input type="text" name="full_name" value="<?= $biodata['full_name'] ?>" required>

            <label>Profession</label>
            <input type="text" name="profession" value="<?= $biodata['profession'] ?>">

            <label>Phone</label>
            <input type="text" name="phone" value="<?= $biodata['phone'] ?>">

            <label>Profile Photo</label>
            <input type="file" name="profile_photo" accept="image/*">

            <button type="submit" class="btn btn-crimson">Update</button>
        </form>
    </div>

    <?php include "../components/footer.php"; ?>
</body>

</html>