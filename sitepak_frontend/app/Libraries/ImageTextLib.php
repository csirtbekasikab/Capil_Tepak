<?
namespace App\Libraries;
use Intervention\Image\ImageManagerStatic as Image;
class ImageTextLib{
	protected $param;
	public $baris2 = false;
	
	function __construct($param=[]) {
        $this->param=$param;
		$this->fontFile=APPPATH."Controllers".DIRECTORY_SEPARATOR.'Duality.ttf';
    }
	public function showTextToImage($param){
		$img = Image::canvas(1200, 40);
		$getCahceVar = isset($this->param[$param['getElemen']])?$this->param[$param['getElemen']]:"";
		$img->text($getCahceVar,2,20,function($font) {
			$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR."Roboto-Bold.ttf");
			$font->align('left');
			$font->valign('middle');
			$font->size(24);
		});
		$imgString=(string)$img->encode('data-url', 75);
		return $imgString;
	}
	public function showTextToImageCenter1($param){
		$batas=33;
		$namaLengkap=explode("\n",wordwrap($this->param[$param['getElemen']], $batas, "\n"));
		if(count($namaLengkap)>1){
			$this->baris2 = true;
		}
		$img = Image::canvas(500, 40);
		$getCahceVar = isset($namaLengkap[0])?$namaLengkap[0]:"";
		$img->text($getCahceVar,250,20,function($font) {
			$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR."Roboto-Bold.ttf");
			$font->align('center');
			$font->valign('middle');
			$font->size(24);
		});
		$imgString=(string)$img->encode('data-url', 75);
		return $imgString;
	}
	
	public function showTextToImageCenter2($param){
		$batas=33;
		$namaLengkap=explode("\n",wordwrap($this->param[$param['getElemen']], $batas, "\n"));
		$img = Image::canvas(500, 40);
		$getCahceVar = isset($namaLengkap[1])?$namaLengkap[1]:"";
		$img->text($getCahceVar,250,20,function($font) {
			$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR."Roboto-Bold.ttf");
			$font->align('center');
			$font->valign('middle');
			$font->size(24);
		});
		$imgString=(string)$img->encode('data-url', 75);
		return $imgString;
	}
	public function showTextToImageCenter($param){
		$img = Image::canvas(500, 40);
		$getCahceVar = isset($this->param[$param['getElemen']])?$this->param[$param['getElemen']]:"";
		$img->text($getCahceVar,250,20,function($font) {
			$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR."Roboto-Bold.ttf");
			$font->align('center');
			$font->valign('middle');
			$font->size(24);
		});
		$imgString=(string)$img->encode('data-url', 75);
		
		return $imgString;
		
		
	}
	public function showTextToImageKeluarga($param){
		$lebar = 1200;
		if(isset($param['lebar'])){
			$lebar=$param['lebar'];
		}
		$img = Image::canvas($lebar, 40);
		$getCahceVar = "";
		if(isset($this->param["data_kk"][$param['posisi']])){
			$getCahceVar=isset($this->param["data_kk"][$param['posisi']][$param['getElemen']])?$this->param["data_kk"][$param['posisi']][$param['getElemen']]:"";
		}
		$img->text($getCahceVar,2,20,function($font) {
			$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Regular.ttf');
			$font->align('left');
			$font->valign('middle');
			$font->size(18);			
		});
		$imgString=(string)$img->encode('data-url', 75);
		return $imgString;
	}
	public function showTextToImageKeluargaNamaLengkap($param){
		$lebar = 1200;
		if(isset($param['lebar'])){
			$lebar=$param['lebar'];
		}
		$getCahceVar = "";
		if(isset($this->param["data_kk"][$param['posisi']])){
			$getCahceVar=isset($this->param["data_kk"][$param['posisi']][$param['getElemen']])?$this->param["data_kk"][$param['posisi']][$param['getElemen']]:"";
		}		
		$listNama = explode(' ',$getCahceVar);
		if(count($listNama)<5){
			$nama = $getCahceVar;
			$img = Image::canvas($lebar, 40);
			$img->text($nama,2,20,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Regular.ttf');
				$font->align('left');
				$font->valign('middle');
				$font->size(18);
			});
		}else{
			$nama1 = $listNama[0].' '.$listNama[1].' '.$listNama[2].''.$listNama[3];
			$img = Image::canvas($lebar, 65);
			$img->text($nama1,2,20,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Regular.ttf');
				$font->align('left');
				$font->valign('middle');
				$font->size(18);
			});
			$nama2=$listNama[4];
			for($i=4;$i<count($listNama);$i++){
				$nama2.=' '.$listNama[$i];
			}
			$img->text($nama2,2,40,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Regular.ttf');
				$font->align('left');
				$font->valign('middle');
				$font->size(18);
			});
		}
		$imgString=(string)$img->encode('data-url', 75);
		return $imgString;
	}
	public function getFoto(){
		$session=service("session");        
		$getCahceVar = isset($this->param["nik"])?$this->param["nik"]:null;
		if(empty($getCahceVar)){
			$imgString=Image::make(\getcwd().'/custom/images/error.jpg')->encode('data-url');
			return $imgString;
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
			$waterMark1=$session->get("id_dwh");
			$waterMark2=$session->get("user_id");
			$waterMark3=$session->get("user_id").'_'.$session->get("id_dwh");
			$font = $this->fontFile;
			$im = Image::make(base64_decode($obj['foto']));
			
			$im->text($waterMark1,55,18,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			
			$im->text($waterMark1,55,33,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			$im->text($waterMark1,55,48,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			
			$im->text($waterMark2.'                 '.$waterMark2,55,75,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.75));
				$font->size(8);
			});
			
			$im->text($waterMark2.'                 '.$waterMark2,55,85,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.75));
				$font->size(8);
			});
			
			$im->text($waterMark2.'                 '.$waterMark2,55,95,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.75));
				$font->size(8);
			});
			
			$im->text($waterMark3,55,112,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			
			$im->text($waterMark3,55,122,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			
			$im->text($waterMark3,55,132,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			$im->text($waterMark3,55,142,function($font) {
				$font->file(APPPATH."Controllers".DIRECTORY_SEPARATOR.'/Roboto-Bold.ttf');
				$font->align('center');
				$font->valign('middle');
				$font->color(array(255, 255, 255, 0.5));
				$font->size(8);
			});
			
			$imgString=(string)$im->encode('data-url', 75);
			  
			return $imgString;
			
		}else{
			$foto= Image::make(\getcwd().'/template/images/users_profile/default.png')->encode('data-url');
			return $foto;
		}
		
        /* $query=FotoModel::query();
		$query->select("nik",'face');
        $query->where("nik","=",$getCahceVar); 
        $data=$query->get();
		//print_r($data[0]->face); */
		
    }	
}