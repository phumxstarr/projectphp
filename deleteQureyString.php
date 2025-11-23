<?php 
require('dbconnect.php');

$id = $_GET['id'];
$sql = "DELETE FROM employee WHERE id = $id";
$result = mysqli_query($con , $sql);

if($result) {
    header("location:index.php");
    exit(0);
} else {
    echo "Error <br>".mysqli_error($con);
    echo "<a href='index.php'>Back to home</a>";
}

?>