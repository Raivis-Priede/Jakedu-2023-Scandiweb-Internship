<?php
namespace Controller\Product;

use Common\App;
use Common\Controller;
use Common\Template;

class CreateController extends Controller
{
    private Template $template;

    public function __construct(Template $template)
    {
        $this->template = $template;
    }

    public function execute()
    {
        return $this->template->render("product-create.php");
    }
}