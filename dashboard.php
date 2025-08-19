<?php
require_once "config/init.php";
require_once "config/auth_check.php"; // Only logged-in users

include "components/head.php";
include "components/navbar.php";
include "components/flash.php";

// Fetch user biodata count & latest entries
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM biodata WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$biodata_count = $result->num_rows;
?>

<div class="container mt-4">
    <h2 class="mb-3">Dashboard</h2>
    <div class="mb-4">
        <a href="biodata/add.php" class="btn btn-primary">Add New Biodata</a>
        <span class="ms-3">You have <strong><?php echo $biodata_count; ?></strong> biodata entries.</span>
    </div>

    <?php if ($biodata_count > 0): ?>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo $row['gender']; ?></td>
                        <td><?php echo $row['dob']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td>
                            <a href="biodata/view.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">View</a>
                            <a href="biodata/edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="biodata/delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-muted">No biodata entries found. Click "Add New Biodata" to create one.</p>
    <?php endif; ?>
</div>

<?php include "components/footer.php"; ?>