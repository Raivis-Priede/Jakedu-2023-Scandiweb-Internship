<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="styles/style.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List</title>
</head>

<body class="bg-list">
    
<header>
      <nav class="navbar">
          <div class="navbar-name">Product list</div>
              <ul class="navbar-nav">

                <li class="nav-item">
                    <button class="nav-link" type="submit" value="Delete" name="btn_delete" form="form" id="delete-product-btn" > MASS DELETE </button>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="add.php">ADD</a>
                </li>

              </ul>
      </nav>
  </header>
    
    <main>
        <div class="container">
            <div class="d-flex">
            </div>
            <form action="backend/delete.php" method="POST" id="form">
                <div class="card-display">
                    <?php
                        require('backend/database.php');
                        $db = new Database();
                        $db->display();
                    ?>
                </div>
            </form>
        </div>
    </main>
</body>
</html>