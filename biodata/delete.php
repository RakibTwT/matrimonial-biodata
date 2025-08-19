<?php
require_once "../config/auth_check.php";

$id = (int) $_GET['id'];

// Get photo file
$stmt = $conn->prepare("SELECT profile_photo FROM biodata WHERE id=? AND user_id=? LIMIT 1");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row) {
    if ($row['profile_photo'] != "default-avatar.png") {
        unlink("../uploads/" . $row['profile_photo']);
    }
    $del = $conn->prepare("DELETE FROM biodata WHERE id=? AND user_id=?");
    $del->bind_param("ii", $id, $_SESSION['user_id']);
    $del->execute();
    set_flash("success", "Biodata deleted.");
} else {
    set_flash("error", "Biodata not found.");
}

redirect("index.php");
