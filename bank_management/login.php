<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Register — User</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <div class="left">
      
      <img src="assets/banking.gif" alt="side GIF" class="side-gif">
      <div class="slogan"></div>
    </div>

      <div class="form-wrapper">
        <h2>Welcome Back</h2>
        <p class="subtext">Please enter your details</p>

        <?php if (!empty($_GET['error'])): ?>
          <div style="color:red; font-size:13px; margin-bottom:12px;">
            <?php echo htmlspecialchars($_GET['error']); ?>
          </div>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="you@example.com" required />

          <label>Password</label>
          <input type="password" name="password" placeholder="Password" required />

          <button class="btn">Continue</button>
        </form>

        <p class="switch-link">
          Don’t have an account? <a href="register.php">Sign up</a>
        </p>
      </div>
    </div>

    
  </div>
</body>
</html>
