<?php 
require('dbconnect.php');

$id = $_GET["id"];
$sql = "SELECT * FROM employee WHERE id = $id";
$result = mysqli_query($con , $sql);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Edit employee data</title>
</head>
<body>

    <div class="container mt-5">
        <h1 class="text-center">Edit employee</h1>
        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row["id"];?>">
            <div class="form-group my-3">
                <label for="firstname" class="fs-4">First Name : </label>
                <input class="form-control" type="text" name="fname" value="<?php echo $row["fname"];?>">
            </div>
            <div class="form-group my-3">
                <label for="lastname" class="fs-4">Last Name : </label>
                <input class="form-control" type="text" name="lname" value="<?php echo $row["lname"];?>">
            </div>
            <div class="form-group my-3">
                <label for="department" class="fs-4">Department : </label>
                <input class="form-control" type="text" name="department" value="<?php echo $row["department"];?>">
            </div>
            <div class="form-group my-3">
                <label for="salary" class="fs-4">Salary : </label>
                <input class="form-control" type="text" name="salary" value="<?php echo $row["salary"];?>">
            </div>
            <div class="text-center">
                <input type="submit" class="btn btn-success" value="Update Data">
                <input type="reset" class="btn btn-danger">
                <a href="index.php" class="btn btn-primary">Back to home</a>
            </div>
        </form>
    </div>

</body>
</html>