<?php

namespace Controller;

use Common\Controller;

class PageNotFoundController extends Controller
{
    public function execute()
    {
        return "404 Page not found";
    }
}
