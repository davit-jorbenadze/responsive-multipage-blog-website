<?php
// ================= LOGIN LOGIC ================= //
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usernameOrEmail = trim($_POST["username_email"]);
    $password        = $_POST["password"];

    if (!$usernameOrEmail || !$password) {
        $message = "Please enter both username/email and password.";
        $messageType = "error";
    } else {
        // 👉 Normally, you’d check against your DB here
        // Example mock login:
        $validUser = "demo";
        $validEmail = "demo@example.com";
        $validPass = "12345";

        if (($usernameOrEmail === $validUser || $usernameOrEmail === $validEmail) 
            && $password === $validPass) {
            $message = "Login successful! Welcome, <strong>$usernameOrEmail</strong>.";
            $messageType = "success";
            // Example: start session
            // session_start();
            // $_SESSION['user'] = $usernameOrEmail;
            // header("Location: dashboard.php");
            // exit;
        } else {
            $message = "Invalid login credentials.";
            $messageType = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In | Blog Website</title>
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
    <h2>Sign In</h2>

    <?php if ($message): ?>
      <div class="alert__message <?= $messageType ?>">
        <p><?= $message ?></p>
      </div>
    <?php endif; ?>

    <form action="" method="post">
      <input type="text" name="username_email" placeholder="Username or Email" value="<?= $_POST['username_email'] ?? '' ?>">
      <input type="password" name="password" placeholder="Password">
      <button type="submit" class="btn">Sign In</button>
      <small>Don't have an account? <a href="signup.php">Sign Up</a></small>
    </form>
  </div>
</section>

</body>
</html>
