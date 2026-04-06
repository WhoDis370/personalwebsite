<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" 
integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" 
crossorigin="anonymous" referrerpolicy="no-referrer" />

<?php
    $col = array("ID", "Name", "Email", "Message", "Priority", "Delete?");
    $back = "Back";
?>
<?php
    echo "<div class='container'>";
        echo "<table class='table table-hover text-center'>";
            echo "<thead class='table-dark'>";
                echo"<tr>";
                foreach ($col as $c) {
                    echo "<th scope='col'>" . $c . "</th>";
                }
                echo"</tr>";
            echo "</thead>";
            echo "<tbody>";
                    
            include "db_conn.php";

            $sql = "SELECT * FROM `contacters`";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {          
                echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['message'] . "</td>";
                    echo "<td><input type='checkbox' name='priority[" . $row['id'] . "]'></td>";
                    echo "<td><a href='delete.php?id=" . $row['id'] . "' class='link-dark'><i class='fa-solid fa-trash fs-5'></i></a></td>";
                    echo "</tr>";      
                }
            echo "</tbody>";
        echo "</table>";
        echo "<a href='contactme.php' class='btn btn-dark mb-3'>" . $back . "</a>";
    echo"</div>";
?>
