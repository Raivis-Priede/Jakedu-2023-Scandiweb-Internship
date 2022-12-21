<?php
    include 'config.php';
    $conn = new mysqli(dbhost, dbuser, dbpassword, dbname);

    if ($conn->connect_error) {
        die("Connection failed: "
            . $conn->connect_error);
    }