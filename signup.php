<?php

    session_start();
    require_once 'config/db.php';

    if (isset($_POST['signup'])) {
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $c_password = $_POST['c_password'];
        $urole = 'user';

        if (empty($firstname)){
            $_SESSION['error'] = 'Please enter your name';
            header("location: indexRegister.php");
        } else if (empty($lastname)) {
            $_SESSION['error'] = 'Please enter your last name';
            header("location: indexRegister.php");
        } else if (empty($email)) {
            $_SESSION['error'] = 'Please enter your email';
            header("location: indexRegister.php");
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Invalid email format';
            header("location: indexRegister.php");
        } else if (empty($password)) {
            $_SESSION['error'] = 'Please enter your password';
            header("location: indexRegister.php");
        } else if (strlen($_POST['password']) > 12 || strlen($_POST['password']) < 4) {
            $_SESSION['error'] = 'Password must be between 4 and 12 characters long';
            header("location: indexRegister.php");
        } else if (empty($c_password)) {
            $_SESSION['error'] = 'Please confirm your password';
            header("location: indexRegister.php");
        } else if ($password != $c_password) {
            $_SESSION['error'] = 'Password mismatch';
            header("location: indexRegister.php");
        } else {
            try {

                $checkemail = $conn->prepare("SELECT email FROM users WHERE email = :email");
                $checkemail->bindParam(":email" , $email);
                $checkemail->execute();
                $row = $checkemail->fetch(PDO::FETCH_ASSOC);

                if ($row && $row['email'] == $email) {
                    $_SESSION['warning'] = "This email address is already in the system <a href='signin.php'> Please click here to </a> Login";
                    header("location: indexRegister.php");
                } else if (!isset($_SESSION['error'])) {
                    $passwordHash = password_hash($password , PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO users(fname, lname, email, password , urole)
                    VALUES(:firstname , :lastname , :email , :password , :urole)");
                    $stmt->bindParam(":firstname", $firstname);
                    $stmt->bindParam(":lastname", $lastname);
                    $stmt->bindParam(":email", $email);
                    $stmt->bindParam(":password", $passwordHash);
                    $stmt->bindParam(":urole", $urole);
                    $stmt->execute();
                    $_SESSION['success'] = "You have successfully applied for membership!! <a href='signin.php' class='alert-link'>Please click here to </a> Login";
                    header("location: indexRegister.php");
                } else {
                     $_SESSION['error'] = "Something went wrong";
                    header("location: indexRegister.php");
                }

            } catch(PDOException $e){
                echo $e->getMessage();

            }
        }
    
    }


?>