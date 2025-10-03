<?php
// ================= FORM LOGIC ================= //
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstName = trim($_POST["first_name"]);
    $lastName  = trim($_POST["last_name"]);
    $username  = trim($_POST["username"]);
    $email     = trim($_POST["email"]);
    $password  = $_POST["password"];
    $confirm   = $_POST["confirm_password"];
    $avatar    = $_FILES["avatar"] ?? null;

    // Validation
    if (!$firstName || !$lastName || !$username || !$email || !$password || !$confirm) {
        $message = "All fields are required.";
        $messageType = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
        $messageType = "error";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";
        $messageType = "error";
    } else {
        // Handle avatar upload
        $avatarPath = "";
        if ($avatar && $avatar["error"] === UPLOAD_ERR_OK) {
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $fileName = time() . "_" . basename($avatar["name"]);
            $targetFile = $uploadDir . $fileName;

            if (move_uploaded_file($avatar["tmp_name"], $targetFile)) {
                $avatarPath = $targetFile;
            } else {
                $message = "Avatar upload failed.";
                $messageType = "error";
            }
        }

        // If no upload error, success
        if ($messageType !== "error") {
            // 👉 Normally, insert into database here
            $message = "Account created successfully for <strong>$username</strong>!";
            $messageType = "success";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up | Blog Website</title>
  <!-- stylesheet -->
  <link rel="stylesheet" href="style.css">
  <!-- icons -->
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.2.0/css/line.css">
  <!-- fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

<section class="form__section">
  <div class="container form__section-container">
    <h2>Sign Up</h2>

    <?php if ($message): ?>
      <div class="alert__message <?= $messageType ?>">
        <p><?= $message ?></p>
      </div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
      <input type="text" name="first_name" placeholder="First Name" value="<?= $_POST['first_name'] ?? '' ?>">
      <input type="text" name="last_name" placeholder="Last Name" value="<?= $_POST['last_name'] ?? '' ?>">
      <input type="text" name="username" placeholder="UserName" value="<?= $_POST['username'] ?? '' ?>">
      <input type="email" name="email" placeholder="Email" value="<?= $_POST['email'] ?? '' ?>">
      <input type="password" name="password" placeholder="Create Password">
      <input type="password" name="confirm_password" placeholder="Confirm Password">

      <div class="form__control">
        <label for="avatar">User Avatar</label>
        <input type="file" id="avatar" name="avatar">
      </div>

      <button type="submit" class="btn">Sign Up</button>
      <small>Already have an account? <a href="signin.php">Sign In</a></small>
    </form>
  </div>
</section>

</body>
</html>
