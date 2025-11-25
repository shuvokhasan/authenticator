<?php

    //Host
    $host = "localhost";

    //Database Name
    $dbname = "authenticator";

    //Database User Name
    $dbUser = "root";

    //Database Password
    $dbPass = "";

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname;", $dbUser, $dbPass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }

    //Checks Connection to DB
    if($conn == true){
        // echo "Database Connected";
    } else {
        echo "Database Connection Error";
    }

?>