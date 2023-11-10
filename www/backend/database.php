<?php
class Database
{
    public function connect()
    {
        include 'config.php';
        $dsn = "mysql:host=".dbhost.";dbname=".dbname;
        try{
            $con = new PDO($dsn,dbuser,dbpassword);
            $con->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            return $con;
        } catch(PDOException $e) {
            echo "connnection failed: " . $e->getMessage();
        }
    }
    //Setter and getters

    //sku
    public function setSku($sku)
    {
        $this->sku = $sku;
    }

    public function getSku()
    {
        return $this->sku;
    }
    //name
    public function setName($name)
    {
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }
    //price
    public function setPrice($price)
    {
        $this->price = $price;
    }

    public function getPrice()
    {
        return $this->price;
    }
    //type
    public function setType($type)
    {
        $this->type = $type;
    }
    
    public function getType()
    {
        return $this->type;
    }
    //attribute
    public function setAttribute($attribute)
    {
        $this->attribute = $attribute;
    }
    public function getAttribute()
    {
        return $this->attribute;
    }

    // End of setters and getters

    public function insert()
    {
        $conn = $this->connect();
        $sql = $conn->prepare("INSERT INTO `products` (sku,name,price,type,attribute) VALUES(:sku, :name, :price, :type, :attribute)");
        $sql->bindParam(':sku', $this->sku);
        $sql->bindParam(':name', $this->name);
        $sql->bindParam(':price', $this->price);
        $sql->bindParam(':type', $this->type);
        $sql->bindParam(':attribute', $this->attribute);
        $sql->execute();
        header('location:/');
    }
    public function delete($id)
    {
        $conn = $this->connect();
        $sql = $conn->prepare("DELETE FROM `products`WHERE sku = '$id'");
        $sql->execute();
        return $sql;
    }
}