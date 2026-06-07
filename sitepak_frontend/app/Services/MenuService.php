<?php
namespace App\Services;
use App\Models\AMenuModel;
class MenuService {
    public $menuItem;
    protected $parser; 
    function __construct($param=[]){
        $session=service("session");
        $this->parser=service("parser");
        $query=AMenuModel::from("a_menu as a")
            ->leftJoin("a_group_menu as b",function($join) use($session){
                $join->on("a.id","b.menu_id");
                $join->where("b.group_id",$session->get("user_group"));
            })
            ->select("a.*","b.menu_id");
        if(isset($param["id"])){
            $query->where("a.id",$param["id"]);
        }else{
            $query->where("a.link",\get_nama_path());
        }
        $this->menuItem=$query->first();
    }
    public function showByUrl($url,$param=[]){        
        if($this->menuItem){
            $menuChild=$this->menuItem->getMenuUrl($url);            
            if($menuChild){
                $display=$menuChild->display;
                $param["url"]=\site_url($url);
                return $this->parser->setData($param)->renderString($display);
            }
        }
        
        return "";
    }
    public function showByid($id,$param=[]){
        if($this->menuItem){
            $menuChild=$this->menuItem->getMenuId($id);
            if($menuChild){
                $display=$menuChild->display;
                $param["url"]=\site_url($menuChild->link);
                return $this->parser->setData($param)->renderString($display);
            }
        }    
        return "";
    }
}