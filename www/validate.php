<?php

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
        $this->validateType();
        $this->validateAttributes();
        return $this->errors;
    }
    //validate sku
    private function validateSku()
    {
        $val = trim($this->data['sku']);
        include 'config.php';
        include 'connect.php';

        $sql = "SELECT sku FROM `products`";
        $result = mysqli_query($conn,$sql);
        if($result){

            while($row = mysqli_fetch_assoc($result)){
                $sku = $row['sku'];
                if($sku == $val)
                {
                    $this->addError('sku',"SKU already exists");
                }
            }
        }

        if(empty($val)){
            $this->addError('sku','SKU cannot be empty');
        } else{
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
        } else{
            if(!preg_match('/^[a-zA-Z0-9]{1,30}$/', $val)){
                $this->addError('name',"Name must be alphanumeric");
            }
        }
    }
    //validate price
    private function validatePrice()
    {
        $val = trim($this->data['price']);

        if(empty($val)){
            $this->addError('price','Price cannot be empty');
        } else{
            if(!preg_match('/^[0-9]{1,30}$/', $val)){
                $this->addError('price',"Price must be numeric");
            }
        }

    }

    
    //validate type
    private function validateType()
    {
        $val = trim($this->data['type']);

        
    }
    //validate attributes
    private function validateAttributes()
    {   
        if($this->data['productType'] == 'dvd'){
            //echo "you have dvd selected";
            $val = trim($this->data['size']);

        if(empty($val)){
            $this->addError('size','Size cannot be empty');
        } else{
            if(!preg_match('/^[0-9]{1,30}$/', $val)){
                $this->addError('size',"Size must be numeric");
            }
        }
        }
        elseif($this->data['productType'] == 'book'){
            //echo "you have book selected";
            $val = trim($this->data['weight']);

        if(empty($val)){
            $this->addError('weight','Weight cannot be empty');
        } else{
            if(!preg_match('/^[0-9]{1,30}$/', $val)){
                $this->addError('weight',"Weight must be numeric");
            }
        }
        }
        elseif($this->data['productType'] == 'furniture'){
            //echo "YOu have furniture selected";
            $val1 = trim($this->data['height']);
            $val2 = trim($this->data['width']);
            $val3 = trim($this->data['length']);

        if(empty($val1)){
            $this->addError('height','Height cannot be empty');
        } else{
            if(!preg_match('/^[0-9]{1,30}$/', $val1)){
                $this->addError('height',"Height must be numeric");
            }
        }
        if(empty($val2)){
            $this->addError('width','Width cannot be empty');
        } else{
            if(!preg_match('/^[0-9]{1,30}$/', $val2)){
                $this->addError('width',"Width must be numeric");
            }
        }
        if(empty($val3)){
            $this->addError('length','Length cannot be empty');
        } else{
            if(!preg_match('/^[0-9]{1,30}$/', $val3)){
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