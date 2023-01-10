<?php
include 'database.php';
if(isset($_POST['btn_delete'])){
    $db = new Database();
    $all_sku = $_POST['selected'];

    if($all_sku == 0){
        header('location:/index.php');
    } 

    foreach($all_sku as $val)
    {
        $delete = $db->delete($val);
    }

    
    if($delete){
        header('location:/index.php');
    }
    else{
        die(mysqli_error($db->connect()));
    }
}