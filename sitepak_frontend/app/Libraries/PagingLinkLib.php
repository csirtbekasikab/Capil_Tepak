<?
namespace App\Libraries;
class PagingLinkLib{
    protected $data;
    public function make(string $template, $data = null){
            $this->data = $data;
            return $this;
    }
    public function render($param=[]){
        $data=["id"=>"formPaging","target"=>"listData","action"=>site_url(get_nama_url())];        
        foreach($param as $key=>$value){
            $data[$key]=$value;
        }
        $data["paginator"]=$this->data["paginator"];        
        return view("Paging",$data);
    }
    public function renderCenter($param=[]){
        $data=["id"=>"formPaging","target"=>"listData"];        
        foreach($param as $key=>$value){
            $data[$key]=$value;
        }
        $data["paginator"]=$this->data["paginator"];        
        return view("PagingCenter",$data);
    }
}