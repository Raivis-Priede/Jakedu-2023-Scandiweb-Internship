<?php

use Model\Database;

class Validate
{  
    private $data;
    private $errors = [];
    private static $fields = ['sku','name','price','productType'];

    public function __construct($post_data)
    {
        $this->data = $post_data;
    }
    //validate form
    public function validateForm()
    {
        foreach(self::$fields as $field){
            if(!array_key_exists($field, $this->data)){
                trigger_error("$field is not present in data");
                return;
            }
        }
        $this->validateSku();
        $this->validateName();
        $this->validatePrice();
        $this->validateAttributes();
        return $this->errors;
    }
    //validate sku
    private function validateSku()
    {
        $val = trim($this->data['sku']);
        
        require_once 'Database.php';
        $db = new Database();
        $conn = $db->connect();
        $sql = $conn->prepare("SELECT sku FROM `products` WHERE sku = ?");
        $sql->execute([$val]);
        $result = $sql->rowCount();
        
        if($result > 0){
             $this->addError('sku',"SKU already exists");
        }
        if(empty($val)){
            $this->addError('sku','SKU cannot be empty');
        } 
        else{
            if(!preg_match('/^[a-zA-Z0-9]{4,12}$/', $val)){
                $this->addError('sku',"SKU must be 4 - 12 chars & alphanumeric");
            }
        }
    }
    //validate name
    private function validateName()
    {
        $val = trim($this->data['name']);
        if(empty($val)){
            $this->addError('name','Name cannot be empty');
        }
        else{
            if(!preg_match('/^[a-zA-Z0-9]{1,30}$/', $val)){
                $this->addError('name',"Name must be alphanumeric");
            }
        }
    }
    //validate price
    private function validatePrice()
    {
        $val = trim($this->data['price']);
        $valRounded = round($val, 2);
        if(empty($valRounded)){
            $this->addError('price','Price cannot be empty');
        }
        else{
            if(!preg_match('#^\d+(?:\.\d{1,2})?$#', $valRounded)){
                $this->addError('price',"Price must be numeric");
            }
        }
    }
    //validate attributes
    private function validateAttributes()
    {   
        if($this->data['productType'] == 'dvd'){

            $val = trim($this->data['size']);
            $valRounded = round($val, 2);
            if(empty($valRounded)){
                $this->addError('size','Size cannot be empty');
            }
            else{
                if(!preg_match('/^[0-9]{1,30}$/', $valRounded)){
                    $this->addError('size',"Size must be numeric");
                }
            }
        }
        elseif($this->data['productType'] == 'book'){

            $val = trim($this->data['weight']);
            $valRounded = round($val, 2);
            if(empty($valRounded)){
                $this->addError('weight','Weight cannot be empty');
            }
            else{
                if(!preg_match('/^[0-9]{1,30}$/', $valRounded)){
                    $this->addError('weight',"Weight must be numeric");
                }
            }
        }
        elseif($this->data['productType'] == 'furniture'){

            $val1 = trim($this->data['height']);
            $valRounded1 = round($val1, 2);
            $val2 = trim($this->data['width']);
            $valRounded2 = round($val2, 2);
            $val3 = trim($this->data['length']);
            $valRounded3 = round($val3, 2);

            if(empty($valRounded1)){
                $this->addError('height','Height cannot be empty');
            }
            else{
                if(!preg_match('/^[0-9]{1,30}$/', $valRounded1)){
                    $this->addError('height',"Height must be numeric");
                }
            }
            if(empty($valRounded2)){
                $this->addError('width','Width cannot be empty');
            }
            else{
                if(!preg_match('/^[0-9]{1,30}$/', $valRounded2)){
                    $this->addError('width',"Width must be numeric");
                }
            }
            if(empty($valRounded3)){
                $this->addError('length','Length cannot be empty');
            }
            else{
                if(!preg_match('/^[0-9]{1,30}$/', $valRounded3)){
                    $this->addError('length',"Length must be numeric");
                }
            }
        }
    }
    //
    private function addError($key, $val)
    {
        $this->errors[$key] = $val;
    }
    
}