<?php

use Model\Database;

if(isset($_POST['submit'])){
  
  $validation = new Validate($_POST);
  $errors = $validation->validateForm();
  
  if(empty($errors)){
    
    $sku = $_POST['sku'];
    $name = $_POST['name'];
    $price = round($_POST['price'],2);
    $type = $_POST['productType'];
    $attribute;
    switch($type){
      case "dvd":
        $attribute = round($_POST['size'],2) . " mb";
        break;
      case "book":
        $attribute = round($_POST['weight'],2) . " kg";
        break;
      case "furniture":
        $attribute = round($_POST['height'],2) . " x " . round($_POST['width'],2) . " x " . round($_POST['length'],2) . " cm"; 
    }
    $db = new Database();

    $db->setSku($sku);
    $db->setName($name);
    $db->setPrice($price);
    $db->setType($type);
    $db->setAttribute($attribute);

    $db->insert();

  }
  else{
    header("Refresh:0");
    // echo json_encode($errors);
    // exit;
  }
  
}

include "views/add_view.html";