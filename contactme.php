<?php
session_start();
include "db_conn.php";

function generateCaptcha() {
  return substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6);
}

if (!isset($_SESSION['captcha_code'])) {
  $_SESSION['captcha_code'] = generateCaptcha();
}

$name = '';
$contact_email = '';
$message = '';
$statusMessage = '';
$statusType = '';
$errors = [];

$mainTitle = "Contact Me";
$title = ["Let's start", "a", "conversation."];
$description = "Whether you have a question, want to collaborate, or just want to say hi, feel free to reach out. I look forward to hearing from you!";
$details = [
  "Location", "Pampanga, Philippines",
  "Email", "kylecontreras1227@gmail.com",
  ["Social", "Twitter", "Instagram", "Facebook"]
];
$labels = ["Name", "Email", "Message", "Enter CAPTCHA", "Send Message"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $name = trim($_POST['name'] ?? '');
  $contact_email = trim($_POST['contact_email'] ?? '');
  $message = trim($_POST['message'] ?? '');
  $captchaInput = trim($_POST['captcha'] ?? '');

  if ($name === '') {
    $errors['name'] = "Name is required";
  }

  if (!filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
    $errors['contact_email'] = "Invalid email";
  }

  if ($message === '') {
    $errors['message'] = "Message is required";
  }

  if ($captchaInput !== $_SESSION['captcha_code']) {
    $errors['captcha'] = "Incorrect CAPTCHA";
  }

  if (empty($errors)) {

    $stmt = mysqli_prepare($conn, "INSERT INTO contacters (name, contact_email, message) VALUES (?, ?, ?)");

    if ($stmt) {
      mysqli_stmt_bind_param($stmt, "sss", $name, $contact_email, $message);

      if (mysqli_stmt_execute($stmt)) {
        $statusMessage = "Message sent successfully!";
        $statusType = "success";

        // Reset fields
        $name = $contact_email = $message = '';
      } else {
        $statusMessage = "Database error. Please try again.";
        $statusType = "error";
      }

      mysqli_stmt_close($stmt);
    } else {
      $statusMessage = "Database preparation failed.";
      $statusType = "error";
    }

    $_SESSION['captcha_code'] = generateCaptcha();
  } else {
    $statusMessage = "Please fix the errors below.";
    $statusType = "error";

    $_SESSION['captcha_code'] = generateCaptcha();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($mainTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

  <div class="contact-grid">

    <div class="contact-info fade-in-up">
      <h1 class="contact-title">
        <?= htmlspecialchars($title[0]) ?> <br>
        <?= htmlspecialchars($title[1]) ?> <span class="italic text-primary"><?= htmlspecialchars($title[2]) ?></span>
      </h1>

      <p class="contact-description">
        <?= htmlspecialchars($description) ?>
      </p>

      <div class="contact-details">
        <div>
          <h3><?= htmlspecialchars($details[0]) ?></h3>
          <p><?= htmlspecialchars($details[1]) ?></p>
        </div>

        <div>
          <h3><?= htmlspecialchars($details[2]) ?></h3>
          <a href="mailto:<?= htmlspecialchars($details[3]) ?>">
            <?= htmlspecialchars($details[3]) ?>
          </a>
        </div>

        <div>
          <h3><?= htmlspecialchars($details[4][0]) ?></h3>
          <div class="social-links">
            <a href="#"><?= htmlspecialchars($details[4][1]) ?></a>
            <a href="#"><?= htmlspecialchars($details[4][2]) ?></a>
            <a href="#"><?= htmlspecialchars($details[4][3]) ?></a>
          </div>
        </div>
      </div>
    </div>

    <div class="contact-form-wrapper fade-in-up delay-100">

      <?php if ($statusMessage): ?>
        <div class="<?= $statusType === 'success' ? 'form-success' : 'form-error' ?>">
          <?= htmlspecialchars($statusMessage) ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="contact-form">

        <div class="form-group">
          <label><?= htmlspecialchars($labels[0]) ?></label>
          <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
          <?php if (isset($errors['name'])): ?>
            <p class="error"><?= $errors['name'] ?></p>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label><?= htmlspecialchars($labels[1]) ?></label>
          <input type="email" name="contact_email" value="<?= htmlspecialchars($contact_email) ?>">
          <?php if (isset($errors['contact_email'])): ?>
            <p class="error"><?= $errors['contact_email'] ?></p>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label><?= htmlspecialchars($labels[2]) ?></label>
          <textarea name="message" rows="4"><?= htmlspecialchars($message) ?></textarea>
          <?php if (isset($errors['message'])): ?>
            <p class="error"><?= $errors['message'] ?></p>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label><?= htmlspecialchars($labels[3]) ?></label>

          <div class="captcha-box">
            <span class="captcha-code"><?= $_SESSION['captcha_code'] ?></span>
          </div>

          <input type="text" name="captcha" placeholder="Enter code above">

          <?php if (isset($errors['captcha'])): ?>
            <p class="error"><?= $errors['captcha'] ?></p>
          <?php endif; ?>
        </div>

        <button type="submit" name="submit" class="btn-submit">
          <?= htmlspecialchars($labels[4]) ?>
        </button>

      </form>

    </div>

  </div>

</div>

</body>
</html>