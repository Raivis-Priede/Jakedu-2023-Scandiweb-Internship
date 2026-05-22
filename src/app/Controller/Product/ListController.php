<?php

namespace Controller\Product;

use Common\Controller;
use Common\Template;
use Model\Database;

class ListController extends Controller
{
    private $database;
    private Template $template;

    public function __construct(Database $database, Template $template)
    {
        $this->database = $database;
        $this->template = $template;
    }

    public function execute()
    {
        $db = $this->database;
        $products = $db->fetchAll();

        return $this->template->render("product-list.php", ["products"=>$products]);

    }
}