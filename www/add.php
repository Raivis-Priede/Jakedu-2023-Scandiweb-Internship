<?php
// include 'config.php';
// include 'connect.php';

require('backend/validate.php');
include 'backend/database.php';

if(isset($_POST['submit'])){
  

  $validation = new Validate($_POST);
  $errors = $validation->validateForm();
  
  
  if(empty($errors)){
    
    
    $sku = $_POST['sku'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $type = $_POST['productType'];
    $attribute;
    switch($type){
      case "dvd":
        $attribute = $_POST['size'] . " mb";
        break;
      case "book":
        $attribute = $_POST['weight'] . " kg";
        break;
      case "furniture":
        $attribute = $_POST['height'] . " x " . $_POST['width'] . " x " . $_POST['length'] . " cm"; 
    }
    
    
    
    $db = new Database();
    $db->insert($sku,$name,$price,$type,$attribute);
    

  }
  

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.rtl.min.css" integrity="sha384-7mQhpDl5nRA5nY9lr8F1st2NbIly/8WqhjTp+0oFxEA/QUuvlbF6M1KXezGBh3Nb" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

</head>
<body>

      <header>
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
      </header>

      <main>
        <div class="container my-5">
        
            <div class="display-1 my-2 text-center" >
                  <div class="h1">Add product</div>
            </div>

            <div class="mb-3" id="#message" style="color: red;">
              <?php if(!empty($errors)){
                    echo "Check your inputs";
              } ?>
            </div>  

            <!-- Form Start -->
            <form method="post" action="<?=$_SERVER['PHP_SELF'];?>" id="#product_form">
          <!-- Sku input  -->
              <div class="mb-3">

                <label for="sku" class="form-label">SKU</label>
                <input type="text" class="form-control" id="sku"  aria-describedby="skuDesc" placeholder="Sku" name="sku" value="<?php echo htmlspecialchars($_POST['sku'])  ?? '' ?>" autocomplete="off">
                <div id="skuDesc" class="form-text">Enter unique sku</div>
                
                <div class="error" style="color: red;">
                    <?php echo ($errors['sku'] ?? '' )?>
                </div>

              </div>
          <!-- Name input -->
              <div class="mb-3">

                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" aria-describedby="nameDesc" placeholder="Name" name="name" value="<?php echo htmlspecialchars($_POST['name'])  ?? '' ?>" autocomplete="off">
                <div id="nameDesc" class="form-text">Enter product name</div>

                <div class="error" style="color: red;">
                    <?php echo ($errors['name'] ?? '' )?>
                </div>

              </div>
          <!-- Price input -->
              <div class="mb-3">

                <label for="price" class="form-label">Price</label>
                <input type="text" class="form-control" id="price" value="<?php echo htmlspecialchars($_POST['price'])  ?? '' ?>" aria-describedby="priceDesc" placeholder="Price" name="price" autocomplete="off">
                <div id="priceDesc" class="form-text">Enter product price</div>

                <div class="error" style="color: red;">
                    <?php echo ($errors['price'] ?? '' )?>
                </div>

              </div>
          <!-- Switch type -->
              <div class="mb-3">

                <label for="productType">Type</label>
                <select class="form-group" name="productType" id="productType" >
                  <option value="dvd" selected>DVD</option>
                  <option value="book">Book</option>
                  <option value="furniture">Furniture</option>
                </select>

                <div class="error" style="color: red;">
                    <?php echo ($errors['type'] ?? '' )?>
                </div>

              </div>
        <!-- Attributes -->
              <div class="mb-3" id="attributes" >

                  <label for="size" >Size (Mb)</label>
                  <input type="text" class="form-control" name="size" id="size" aria-describedby="sizeDesc"placeholder="Size" autocomplete="off" value="">
                  <div id="sizeDesc" class="form-text">Enter dvd size</div>
              </div>

              <div class="error" style="color: red;">
                  <?php echo ($errors['size'] ?? '' )?>
                  <?php echo ($errors['weight'] ?? '' )?>
                  <?php echo ($errors['height'] ?? '' )?>
                  <?php echo ($errors['width'] ?? '' )?>
                  <?php echo ($errors['length'] ?? '' )?>
              </div>

            <button type="submit" class="btn btn-primary"  value="Submit" name="submit">Submit</button>
            <input type="button" class="btn btn-secondary" style="float:right;" onclick="location.href = '/list.php'" value="Cancel">
        </form>
        <!-- Form end -->    
      </div>
    </main>


  <script src="/js/add.js"></script>      
  
</body>
</html>