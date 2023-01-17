<?php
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
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>

</head>

<body>

  <header>
      <nav class="navbar navbar-expand-sm bg-dark navbar-dark">

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarNav">
              <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-white" href="index.php">LIST</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="add.php">ADD</a>
                </li>
              </ul>
          </div>

      </nav>
  </header>

  <main>
      <div class="container my-5 d-flex flex-column">
        
            <div class="display-1 my-2 text-center" >
                  <div class="h1">Add product</div>
            </div>

            <div class="mb-3 text-danger" id="#message">
              <?php if(!empty($errors)){
                    echo "Check your inputs";
              } ?>
            </div>  

            <!-- Form Start -->
        <form method="post" action="<?=$_SERVER['PHP_SELF'];?>" id="product_form">

               <!-- Sku input  -->
              <div class="mb-3">

                <label for="sku" class="form-label">SKU</label>
                <input type="text" class="form-control" id="sku"  aria-describedby="skuDesc" placeholder="Sku" name="sku" value="<?php echo htmlspecialchars($_POST['sku'])  ?? '' ?>" autocomplete="off">
                <div id="skuDesc" class="form-text">Enter unique sku</div>
                
                <div class="error text-danger">
                    <?php echo ($errors['sku'] ?? '' )?>
                </div>

                <div class="sku-error-msg error text-danger"></div>

              </div>
              <!-- Name input -->
              <div class="mb-3">

                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" aria-describedby="nameDesc" placeholder="Name" name="name" autocomplete="off">
                <div id="nameDesc" class="form-text">Enter product name</div>

                <!-- Name validation -->
                <div class="name-error-msg error text-danger"></div>

              </div>
              <!-- Price input -->
              <div class="mb-3">

                <label for="price" class="form-label">Price</label>
                <input type="text" class="form-control" id="price" aria-describedby="priceDesc" placeholder="Price" name="price" autocomplete="off">
                <div id="priceDesc" class="form-text">Enter product price</div>

                <div class="price-error-msg error text-danger"></div>

              </div>
              <!-- Switch type -->
              <div class="mb-3">

                <label for="productType">Type</label>
                <select class="form-group" name="productType" id="productType" >
                  <option value="dvd" selected>DVD</option>
                  <option value="book">Book</option>
                  <option value="furniture">Furniture</option>
                </select>

                <div class="type-error-msg error text-danger"></div>

              </div>
              <!-- Attributes -->
              <div class="mb-3" id="attributes" >

                  <label for="size" >Size (Mb)</label>
                  <input type="text" class="form-control" name="size" id="size" aria-describedby="sizeDesc"placeholder="Size" autocomplete="off" value="">
                  <div id="sizeDesc" class="form-text">Enter dvd size</div>

              </div>
              <!-- Error messages -->
              <div class="size-error-msg error text-danger"></div>
              <div class="weight-error-msg error text-danger"></div>
              <div class="height-error-msg error text-danger"></div>
              <div class="width-error-msg error text-danger"></div>
              <div class="length-error-msg error text-danger"></div>
              <!-- Submit and cancel buttons -->
              <div class="d-flex justify-content-between">
                <input type="submit" class="btn btn-primary allowed-submit"  value="Submit" name="submit" id="submit-btn" disabled="desabled">
                <input type="button" class="btn btn-secondary" onclick="location.href = '/index.php'" value="Cancel">
              </div>
        </form>
          <!-- Form end -->    
      </div>
  </main>

  <script src="js/add.js"></script>
  <script src="js/validate.js"></script>      

</body>
</html>