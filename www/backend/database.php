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
          header('location:/list.php');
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
                        <div class="card text-white bg-dark mb-2" style="height:250px; width:200px;">
                            <div class="card-body">

                                <div class ="form-check-block text-left">
                                    <label class = "form-check-label">
                                        <input type="checkbox" class="form-check-input"  name="selected[]" value = '.$sku.'> 
                                    </label>
                                </div> 
                                
                                <div class="card-title text-center"> '.$sku.'</div>
                                <div class="card-text text-center">'.$name.'</div>
                                <div class="card-text text-center">'.$price.'</div>
                                <div class="card-text text-center">'.$type.'</div>
                                <div class="card-text text-center">'.$attributes.'</div>
                            </div>
                        </div>
                    </div>
                
            ';  

            echo $data;
            
            }
        }
    }

    public function delete($id)
    {
        $conn = $this->connect();
        $sql = "DELETE FROM `products`WHERE sku = '$id'";
        $result = mysqli_query($conn, $sql);
        return $result;
    }
    
}