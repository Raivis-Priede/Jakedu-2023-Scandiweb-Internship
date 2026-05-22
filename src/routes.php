<?php

use Common\Response;
use Common\Template;
use Controller\Product\ListController;
use Model\Database;

switch($page){
    case "product/save":
        echo "Saving the product";
        break;
    case "product/create":
        echo (new Template("product-create.php"))->render();
        break;
    case "/":
        $controller = new ListController(new Database());
        echo $controller->execute()->render();
        break;

    default:
        (new Response)->redirect("/");
}