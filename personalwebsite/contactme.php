<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" 
integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" 
crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="container">

    <?php
        $title = "Contact Me!";
        $labels = array("Name", "Email", "Message");
        $thankyou = "Thank you for contacting me!";
        $submit = "Submit";
        $back = "Back";
        $login = "Admin Login";
        $warning = "Please enter the captcha: ";
        $verified = "Captcha verified!";
    ?>

    <?php
        echo "<h3 class='text-center' style='font-size: 36px; margin-top: 20px;'>" . $title . "</h3>";
        echo "<form action='' method='post' style='width:50vw; min-width:300px; margin:auto; margin-top: 20px;'>";
        echo "<div class='mb-3'>";

        foreach ($labels as $label) {
            echo "<label class='form-label'>" . $label . ":</label>";
            if ($label == "Message") {
                echo "<textarea class='form-control' rows='5' name='message'></textarea>";
            } else {
                echo "<input type='text' class='form-control' name='" . strtolower($label) . "'>";
            }
        }

        echo "<button type='submit' class='btn btn-primary mt-3' name='submit'>" . $submit . "</button>";
        echo "<a href='introduction.php' class='btn btn-secondary mt-3 ms-2'>" . $back . "</a>";
        echo "</div>";
        echo "</form>";

        echo "<a href='login.php' class='btn btn-link d-block mx-auto mt-3'>" . $login . "</a>";

    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</div>

<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['captcha_code'])) {
    $_SESSION['captcha_code'] = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6);
}

$name = '';
$email = '';
$message = '';
$statusMessage = '';
$statusClass = '';

if (isset($_POST['submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $captchaInput = trim($_POST['captcha'] ?? '');

    if ($captchaInput === $_SESSION['captcha_code']) {
        $stmt = mysqli_prepare($conn, "INSERT INTO `contacters` (`name`, `email`, `message`) VALUES (?, ?, ?)");

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $message);
            $executed = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($executed) {
                $statusMessage = $thankyou;
                $statusClass = 'text-success';
                $name = $email = $message = '';
                $_SESSION['captcha_code'] = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6);
            } else {
                $statusMessage = 'Database error: ' . mysqli_error($conn);
                $statusClass = 'text-danger';
            }
        } else {
            $statusMessage = 'Database error: ' . mysqli_error($conn);
            $statusClass = 'text-danger';
        }
    } else {
        $statusMessage = 'Captcha verification failed. Please try again.';
        $statusClass = 'text-danger';
        $_SESSION['captcha_code'] = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6);
    }
}
?>