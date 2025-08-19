<?php
require_once "../config/auth_check.php";

$stmt = $conn->prepare("SELECT * FROM biodata WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include "../components/head.php"; ?>

<body>
    <?php include "../components/navbar.php"; ?>

    <div class="container">
        <h2 class="title">My Biodata Records</h2>
        <a href="add.php" class="btn btn-crimson">+ Add New</a>
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>DOB</th>
                    <th>Gender</th>
                    <th>Profession</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['full_name'] ?></td>
                        <td><?= $row['dob'] ?></td>
                        <td><?= $row['gender'] ?></td>
                        <td><?= $row['profession'] ?></td>
                        <td>
                            <a href="view.php?id=<?= $row['id'] ?>">View</a> |
                            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this biodata?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php include "../components/footer.php"; ?>
</body>

</html>