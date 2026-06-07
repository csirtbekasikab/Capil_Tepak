<?php
namespace App\Filters;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
class NotLoginFilter implements FilterInterface{
    public function before(RequestInterface $request, $arguments = null){
        $session=service("session");
        if($session->get("user_id")){                        
            return redirect()->to(site_url("home/main"));                        
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null){

    }
}