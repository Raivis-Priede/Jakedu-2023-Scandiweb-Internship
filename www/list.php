<?php

include 'connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.rtl.min.css" integrity="sha384-7mQhpDl5nRA5nY9lr8F1st2NbIly/8WqhjTp+0oFxEA/QUuvlbF6M1KXezGBh3Nb" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>


    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List</title>
</head>
<body>

    <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavbar">
            <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="list.php">List</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="add.php">Add</a>
            </li>
            </ul>
        </div>  
    </nav>

    <div class="container">

    <button class="btn btn-danger my-5" style="float:right;" type="submit" value="Delete" name="btn_delete" form="form" > Mass Delete </button>

    <form action="delete.php" method="POST" id="form">


    <div class="card-group">

  <?php
    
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
        <form>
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
       ';

      echo $data;
      
    }
  }
  
  ?>
           </div>
           </form>
    </div>
</body>
</html>