<?php

    session_start();
    require_once 'config/db.php';

    if (isset($_POST['signin'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (empty($email)) {
            $_SESSION['error'] = 'Please enter your email';
            header("location: signin.php");
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Invalid email format';
            header("location: signin.php");
        } else if (empty($password)) {
            $_SESSION['error'] = 'Please enter your password';
            header("location: signin.php");
        } else if (strlen($_POST['password']) > 12 || strlen($_POST['password']) < 4) {
            $_SESSION['error'] = 'Password must be between 4 and 12 characters long';
            header("location: signin.php");
        } else {
            try {

                $checkdata = $conn->prepare("SELECT * FROM users WHERE email = :email");
                $checkdata->bindParam(":email" , $email);
                $checkdata->execute();
                $row = $checkdata->fetch(PDO::FETCH_ASSOC);

                if ($checkdata->rowCount() > 0) {

                    if ($email == $row['email']) {
                        if (password_verify($password, $row['password'])) {
                            if  ($row['urole'] == 'admin') {
                                $_SESSION['adminlogin'] = $row['id'];
                                header("location: admin.php");
                            } else {
                                $_SESSION['userlogin'] = $row['id'];
                                header("location: insertForm.php");
                            }

                        } else {
                            $_SESSION['error'] = 'The password is incorrect';
                            header("location: signin.php");
                        }
                    } else {
                        $_SESSION['error'] = 'The email is incorrect';
                        header("location: signin.php");
                    }
                        
                } else {
                     $_SESSION['error'] = "There is no data in the system";
                    header("location: signin.php");
                }

            } catch(PDOException $e){
                echo $e->getMessage();

            }
        }
    
    }


?>