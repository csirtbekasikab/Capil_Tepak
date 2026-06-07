<?
namespace App\Libraries;
use Illuminate\Pagination\Paginator;
class PagingLib{
    protected $request;
    public function __construct(){
        $this->request=service("request");
        $currentPage=$this->request->getPost("page");
        if(!$currentPage){
            $currentPage=1;
        }
        Paginator::currentPageResolver(function () use ($currentPage) {
            return $currentPage;
        });
        Paginator::viewFactoryResolver(function(){
            return new PagingLinkLib();
        });
    }
}