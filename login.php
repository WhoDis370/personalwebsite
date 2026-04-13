<?php
session_start();
include "db_conn.php";
$admin_email = $password = $err_msg = '';
$remember = "";

if (isset($_POST['submit'])) {
    $admin_email = trim($_POST['admin_email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if (isset($_POST['remember'])) {
        $remember = $_POST['remember'];
    }
    
    $password = md5($password);
    $sql = "SELECT * FROM users WHERE admin_email='$admin_email' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $_SESSION['name'] = $row['name'];
        $_SESSION['admin_email'] = $admin_email;

        if (isset($_POST['remember'])) {
            $remember = $_POST['remember'];
            setcookie("remember_admin_email", $admin_email, time() + 3600*24*365);
            setcookie("remember", $remember, time() + 3600*24*365);
        }
        else {
            setcookie("remember_admin_email", "", time() - 36000);
            setcookie("remember", "", time() - 36000);
        }
        header("Location: admin123.php");
    }
    else {
        $err_msg = "Incorrect email or password.";
    }
}

$mainTitle = "Login";
$labels = ["Email", "Password", "Remember Me"];
$loginbutton = "Login";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($mainTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container fade-in-up">

  <h1 class="admin-title"><?= htmlspecialchars($mainTitle) ?></h1>

  <form method="POST" class="login-form" action = "login.php">

    <?php if ($err_msg): ?>
      <div class="form-error"><?= htmlspecialchars($err_msg) ?></div>
    <?php endif; ?>

    <div class="form-group">
      <label><?= htmlspecialchars($labels[0]) ?></label>
      <input type="email" name="admin_email" id="admin_email" value="<?php if(!empty($admin_email)) { echo $admin_email; }  
      elseif (isset($_COOKIE['remember_admin_email'])) { echo $_COOKIE['remember_admin_email']; } ?>" placeholder="Enter your email" required>
    </div>

    <div class="form-group">
      <label><?= htmlspecialchars($labels[1]) ?></label>
      <input type="password" name="password" id="password" value="<?= htmlspecialchars($password) ?>" placeholder="Enter your password" required>
    </div>
    <div class="form-remember">
      <input type="checkbox" name="remember" id="remember" <?php if (!empty($remember)) { ?> checked <?php } elseif(isset($_COOKIE['remember'])) { ?> checked <?php } ?>>
      <label for="remember"><?= htmlspecialchars($labels[2]) ?></label>
    </div>

    <button type="submit" name="submit" class="btn-primary"><?= htmlspecialchars($loginbutton) ?></button>
  </form>
</div>
</body>
</html>
