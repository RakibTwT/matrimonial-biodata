<?php
require_once "config/init.php";
require_once "config/auth_check.php";

include "components/head.php";
include "components/navbar.php";
include "components/flash.php";
?>

<div class="container mt-4">
    <h2>Documents</h2>
    <p class="text-muted">Upload additional documents (optional)</p>
    <form action="upload_doc.php" method="POST" enctype="multipart/form-data" class="harvard-form">
        <label for="doc">Choose file</label>
        <input type="file" name="doc" id="doc" required>
        <button type="submit">Upload</button>
    </form>
</div>

<?php include "components/footer.php"; ?>