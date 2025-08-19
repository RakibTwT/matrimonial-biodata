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
        <h2 class="title"><?= $biodata['full_name'] ?></h2>
        <img src="../uploads/<?= $biodata['profile_photo'] ?>" width="150" alt="Profile Photo">

        <p><b>DOB:</b> <?= $biodata['dob'] ?></p>
        <p><b>Gender:</b> <?= $biodata['gender'] ?></p>
        <p><b>Profession:</b> <?= $biodata['profession'] ?></p>
        <p><b>Education:</b> <?= $biodata['education'] ?></p>
        <p><b>Email:</b> <?= $biodata['email'] ?></p>
        <p><b>Phone:</b> <?= $biodata['phone'] ?></p>
        <p><b>Address:</b> <?= $biodata['address'] ?></p>
    </div>

    <?php include "../components/footer.php"; ?>
</body>

</html>