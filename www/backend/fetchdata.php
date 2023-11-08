<?php
include 'database.php';
$database = new Database();
$data = $database->getAllProducts();
echo json_encode($data);
