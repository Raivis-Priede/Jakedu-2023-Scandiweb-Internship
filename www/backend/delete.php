<?php
include 'config.php';
include 'connect.php';

if(isset($_POST['btn_delete'])){
    $all_sku = $_POST['selected'];

    if($all_sku == 0){
        header('location:/list.php');
    }

    $extract_sku = implode(', ', $all_sku);
    
    

    foreach($all_sku as $val)
    {
        $sql = "DELETE FROM `products`where sku = '$val'";
        $result = mysqli_query($conn, $sql);
    }

    
    if($result){
        header('location:/list.php');
    }
    else{
        die(mysqli_error($conn));
    }
}
