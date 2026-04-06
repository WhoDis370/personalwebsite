<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" 
integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" 
crossorigin="anonymous" referrerpolicy="no-referrer" />


<div class="container">

<?php
    $welcome = "Insert password to access admin page";
    $label = "Password";
    $submit = "Submit";
    $incorrect = "Incorrect password. Please try again.";
?>

<?php
    echo "<h3 class='text-center' style='font-size: 36px; margin: 20px 0;'>" . $welcome . "</h3>";
    if (isset($_POST['submit'])) {
        $password = $_POST['Password'];

        if ($password === "admin123") {
            header("Location: admin.php");
            exit();
        } else {
            echo "<h3 class='text-center' style='font-size: 24px; margin-top: 20px; color: red;'>" . $incorrect . "</h3>";
        }
    }
?>

<?php
    echo "<div class='mb-3'>";
    echo "<form action='' method='post' style='width:50vw; min-width:300px; margin:auto; margin-top: 20px;'>";

    echo "<label class='form-label'>" . $label . ":</label>";
    echo "<input type='text' class='form-control' name='" . $label . "'>";
    

    echo "<button type='submit' class='btn btn-primary mt-3' name='submit'>" . $submit . "</button>";
    echo "</form>";
    echo "</div>";
?>

</div>