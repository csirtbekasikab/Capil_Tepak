<?
namespace App\Controllers;
use App\Models\FotoModel;
use App\Models\ALembagaModel;
use Illuminate\Database\Query\Expression;
use Intervention\Image\ImageManagerStatic as Image;


class Foto extends BaseController{
   
   function getFotoPiak(){
	    $config = new \Config\Config_app();
		$url = $config->urlFoto.$this->request->getVar('nik');
		$ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_REFERER, $url);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/66.0.3359.139 Safari/537.36');
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        $r = curl_exec($ch);
        curl_close($ch);
		$obj = json_decode($r,true);
		if(isset($obj['foto'])){
			return $obj['foto'];
		}else{
			return $obj['message'];
		}
        
	}
   
    public function getFoto(){
        $request=$this->request;
        $response=$this->response;
			
		$getCahce = cache()->get(session_id().'_CALL_PORTAL');
		$getCahceVar = isset($getCahce["nik"])?$getCahce["nik"]:null;
		if(empty($getCahceVar)){
			return '<img src="'.base_url().'/custom/images/error.jpg" alt="'.base_url().'/custom/images/error.jpg" class="transparent shrinkToFit">';
		}
		
		$config = new \Config\Config_app();
		$url = $config->urlFoto.$getCahceVar;
		$ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_REFERER, $url);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/66.0.3359.139 Safari/537.36');
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        $r = curl_exec($ch);
        curl_close($ch);
		$obj = json_decode($r,true);
		
		if(isset($obj['foto'])){
			
			$this->response->setHeader("Pragma","public");
			$this->response->setHeader("Expires","0");
			$this->response->setCache(["no-cache","must-revalidate"]);				
			$this->response->setHeader("Content-Transfer-Encoding","binary");
			$this->response->setContentType("image/png");
			
			$waterMark1=$this->session->get("id_dwh");
			$waterMark2=$this->session->get("user_id");
			$waterMark3=$this->session->get("user_id").'_'.$this->session->get("id_dwh");
			
			$this->fontFile=dirname(__FILE__).'/Duality.ttf';
			$font = $this->fontFile;
			//$im = imagecreatefromstring($data[0]->face);
			$im = Image::make(base64_decode($obj['foto']));
			
			//$white = imagecolorallocatealpha($im, 255, 255, 255, 50);
			$im->text($waterMark1,55,18,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			
			$im->text($waterMark1,55,33,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			$im->text($waterMark1,55,48,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			
			$im->text($waterMark2.'                 '.$waterMark2,55,75,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.75));
				$font->size(8);
			});
			
			$im->text($waterMark2.'                 '.$waterMark2,55,85,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.75));
				$font->size(8);
			});
			
			$im->text($waterMark2.'                 '.$waterMark2,55,95,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.75));
				$font->size(8);
			});
			
			$im->text($waterMark3,55,112,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			
			$im->text($waterMark3,55,122,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			
			$im->text($waterMark3,55,132,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			$im->text($waterMark3,55,142,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			//imagettftext($im, $fontsize, 0, 0, 100, $white, $font, $watermarktext);
			//imagettftext($im, $fontsize, 0, 15, 165, $white, $font, $watermarktext);
			//imagettftext($im, $fontsize, 0, 30, 230, $white, $font, $watermarktext);		
			
			$imgString=(string)$im->encode('jpg', 75);
			  
			return $this->response->setStatusCode(200)->setBody($imgString);
			//$hasil=["data"=>$data];
		   // return $response->setJSON(["foto"=>$hasil]);
		}else{
			$foto= file_get_contents(getCwd().'/template/images/users_profile/default.png');
			return $this->response->setStatusCode(200)->setBody($foto);
		}
		
        /* $query=FotoModel::query();
		$query->select("nik",'face');
        $query->where("nik","=",$getCahceVar); 
        $data=$query->get();
		//print_r($data[0]->face); */
		
    }
	
	public function showTextToImage(){
		$this->response->setHeader("Pragma","public");
		$this->response->setHeader("Expires","0");
		$this->response->setCache(["no-cache","must-revalidate"]);				
		$this->response->setHeader("Content-Transfer-Encoding","binary");
		$this->response->setContentType("image/png");
		
		$img = Image::canvas(1200, 40);
		$getCahce = cache()->get(session_id().'_CALL_PORTAL');
		$getCahceVar = isset($getCahce[$this->request->getVar('getElemen')])?$getCahce[$this->request->getVar('getElemen')]:"";
		$img->text($getCahceVar,2,20,function($font) {
			$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
			$font->align('left');
			$font->valign('middle');
			$font->size(24);
			//$font->angle(45);
			 //$font->color(array(255, 255, 255, 0.5));
		});
		$imgString=(string)$img->encode('png', 75);
		//print_r($imgString);
		
		return $this->response->setStatusCode(200)->setBody($imgString);
	}	
	
	public function showTextToImageCenter(){
		$this->response->setHeader("Pragma","public");
		$this->response->setHeader("Expires","0");
		$this->response->setCache(["no-cache","must-revalidate"]);				
		$this->response->setHeader("Content-Transfer-Encoding","binary");
		$this->response->setContentType("image/png");
		
		$img = Image::canvas(500, 40);
		$getCahce = cache()->get(session_id().'_CALL_PORTAL');
		$getCahceVar = isset($getCahce[$this->request->getVar('getElemen')])?$getCahce[$this->request->getVar('getElemen')]:"";
		$img->text($getCahceVar,250,20,function($font) {
			$font->file(dirname(__FILE__).'/Roboto-Bold.ttf');
			$font->align('center');
			$font->valign('middle');
			$font->size(24);
			//$font->angle(45);
			 //$font->color(array(255, 255, 255, 0.5));
		});
		$imgString=(string)$img->encode('png', 75);
		//print_r($imgString);
		
		return $this->response->setStatusCode(200)->setBody($imgString);
	}	
	
	public function showTextToImageKeluarga(){
		$this->response->setHeader("Pragma","public");
		$this->response->setHeader("Expires","0");
		$this->response->setCache(["no-cache","must-revalidate"]);				
		$this->response->setHeader("Content-Transfer-Encoding","binary");
		$this->response->setContentType("image/png");
		$lebar = 1200;
		if(!empty($this->request->getVar('lebar'))){
			$lebar=$this->request->getVar('lebar');
		}
		$img = Image::canvas($lebar, 40);
		$getCahce = cache()->get(session_id().'_CALL_PORTAL_LIST_KK');
		$getCahceVar = "";
		if(isset($getCahce[$this->request->getVar('posisi')])){
			$getCahceVar=isset($getCahce[$this->request->getVar('posisi')][$this->request->getVar('getElemen')])?$getCahce[$this->request->getVar('posisi')][$this->request->getVar('getElemen')]:"";
		}
		$img->text($getCahceVar,2,20,function($font) {
			$font->file(dirname(__FILE__).'/Roboto-Regular.ttf');
			$font->align('left');
			$font->valign('middle');
			$font->size(18);
			//$font->angle(45);
			 //$font->color(array(255, 255, 255, 0.5));
		});
		$imgString=(string)$img->encode('png', 75);
		//print_r($imgString);
		
		return $this->response->setStatusCode(200)->setBody($imgString);
	}	
	
	public function showTextToImageKeluargaNamaLengkap(){
		$this->response->setHeader("Pragma","public");
		$this->response->setHeader("Expires","0");
		$this->response->setCache(["no-cache","must-revalidate"]);				
		$this->response->setHeader("Content-Transfer-Encoding","binary");
		$this->response->setContentType("image/png");
		$lebar = 1200;
		if(!empty($this->request->getVar('lebar'))){
			$lebar=$this->request->getVar('lebar');
		}
		
		$getCahce = cache()->get(session_id().'_CALL_PORTAL_LIST_KK');
		$getCahceVar = "";
		if(isset($getCahce[$this->request->getVar('posisi')])){
			$getCahceVar=isset($getCahce[$this->request->getVar('posisi')][$this->request->getVar('getElemen')])?$getCahce[$this->request->getVar('posisi')][$this->request->getVar('getElemen')]:"";
		}
		
		$listNama = explode(' ',$getCahceVar);
		if(count($listNama)<4){
			$nama = $getCahceVar;
			$img = Image::canvas($lebar, 40);
			$img->text($nama,2,20,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Regular.ttf');
				$font->align('left');
				$font->valign('middle');
				$font->size(18);
				//$font->angle(45);
				 //$font->color(array(255, 255, 255, 0.5));
			});
		}else{
			$nama1 = $listNama[0].' '.$listNama[1].' '.$listNama[2];
			$img = Image::canvas($lebar, 65);
			$img->text($nama1,2,20,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Regular.ttf');
				$font->align('left');
				$font->valign('middle');
				$font->size(18);
				//$font->angle(45);
				 //$font->color(array(255, 255, 255, 0.5));
			});
			$nama2=$listNama[3];
			for($i=4;$i<count($listNama);$i++){
				$nama2.=' '.$listNama[$i];
			}
			$img->text($nama2,2,40,function($font) {
				$font->file(dirname(__FILE__).'/Roboto-Regular.ttf');
				$font->align('left');
				$font->valign('middle');
				$font->size(18);
				//$font->angle(45);
				 //$font->color(array(255, 255, 255, 0.5));
			});
		}
		
		
		$imgString=(string)$img->encode('png', 75);
		//print_r($imgString);
		
		return $this->response->setStatusCode(200)->setBody($imgString);
	}	
    
}