<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" 
integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" 
crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="container">

<?php
    $welcome = "Welcome to my website!";
    $aboutme = "About Me";
    $contact = "Contact Me!";
?>

<?php
    echo "<h3 class='text-center' style='font-size: 72px; margin: 20px 0;'>" . $welcome . "</h3>";
    echo "<a href='aboutme.php' class='btn btn-primary d-block mx-auto' style='width: 150px; margin-top: 20px;'>" . $aboutme . "</a>";
    echo "<a href='contactme.php' class='btn btn-primary d-block mx-auto' style='width: 150px; margin-top: 20px;'>" . $contact . "</a>";
?>

</div>