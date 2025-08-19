<?php
require_once "../config/auth_check.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        set_flash("error", "Invalid CSRF token!");
        redirect("add.php");
    }

    $user_id = $_SESSION['user_id'];
    $full_name = sanitize($_POST['full_name']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $height = sanitize($_POST['height']);
    $blood_group = sanitize($_POST['blood_group']);
    $father_name = sanitize($_POST['father_name']);
    $father_occupation = sanitize($_POST['father_occupation']);
    $mother_name = sanitize($_POST['mother_name']);
    $mother_occupation = sanitize($_POST['mother_occupation']);
    $education = sanitize($_POST['education']);
    $institution = sanitize($_POST['institution']);
    $profession = sanitize($_POST['profession']);
    $income_range = sanitize($_POST['income_range']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $pref_age_from = $_POST['pref_age_from'];
    $pref_age_to = $_POST['pref_age_to'];
    $pref_religion = sanitize($_POST['pref_religion']);
    $pref_profession = sanitize($_POST['pref_profession']);

    // File upload
    $profile_photo = "default-avatar.png";
    if (!empty($_FILES['profile_photo']['name'])) {
        $target_dir = "../uploads/";
        $file_name = time() . "_" . basename($_FILES['profile_photo']['name']);
        $target_file = $target_dir . $file_name;
        $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png"];

        if (in_array($ext, $allowed) && $_FILES['profile_photo']['size'] < 2 * 1024 * 1024) {
            if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $target_file)) {
                $profile_photo = $file_name;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO biodata (user_id, full_name, dob, gender, height, blood_group,
    father_name, father_occupation, mother_name, mother_occupation,
    education, institution, profession, income_range,
    email, phone, address,
    pref_age_from, pref_age_to, pref_religion, pref_profession,
    profile_photo) 
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param(
        "isssssssssssssssiissss",
        $user_id,
        $full_name,
        $dob,
        $gender,
        $height,
        $blood_group,
        $father_name,
        $father_occupation,
        $mother_name,
        $mother_occupation,
        $education,
        $institution,
        $profession,
        $income_range,
        $email,
        $phone,
        $address,
        $pref_age_from,
        $pref_age_to,
        $pref_religion,
        $pref_profession,
        $profile_photo
    );

    if ($stmt->execute()) {
        set_flash("success", "Biodata created successfully!");
        redirect("index.php");
    } else {
        set_flash("error", "Error saving biodata.");
        redirect("add.php");
    }
}
