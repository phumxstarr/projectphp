<?php
require('dbconnect.php');
session_start();
if (!isset($_SESSION['userlogin'])) {
    header("Location: signin.php");
    exit();
}




$sql = "SELECT * FROM employee ORDER BY fname ASC";
$result = mysqli_query($con , $sql);
$count = mysqli_num_rows($result);
$order = 1;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>ข้อมูลพนักงาน</title>
</head>
<body>
    <div class="container mt-4 text-center">
        <h2 class="mb-4">All employee Data</h2>
        <hr>
        <?php if ($count > 0) {?>
        <form action="searchData.php" method="POST">
            <label class="fs-3">Searh employee</label>
            <input type="text" name="empname" placeholder="Enter employee name" class="form-control">
            <input type="submit" value="search" class="btn btn-primary my-2">
        </form>
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Id</th>
                    <th>First name</th>
                    <th>Last name</th>
                    <th>Department</th>
                    <th>Salary</th>
                    <th>Edit data</th>
                    <th>Delete Data</th>
                    <th>Delete more Data</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_object($result)) {?>
                    <tr>
                        <td><?php echo $order++ ?></td>
                        <td><?php echo $row -> fname ?></td>
                        <td><?php echo $row -> lname ?></td>
                        <td><?php echo $row -> department ?></td>
                        <td><?php echo $row -> salary ?></td>
                        <td>
                           <a href="editQureyString.php?id=<?php echo $row -> id; ?>" 
                           class="btn btn-warning" onclick="return confirm('Do you want to edit this?')">Edit</a>
                        </td>
                        <td>
                           <a href="deleteQureyString.php?id=<?php echo $row -> id; ?>" 
                           class="btn btn-danger" onclick="return confirm('Do you want to delete this?')">Delete</a>
                        </td>
                    <form action="multipleDelete.php" method="POST">
                            <td>
                                <input type="checkbox" name="idcheck[]" 
                                class="form-check-input" value="<?php echo $row -> id; ?>">
                            </td>
                    </tr>
                        <?php }?>
                    </tbody>
                </table>
                <?php } else {?>
                    <div class="alert alert-danger">
                        <b>No  Employee Data</b>
                    </div>
                <?php }?>
                <a href="insertForm.php" class="btn btn-primary">Add employee page</a>
                <?php if($count > 0) {?>
                    <input type="submit" value="Delete more data" class="btn btn-danger" 
                    onclick="return confirm('Do you want to delete this?')">
                </form> 
                <button class="btn btn-primary" onclick="checkAll()">Select ALL</button>
                <button class="btn btn-warning" onclick="uncheckAll()">Cancel</button>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            <?php }?>

        </div>
        
    <script>
        function checkAll() {
            var form_ele = document.forms[1].length;
            for(i = 0; i < form_ele + 1 ; i++) {
                document.forms[1].elements[i].checked = true;
            }
        }

        function uncheckAll() {
            var form_ele = document.forms[1].length;
            for(i = 0; i < form_ele + 1 ; i++) {
                document.forms[1].elements[i].checked = false;
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>