<?php


class Database
{
    
    
    public function connect()
    {
        include 'config.php';
        $con = new mysqli(dbhost, dbuser, dbpassword, dbname);
        return $con;

        if ($con->connect_error) {
            die("Connection failed: ". $con->connect_error);
        }
    }
    public function insert($sku, $name,$price, $type, $attribute)
    {
        $conn = $this->connect();
        $sql = "INSERT INTO `products` (sku,name,price,type,attributes) VALUES('$sku','$name','$price','$type','$attribute')";
        $result = mysqli_query($conn,$sql);
        if($result)
        {
          header('location:list.php');
        }
        else
        {
          die(mysqli_error($this->con));
        }
    }
    public function display()
    {
        $conn = $this->connect();
        $sql="SELECT * from `products`";
        $result = mysqli_query($conn,$sql);
        if($result){

            while($row = mysqli_fetch_assoc($result)){
                $sku = $row['sku'];
                $name = $row['name'];
                $price = $row['price'];
                $type = $row['type'];
                $attributes = $row['attributes'];
                
                $data = 
                
                '
                    <div class="col">
                        <div class="card" style="height:270px; width:200px;">
                            <div class="card-body text-center">

                                <div class ="form-check-inline" style ="float:left;">
                                    <label class = "form-check-label">
                                        <input type="checkbox" class="form-check-input"  name="selected[]" value = '.$sku.'> 
                                    </label>
                                </div> 
                                <br>
                                <h5 class="card-title">'.$sku.'</h5>
                                <p class="card-text">'.$name.'</p>
                                <p class="card-text">'.$price.'$</p>
                                <p class="card-text">'.$type.'</p>
                                <p class="card-text">'.$attributes.'</p>
                            </div>
                        </div>
                    </div>
            ';

            echo $data;
            
            }
        }
    }
}