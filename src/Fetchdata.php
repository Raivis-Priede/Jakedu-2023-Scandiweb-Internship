<?php
//
//use Model\Database;
//
//include 'Database.php';
//class FetchData extends Database
//{
//    public function getAllProducts()
//    {
//        $conn = $this->connect();
//        $sql = "SELECT * FROM products";
//        $stmt = $conn->prepare($sql);
//        $stmt->execute();
//        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
//        return $result;
//    }
//}
//
//// Instantiate the FetchData class
//$fetchData = new FetchData();
//
//// Fetch and output the data as JSON
//$data = $fetchData->getAllProducts();
//echo json_encode($data);