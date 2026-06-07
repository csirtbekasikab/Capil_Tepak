<?
namespace App\Controllers;
use App\Models\ALembagaModel;
use App\Models\MstMetodeLembagaModel;
class Wilayah extends BaseController{
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger){
		parent::initController($request,$response,$logger);
        $this->wilayah=service("wilayah");
	}
    public function getKab(){
        $request=$this->request;
        $response=$this->response;
        $prop=$request->getVar("prov");
        if(is_null($prop) || empty($prop)){
            $prop=0;
        }
        $hasilWilayah=[];
        if($prop!=0){
            $hasilWilayah=$this->wilayah->getKab($prop);
        }
        return $response->setJSON(["kab"=>$hasilWilayah]);
    }
	
	 public function getKec(){
        $request=$this->request;
        $response=$this->response;
        $prop=$request->getVar("prov");
		$kab=$request->getVar("kab");
        if(is_null($prop) || empty($prop)){
            $prop=0;
        }
		if(is_null($kab) || empty($kab)){
            $kab=0;
        }
        $hasilWilayah=[];
        if($prop!=0 && $kab!=0){
            $hasilWilayah=$this->wilayah->getKec($prop,$kab);
        }
        return $response->setJSON(["kec"=>$hasilWilayah]);
    }
	
	 public function getKel(){
        $request=$this->request;
        $response=$this->response;
        $prop=$request->getVar("prov");
		$kab=$request->getVar("kab");
		$kec=$request->getVar("kec");
        if(is_null($prop) || empty($prop)){
            $prop=0;
        }
		if(is_null($kab) || empty($kab)){
            $kab=0;
        }
		if(is_null($kec) || empty($kec)){
            $kec=0;
        }
        $hasilWilayah=[];
        if($prop!=0 && $kab!=0 && $kec!=0){
            $hasilWilayah=$this->wilayah->getKel($prop,$kab,$kec);
        }
        return $response->setJSON(["kel"=>$hasilWilayah]);
    }
    public function getKelLokal(){
        $request=$this->request;
        $response=$this->response;
        $config=config("Config_app");
        $prop=$config->noProp;
		$kab=$config->noKab;
		$kec=$request->getVar("kec");
        if(is_null($prop) || empty($prop)){
            $prop=0;
        }
		if(is_null($kab) || empty($kab)){
            $kab=0;
        }
		if(is_null($kec) || empty($kec)){
            $kec=0;
        }
        $hasilWilayah=[];
        if($prop!=0 && $kab!=0 && $kec!=0){
            $hasilWilayah=$this->wilayah->getKel($prop,$kab,$kec);
        }
        return $response->setJSON(["kel"=>$hasilWilayah]);
    }
}