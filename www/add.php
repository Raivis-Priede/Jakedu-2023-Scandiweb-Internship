<?php
require('backend/validate.php');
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
    require_once('backend/database.php');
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
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
  <link rel="stylesheet" href="styles/style.css">
</head>
<body class="bg-add">
  <header>
      <nav class="navbar">
          <div class="navbar-name">Product add</div>
              <ul class="navbar-nav-add">
                  <li class="nav-item">
                      <a class="nav-link" href="/">LIST</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="/add">ADD</a>
                  </li>
              </ul>
      </nav>
  </header>
  <main class="main">
      <div class="container">
            <div class="mb-3 text-danger" id="#message">
              <?php if(!empty($errors)){
                    echo "Check your inputs";
              } ?>
            </div>  
            <!-- Form Start -->
        <form method="post" action="/add" id="product_form">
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

                <label for="productType" class="form-label">Type:</label>
                <select class="form-group" name="productType" id="productType" >
                  <option value="dvd" selected>DVD</option>
                  <option value="book">Book</option>
                  <option value="furniture">Furniture</option>
                </select>

                <div class="type-error-msg error text-danger"></div>

              </div>
              <!-- Attributes -->
              <div class="mb-3" id="attributes" >

                  <label for="size" class="form-label">Size (Mb)</label>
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
              <div class="btn-form">
                <input type="submit" class="btn btn-primary allowed-submit"  value="Save" name="submit" id="submit-btn" disabled="desabled">
                <input type="button" class="btn btn-secondary" onclick="location.href = '/'" value="Cancel">
              </div>
        </form>
          <!-- Form end -->    
      </div>
  </main>
  <footer class="footer">
      <div class="footer-text">Scandiweb Test assignment</div>
      <div class="mr-3">
        <input class="checkbox-theme-switch" type="checkbox" id="mode">
        <label for="mode" class="checkbox-container"></label> 
      </div>
  </footer>

  <script src="js/add.js"></script>
  <script src="js/validate.js"></script>      
  <script src="js/themeSwitch.js"></script>
</body>
</html>