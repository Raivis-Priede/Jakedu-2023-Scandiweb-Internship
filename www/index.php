<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List</title>
</head>

<body class="bg-secondary">
    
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
        <div class="container mt-3 d-flex flex-wrap justify-content-end flex-column">
            <div class="d-flex">
                <button class="btn btn-danger my-3" type="submit" value="Delete" name="btn_delete" form="form" id="delete-product-btn" > MASS DELETE </button>
            </div>
            <form action="backend/delete.php" method="POST" id="form">
                <div class="row row-cols-1 row-cols-md-6 g-3">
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