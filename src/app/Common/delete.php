<?php

use Model\Database;

include 'Database.php';
if(isset($_POST['btn_delete'])){
    $db = new Database();
    $all_sku = $_POST['selected'];

    if($all_sku == 0){
        header('location:/');
    } 
    foreach($all_sku as $val)
    {
        $delete = $db->delete($val);
    }
    
    if($delete){
        header('location:/');
    }
    else{
        die();
    }
}