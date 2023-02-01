<?php

    include 'config.php';
    try{
        $con = new PDO('mysql:host=localhost;dbname=scandiweb',dbuser,dbpassword);
        $con->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        return $con;
    } catch(PDOException $e) {
        echo "connnection failed: " . $e->getMessage();
    }