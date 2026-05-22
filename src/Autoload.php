<?php

spl_autoload_register(function($className) {
	$file = APP_PATH . DS . str_replace("\\", DS , "$className.php");
//    var_dump($file);
    return require_once $file;
});