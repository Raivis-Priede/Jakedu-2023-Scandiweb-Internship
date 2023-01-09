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
<body class="bg-secondary">
    
    <header>
        <nav class="navbar navbar-expand-sm bg-dark navbar-dark">

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="collapsibleNavbar">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">LIST</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add.php">ADD</a>
                    </li>
                </ul>
            </div>  

        </nav>
    </header>
    
    <main>
        <div class="container mt-3">

            <button class="btn btn-danger my-5" style="float:right;" type="submit" value="Delete" name="btn_delete" form="form" id="delete-product-btn" > MASS DELETE </button>

            <form action="backend/delete.php" method="POST" id="form">

                <div class="row row-cols-1 row-cols-md-5 g-4">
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