<?php

namespace Controller\Product;

use Common\Response;
use Model\Database;

class SaveController
{
    private $database;
    private Response $response;

    public function __construct(Database $database, Response $response)
    {
        $this->database = $database;
        $this->response = $response;
    }

    public function execute()
    {
        $db = $this->database;

        $this->response->withMessage("Product saved successfully")->redirect("/product/list");
    }
}