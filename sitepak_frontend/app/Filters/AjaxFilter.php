<?php
namespace App\Filters;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
class AjaxFilter implements FilterInterface{
    public function before(RequestInterface $request, $arguments = null){
        $isAjax=($request->getHeaderLine("X-Requested-With")=="axios" ||$request->isAJAX());              
        if(!$isAjax){
            $router=service("router");
            $controller=$router->controllerName();
            $method=$router->methodName();
            if(class_exists($controller)){
                if(method_exists($controller,$method)){
                    return redirect()->to(site_url("home/main"));
                }
            }    
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null){

    }
}