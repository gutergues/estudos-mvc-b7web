<?php

namespace App\Core;

use App\Controllers\HomeController;
use App\Controllers\Errors\HttpErrorController;

//require_once('../app/controllers/HomeController.php');
//require_once('../app/controllers/errors/HttpErrorController.php');

class Router {
    public function dispatch($url)
    {

        $url = trim($url, '/');
        $parts = $url ? explode('/', $url) : [];

        //$controllerName = $parts[0] ?? 'HomeController';

        $controllerName = $parts[0] ?? 'Home';
        //dd($controllerName);
        $controllerName = 'App\Controllers\\' . ucfirst($controllerName) . 'Controller';
        
        $actionName = $parts[1] ?? 'index';

        //dd($actionName, $controllerName, $parts, $url);

        
        if (!class_exists($controllerName))
        {
            $controller = new HttpErrorController();
            $controller->NotFound();
            return;
        }
        $controller = new $controllerName();

        if (!method_exists($controller, $actionName))
        {
            $controller = new HttpErrorController();
            $controller->NotFound();
            return;
        }

        $params = array_slice($parts, 2);

        //dd($params);

        //var_dump($params);
        //exit;

        call_user_func_array([$controller, $actionName], $params);

    }
}