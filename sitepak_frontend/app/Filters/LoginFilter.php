<?php
namespace App\Filters;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\AUserModel;
use Illuminate\Support\Carbon;
class LoginFilter implements FilterInterface{
    public function before(RequestInterface $request, $arguments = null){
        $session=service("session");
        $response=service("response");
        $router=service("router");
        $controller=$router->controllerName();
        $method=$router->methodName();        
        if(class_exists($controller)){
            if(method_exists($controller,$method)){
                if(!$session->get("nik")){
                    $isAjax=($request->getHeaderLine("X-Requested-With")=="axios" || $request->isAJAX());
                    if($isAjax){
                        if($request->getUserAgent()->getAgentString()=="sitepak"){
                            return $response->setStatusCode(401)->setJson(["message"=>"Session telah berakhir","js"=>"localStorage.clear();location.replace('./index.html');"]);
                        }
                        return $response->setStatusCode(401)->setJson(["message"=>"Session telah berakhir","js"=>"location.replace('".\base_url()."')"]);
                    }            
                    return redirect()->to(base_url());                        
                }
            }            
        }        
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null){
		if($_SESSION['__ci_last_regenerate']){
			if($_SESSION['__ci_last_regenerate']>=(time()-1)){
				$session=service("session");
				/*AUserModel::where("user_id",$session->get("user_id"))
					->update(["last_access"=>Carbon::now(config("App")->appTimezone),
						"last_ip"=>$request->getIPAddress(),
						"sess_id"=>$session->session_id,
						"salah_password"=>0]);*/
			}
		}
    }
}