<?php
include "db_conn.php";
$id = $_GET['id'];
$sql = "DELETE FROM `contacters` WHERE id=$id";
$result = mysqli_query($conn, $sql);
if ($result){
    header("Location: admin.php");
} else {
    echo "Failed :" . mysql_error($conn);
}
?>