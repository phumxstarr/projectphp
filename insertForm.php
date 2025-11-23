<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>บันทึกข้อมูลพนักงาน</title>
</head>
<body>
    <div class="container mt-5">
    <h2 class="text-center">Employee data record form</h2>
    <form action="showData.php" method="POST" class="form-group my-3">
        <div class="form-group my-3">
            <label for="fname" class="fs-4">First Name : </label>
            <input type="text" name="fname" class="form-control">
        </div>
        <div class="form-group my-3">
            <label for="lname" class="fs-4">Last Name : </label>
            <input type="text" name="lname" class="form-control">
        </div>
        <div class="form-group my-3">
            <label for="department" class="fs-4">Department : </label>
            <input type="text" name="department" class="form-control">
        </div>
        <div class="form-group my-3"> 
            <label for="salary" class="fs-4">Salary : </label>
            <input type="text" name="salary" class="form-control">
        </div>
        <div class="text-center">
            <input type="submit" value="Save data" class="mt-3 btn btn-success">
            <input type="reset" value="Clear data" class="mt-3 btn btn-warning">
            <a href="index.php" class="mt-3 btn btn-primary">Back to Home</a>
            <a href="logout.php" class="mt-3 btn btn-danger">Logout</a>
        </div>
    </form>
    
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>