<?php
require_once "../config/auth_check.php";
?>

<?php include "../components/head.php"; ?>

<body>
    <?php include "../components/navbar.php"; ?>

    <div class="container">
        <h2 class="title">Add Matrimonial Biodata</h2>

        <form action="store.php" method="POST" enctype="multipart/form-data" class="form-card">
            <?php csrf_field(); ?>

            <fieldset>
                <legend>Personal Information</legend>
                <label>Full Name</label>
                <input type="text" name="full_name" required>

                <label>Date of Birth</label>
                <input type="date" name="dob">

                <label>Gender</label>
                <select name="gender" required>
                    <option value="">--Select--</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>

                <label>Height</label>
                <input type="text" name="height" placeholder="e.g., 5ft 7in">

                <label>Blood Group</label>
                <input type="text" name="blood_group">
            </fieldset>

            <fieldset>
                <legend>Family Details</legend>
                <label>Father’s Name</label>
                <input type="text" name="father_name">

                <label>Father’s Occupation</label>
                <input type="text" name="father_occupation">

                <label>Mother’s Name</label>
                <input type="text" name="mother_name">

                <label>Mother’s Occupation</label>
                <input type="text" name="mother_occupation">
            </fieldset>

            <fieldset>
                <legend>Education & Profession</legend>
                <label>Education</label>
                <input type="text" name="education">

                <label>Institution</label>
                <input type="text" name="institution">

                <label>Profession</label>
                <input type="text" name="profession">

                <label>Income Range</label>
                <input type="text" name="income_range">
            </fieldset>

            <fieldset>
                <legend>Contact</legend>
                <label>Email</label>
                <input type="email" name="email">

                <label>Phone</label>
                <input type="text" name="phone">

                <label>Address</label>
                <textarea name="address"></textarea>
            </fieldset>

            <fieldset>
                <legend>Partner Preferences</legend>
                <label>Preferred Age Range</label>
                <input type="number" name="pref_age_from" placeholder="From"> -
                <input type="number" name="pref_age_to" placeholder="To">

                <label>Preferred Religion</label>
                <input type="text" name="pref_religion">

                <label>Preferred Profession</label>
                <input type="text" name="pref_profession">
            </fieldset>

            <fieldset>
                <legend>Profile Photo</legend>
                <input type="file" name="profile_photo" accept="image/*">
            </fieldset>

            <button type="submit" class="btn btn-crimson">Save Biodata</button>
        </form>
    </div>

    <?php include "../components/footer.php"; ?>
</body>

</html>