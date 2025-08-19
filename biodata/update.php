<?php
require_once "../config/auth_check.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        set_flash("error", "Invalid CSRF token!");
        redirect("index.php");
    }

    $id = (int) $_POST['id'];
    $full_name = sanitize($_POST['full_name']);
    $profession = sanitize($_POST['profession']);
    $phone = sanitize($_POST['phone']);

    // Fetch current
    $stmt = $conn->prepare("SELECT profile_photo FROM biodata WHERE id=? AND user_id=? LIMIT 1");
    $stmt->bind_param("ii", $id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $biodata = $result->fetch_assoc();
    $old_photo = $biodata['profile_photo'];

    $profile_photo = $old_photo;

    if (!empty($_FILES['profile_photo']['name'])) {
        $target_dir = "../uploads/";
        $file_name = time() . "_" . basename($_FILES['profile_photo']['name']);
        $target_file = $target_dir . $file_name;
        $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png"];

        if (in_array($ext, $allowed) && $_FILES['profile_photo']['size'] < 2 * 1024 * 1024) {
            if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $target_file)) {
                if ($old_photo != "default-avatar.png") {
                    unlink("../uploads/" . $old_photo);
                }
                $profile_photo = $file_name;
            }
        }
    }

    $stmt = $conn->prepare("UPDATE biodata SET full_name=?, profession=?, phone=?, profile_photo=? WHERE id=? AND user_id=?");
    $stmt->bind_param("ssssii", $full_name, $profession, $phone, $profile_photo, $id, $_SESSION['user_id']);
    if ($stmt->execute()) {
        set_flash("success", "Biodata updated!");
    } else {
        set_flash("error", "Error updating.");
    }
    redirect("index.php");
}
