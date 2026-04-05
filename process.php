<?php

// ---------- 1. Initialise ----------
$errors = []; // Collect validation errors

// ---------- 2. Retrieve & Trim Input ----------
$full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$contact = isset($_POST['contact']) ? trim($_POST['contact']) : '';
$gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
$dob = isset($_POST['dob']) ? trim($_POST['dob']) : '';
$session = isset($_POST['session']) ? trim($_POST['session']) : '';
$comments = isset($_POST['comments']) ? trim($_POST['comments']) : '';

// ---------- 3. Validate Each Field ----------

// Full Name – must not be empty
if (empty($full_name)) {
  $errors[] = "Full Name is required.";
}

// Email – must not be empty AND must be a valid format
if (empty($email)) {
  $errors[] = "Email Address is required.";
}
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $errors[] = "Email Address is not in a valid format.";
}

// Contact Number – must not be empty, digits only, exactly 10 digits
if (empty($contact)) {
  $errors[] = "Contact Number is required.";
}
elseif (!ctype_digit($contact)) {
  $errors[] = "Contact Number must contain only digits.";
}
elseif (strlen($contact) !== 10) {
  $errors[] = "Contact Number must be exactly 10 digits.";
}

// Gender – must not be empty
if (empty($gender)) {
  $errors[] = "Gender selection is required.";
}

// Date of Birth – must not be empty
if (empty($dob)) {
  $errors[] = "Date of Birth is required.";
}

// Session Preference – must not be empty
if (empty($session)) {
  $errors[] = "Session Preference is required.";
}

// File Upload – must be present and must be PDF, JPG, or PNG
if (!isset($_FILES['file_upload']) || $_FILES['file_upload']['error'] === UPLOAD_ERR_NO_FILE) {
  $errors[] = "File upload is required.";
}
elseif ($_FILES['file_upload']['error'] !== UPLOAD_ERR_OK) {
  $errors[] = "An error occurred during file upload. Please try again.";
}
else {
  // Get file extension (lowercase) and validate
  $allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png'];
  $file_name = $_FILES['file_upload']['name'];
  $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

  if (!in_array($file_ext, $allowed_extensions)) {
    $errors[] = "Uploaded file must be a PDF, JPG, or PNG.";
  }
}

// Comments – must not be empty
if (empty($comments)) {
  $errors[] = "Comments field is required.";
}

// ---------- 4. Output ----------
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registration Result – Tech Conference</title>
  <link rel="stylesheet" href="styles.css" />
</head>

<body>

  <p class="page-title">Tech Conference Registration</p>
  <p class="page-subtitle">Registration Result</p>

  <div class="card">

    <?php if (!empty($errors)): ?>
    <!-- ---- Validation Errors ---- -->
    <div class="message error">
      <strong>Please fix the following errors:</strong>
      <ul>
        <?php foreach ($errors as $error): ?>
        <li>
          <?php echo htmlspecialchars($error); ?>
        </li>
        <?php
  endforeach; ?>
      </ul>
    </div>
    <a href="index.html" class="btn-submit" style="text-align:center; text-decoration:none; display:block;">
      &larr; Go Back &amp; Fix Errors
    </a>

    <?php
else: ?>
    <!-- ---- Success ---- -->
    <div class="message success">
      &#10003; Event registration completed successfully!
    </div>
    <a href="index.html" class="btn-submit" style="text-align:center; text-decoration:none; display:block;">
      Register Another Attendee
    </a>
    <?php
endif; ?>

  </div>

</body>

</html>