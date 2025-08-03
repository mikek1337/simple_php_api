<?php
//Bootstrap application

//Autoloading

spl_autoload_register(function($class){
    $file = __DIR__.'/../app/'. str_replace('\\', '/', $class).'.php';
    if(file_exists($file)){
        require_once $file; 
    }
});
require_once __DIR__.'/../app/route.php';
header('Content-Type: application/json');
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

$route = new Route();
$route->route($requestUri, $requestMethod);

?>