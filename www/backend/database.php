<?php
class Database
{
    
    
    public function connect()
    {
        include 'config.php';
        try{
            $con = new PDO('mysql:host=localhost;dbname=scandiweb',dbuser,dbpassword);
            $con->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            return $con;
        } catch(PDOException $e) {
            echo "connnection failed: " . $e->getMessage();
        }
    }
    public function insert($sku, $name,$price, $type, $attribute)
    {
        
        $conn = $this->connect();
        $sql = $conn->prepare("INSERT INTO `products` (sku,name,price,type,attributes) VALUES('$sku','$name','$price','$type','$attribute')");
        $sql->execute();
        header('location:/index.php');

    }
    public function display()
    {
        $conn = $this->connect();
        $sql="SELECT * from `products`";
        $query = $conn->prepare($sql);
        $query->execute();

        while($row = $query->fetch()){
            $sku = $row['sku'];
            $name = $row['name'];
            $price = $row['price'];
            $type = $row['type'];
            $attributes = $row['attributes'];
            
            $data = 
            
            '
            
            <div class="card">
                
                    <div class="card-body">

                        <div class ="">
                            <label class = "form-check-label">
                                <input type="checkbox" class="delete-checkbox"  name="selected[]" value = '.$sku.'> 
                            </label>
                        </div> 
                        
                        <div class="card-title text-center"> '.$sku.'</div>
                        <div class="card-text text-center">'.$name.'</div>
                        <div class="card-text text-center">'.$price.'</div>
                        <div class="card-text text-center">'.$type.'</div>
                        <div class="card-text text-center">'.$attributes.'</div>
                    </div>

            </div>
            
        ';  

        echo $data;
        
        }
        
    }

    public function delete($id)
    {
        $conn = $this->connect();
        $sql = $conn->prepare("DELETE FROM `products`WHERE sku = '$id'");
        $sql->execute();
        return $sql;
    }
    
}