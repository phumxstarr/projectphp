<?php
    $servername = "sql102.infinityfree.com";
    $username   = "if0_39921999";        
    $password   = "JVbgZPNZe2"; 
    $dbname     = "if0_39921999_xstardb2";    

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->exec("SET NAMES utf8mb4");
        //echo "✅ Connected successfully!";
    } catch(PDOException $e) {
        die("❌ Connection failed: " . $e->getMessage());
    }
?>
