<?php
require('dbconnect.php');

$id = $_POST["id"];
$sql = "DELETE FROM employee WHERE id = $id";
$result = mysqli_query($con , $sql);

if($result) {
    header("location:index.php");
    exit(0);
} else {
    echo "error".mysqli_error($con);
}
?>