<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <link rel="stylesheet" href="styles/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List</title>
</head>

<body class="bg-list">
    <header>
        <nav class="navbar">
            <div class="navbar-name">Product list</div>
                <ul class="navbar-nav-list">
                    <li class="nav-item">
                        <button class="nav-link" id="select_all"> SELECT ALL </button>
                    </li>
                    <li class="nav-item" id="delete-btn">
                        <button class="nav-link" type="submit" value="Delete" name="btn_delete" form="form" id="delete-product-btn" > MASS DELETE </button>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href='/add'>ADD</a>
                    </li>
                </ul>
        </nav>
    </header>
    <main class="main">
        <div class="container">
            <div>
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
    <footer class="footer">
        <div class="footer-text">Scandiweb Test assignment</div>    

        <div class="mr-3">
            <input class="checkbox-theme-switch" type="checkbox" id="mode">
            <label for="mode" class="checkbox-container"></label> 
        </div>
    </footer>

    <script src="js/list.js"></script>
    <script src="js/themeSwitch.js"></script>
</body>
</html>

