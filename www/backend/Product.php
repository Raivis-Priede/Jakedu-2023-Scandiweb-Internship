<?php
class Product extends Database
{
    public function getAllElements()
    {
        $data = array();
        $conn = $this->connect();
        $sql="SELECT * from `products`";
        $query = $conn->prepare($sql);
        $query->execute();


        while($row = $query->fetch()){
            $data[] = $row;
            echo $data;
        } 
        return json_encode($data);
    }
}