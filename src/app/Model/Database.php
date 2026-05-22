<?php

namespace Model;

use Common\Logger;
use Common\Response;
use Exception;
use PDO;

class Database implements DatabaseRepository
{
// maybe chaning it from using connect to using constructor with pdo as a needed component
//otherwise you wont be able to use all the rest of the functions


    public function connect()
    {
        try {
            include 'config.php';
            $dsn = "mysql:host=" . dbhost . ";dbname=" . dbname;
            $con = new PDO($dsn, dbuser, dbpassword);
            $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $con;
        } catch (Exception $exception) {
            (new Logger)->saveException($exception); //for developers
            (new Response)->withMessage("Server error. Can't connect to database"); //for client side


        }
    }

    public function fetchAll(): array
    {
        try {
            $conn = $this->connect();
            $sql = "SELECT * FROM products";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (Exception $exception) {
            (new Logger)->saveException($exception); //for devs
            (new Response)->withMessage("Server error. Can't read products"); //for clients
        }
        return [];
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