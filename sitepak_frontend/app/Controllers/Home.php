<?php namespace App\Controllers;
use App\Libraries\SessionMemcachedLib;
use App\Libraries\SessionMemcacheLib;
use App\Libraries\SessionRedisLib;
use App\Libraries\SessionFileLib;
use Illuminate\Support\Carbon;
use Illuminate\Database\Query\Expression;

class Home extends BaseController{
	private $width = 120, $height = 50; 
	private $fontFile = "", $backColor = 0xFFFFFF, $foreColor = 0xEEEEEE;
	private $padding = 2, $minLength = 4, $maxLength = 4;
	private $transparent = true;
	public function main(){
		$_POST2["NIK"] = service("session")->get("nik");
		$curl = curl_init();
		$data_string = json_encode(array("CEK_DOC_KK"=>$_POST2));
		curl_setopt_array($curl, array(
		CURLOPT_URL => $this->urlApi."/Beranda/Personal/upload_kk/cek_dokumen",
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_SSL_VERIFYPEER =>false,	
		CURLOPT_SSL_VERIFYHOST =>false,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST =>  "POST",
		CURLOPT_POSTFIELDS =>$data_string,
		CURLOPT_HTTPHEADER => array(
			'Content-Type: '.$this->request->getPost("input[content-type]")
			),
		));
		$response = curl_exec($curl);
		curl_close($curl);
		$dataUser=json_decode($response, true);
		if($dataUser['foto'] != NULL){
			$doc_foto_profil = 1;
			$path_foto_profil = $dataUser['foto'];
		}else{
			$doc_foto_profil = 0;
			$path_foto_profil = "";
		}
		return view($this->namaPath,["doc_foto_profil"=>$doc_foto_profil,"path_foto_profil"=>$path_foto_profil]);
	}
	
	public function index(){
		return view($this->namaPath);
	}
	
	public function login(){
		$request=$this->request;
		if($request->getMethod()=="post"){
			$user_id=$request->getPost("input[NIK]");
			$password=$request->getPost("input[PASSWORD]");
			
			if(!$this->session->has("captcha") || $_POST['cek']['captcha-login']!=$this->session->getFlashdata("captcha")){
				return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_login').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-login').val('');"]);
			}
			
			$curl = curl_init();
			$data_string = json_encode(array("LOGIN"=>$_POST['input']));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Home/home/login",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER =>false,	
			CURLOPT_SSL_VERIFYHOST =>false,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST =>  "POST",
			CURLOPT_POSTFIELDS =>$data_string,
			CURLOPT_HTTPHEADER => array(
				'Content-Type: '.$this->request->getPost("input[content-type]")
				),
			));
			
			$response = curl_exec($curl);
			
			curl_close($curl);
			$user=json_decode($response, true);
			if($user["pesan"]=="User Atau Password Tidak Valid"){
				return $this->response->setStatusCode(401)->setJson(["message"=>"User Atau Password Tidak Valid","js"=>"cash('#image_captcha_login').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-login').val('');"]);
			}
			if($user['pesan']=="User Anda Tidak Aktif"){
				return $this->response->setStatusCode(401)->setJson(["message"=>"User Anda Tidak Aktif","js"=>"cash('#image_captcha_login').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-login').val('');"]);
			}

			if(array_key_exists("nik", $user)) {				
				$this->session->set([
					"nik"			=>$user['nik'],
					"nama_lengkap"	=>$user['nama'],
					"no_kk"			=>$user['no_kk'],
					"alamat"		=>$user['alamat'],
					"no_kec"		=>$user['kec'],
					"no_kel"		=>$user['kel'],
					"hp"			=>$user['no_hp'],
					"email"			=>$user['email'],
					"doc_kk"		=>$user['path_kk'],
					"nama_kec"		=>$user["nama_kec"],
					"nama_kel"		=>$user["nama_kel"]
				]);
				$db      = \Config\Database::connect();
				$builder = $db->table('ci_sessions');
				$builder->where("id !=","ci_session:".$this->session->session_id);
				$builder->like("data",'nik|s:16:"'.$user['nik'].'"');
				$builder->delete();
				if($this->request->getUserAgent()->getAgentString()=="sitepak"){
					return $this->response->setJson(["message"=>"Selamat Datang ","js"=>"localStorage.setItem('nik','".$user["nik"]."');localStorage.setItem('nama','".$user["nama"]."');localStorage.setItem('foto','".$user["foto"]."');cash('#image_captcha_login').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-login').val('');location.replace('./main.html');"]);
				}
				return $this->response->setJson(["message"=>"Selamat Datang ","js"=>"cash('#image_captcha_login').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-login').val('');location.replace('".\site_url("home/main")."')"]);
			}else{
				return $this->response->setStatusCode(401)->setJson(["message"=>"Silakan Coba Beberapa Saat Lagi","js"=>"cash('#image_captcha_login').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-login').val('');"]);
			}
		}else{
			return view($this->namaPath);
		}
	}
	
	public function lupa_password(){
		$request=$this->request;
		if($request->getMethod()=="post"){
			if(!$this->session->has("captcha") || $_POST['cek']['captcha-lupa-password']!=$this->session->getFlashdata("captcha")){
				return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_lupa_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-lupa-password').val('');"]);
			}
			
			$curl = curl_init();
			$data_string = json_encode(array("LUPA_PASS"=>$_POST['input']));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Home/daftar/lupa_password",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER =>false,	
			CURLOPT_SSL_VERIFYHOST =>false,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST =>  "POST",
			CURLOPT_POSTFIELDS =>$data_string,
			CURLOPT_HTTPHEADER => array(
				'Content-Type: '.$this->request->getPost("input[content-type]")
				),
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			//var_dump($response);
			if($response==1){
				$respon = "Silakan Cek E-Mail Anda";
				return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#kembali_ke_login_2').trigger('click');cash('#image_captcha_login').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');;cash('#cek-captcha-login').val('');"]);
			}elseif($response==2){
				$respon = "Harap Periksa Kembali Data Yang Diinputkan";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_lupa_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-lupa-password').val('');"]);
			}elseif($response==0){
				$respon = "Permintaan Pembaharuan Password Gagal, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_lupa_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-lupa-password').val('');"]);
			}elseif($response==3){
				$respon = "Permintaan Pembaharuan Password Gagal, Inputan Tidak Boleh Ada Yang Kosong";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_lupa_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-lupa-password').val('');"]);
			}
		}else{
			return view($this->namaPath);
		}
	}
	
	public function renew_password(){
		$request=$this->request;
		if($request->getMethod()=="post"){
			if(!$this->session->has("captcha") || $_POST['cek']['captcha-renew-password']!=$this->session->getFlashdata("captcha")){
				return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_renew_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-renew-password').val('');"]);
			}
			
			$curl = curl_init();
			$data_string = json_encode(array("RENEW_PASS"=>$_POST['input']));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Home/daftar/renew_password",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER =>false,	
			CURLOPT_SSL_VERIFYHOST =>false,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST =>  "POST",
			CURLOPT_POSTFIELDS =>$data_string,
			CURLOPT_HTTPHEADER => array(
				'Content-Type: '.$this->request->getPost("input[content-type]")
				),
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			if($response==1){
				$respon = "Password Berhasil Diperbaharui, Silakan Login";
				return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#klikHalLogin').trigger('click');"]);
			}elseif($response==2){
				$respon = "Perbaharui Password Gagal, Silakan Cek Kembali Data Yang Diinputkan";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_renew_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-renew-password').val('');"]);
			}elseif($response==3){
				$respon = "Perbaharui Password Gagal, Inputan Tidak Boleh Ada Yang Kosong";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_renew_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-renew-password').val('');"]);
			}elseif($response==0){
				$respon = "Aktivasi Gagal, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_renew_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-renew-password').val('');"]);
			}
		}else{
			$this->response->appendHeader("Link",
				"<".base_url()."/template/css/app.css>; rel=preload; as=style,".
				"<".base_url()."/custom/css/app.css>; rel=preload; as=style,".
				"<".base_url()."/template/js/app.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/inputmask/inputmask.min.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/base_component.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/ajax_link.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/back_link.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/form_cari.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/form_input.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/form_paging.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/dropdown_wilayah.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/menu_link.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/button_cari.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/input_password.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/confirm_link.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/list_access.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/field/base_field.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/field/field_wilayah.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/field/field_tail.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/app.js>; rel=preload; as=script,"
			);
			return view($this->namaPath);
		}
	}
	
	public function lapor(){
		$request=$this->request;
		if($request->getMethod()=="post"){
			if(!$this->session->has("captcha") || $_POST['cek']['captcha-lapor']!=$this->session->getFlashdata("captcha")){
				return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_renew_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-lapor').val('');"]);
			}
			
			$curl = curl_init();
			$data_string = json_encode(array("RENEW_PASS"=>$_POST['input']));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Home/daftar/renew_password",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER =>false,	
			CURLOPT_SSL_VERIFYHOST =>false,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST =>  "POST",
			CURLOPT_POSTFIELDS =>$data_string,
			CURLOPT_HTTPHEADER => array(
				'Content-Type: '.$this->request->getPost("input[content-type]")
				),
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			if($response==1){
				$respon = "Laporan Berhasil Terkirim";
				return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#klikHalLogin').trigger('click');"]);
			}elseif($response==2){
				$respon = "Laporan Gagal Terkirim, Silakan Cek Kembali Data Yang Diinputkan";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_lapor').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-lapor').val('');"]);
			}elseif($response==3){
				$respon = "Laporan Gagal Terkirim, Inputan Tidak Boleh Ada Yang Kosong";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_lapor').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-lapor').val('');"]);
			}elseif($response==0){
				$respon = "Laporan Gagal Terkirim, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_lapor').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-lapor').val('');"]);
			}
		}else{
			$this->response->appendHeader("Link",
				"<".base_url()."/template/css/app.css>; rel=preload; as=style,".
				"<".base_url()."/custom/css/app.css>; rel=preload; as=style,".
				"<".base_url()."/template/js/app.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/inputmask/inputmask.min.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/base_component.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/ajax_link.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/back_link.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/form_cari.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/form_input.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/form_paging.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/dropdown_wilayah.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/menu_link.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/button_cari.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/input_password.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/confirm_link.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/component/list_access.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/field/base_field.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/field/field_wilayah.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/field/field_tail.js>; rel=preload; as=script,".
				"<".base_url()."/custom/js/app.js>; rel=preload; as=script,"
			);
			return view($this->namaPath);
		}
	}
	
	public function daftar(){		
		return view($this->namaPath);
	}
	
	public function kedatangan(){		
		return view($this->namaPath);
	}
	
	public function simpanDaftar(){		
		$request=$this->request;
		if($request->getMethod()=="post"){
			if(!$this->session->has("captcha") || $_POST['cek']['captcha-daftar']!=$this->session->getFlashdata("captcha")){
				return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-daftar').val('');"]);
			}
			
			$_POST2 = array();
			$_POST2["NIK"] = $_POST["input"]["NIK"];
			$_POST2["NO_KK"] = $_POST["input"]["NO_KK"];
			$_POST2["NAMA"] = $_POST["input"]["NAMA"];
			$_POST2["ALAMAT"] = $_POST["input"]["ALAMAT"];
			$_POST2["KEC"] = $_POST["input"]["KEC"];
			$_POST2["KEL"] = $_POST["input"]["KEL"];
			$_POST2["NO_HP"] = $_POST["input"]["NO_HP"];
			$_POST2["EMAIL"] = $_POST["input"]["EMAIL"];
			$_POST2["PASSWORD"] = $_POST["input"]["PASSWORD3"];
			
			$curl = curl_init();
			$data_string = json_encode(array("REGISTRASI"=>$_POST2));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Home/daftar/registrasi",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER =>false,	
			CURLOPT_SSL_VERIFYHOST =>false,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST =>  "POST",
			CURLOPT_POSTFIELDS =>$data_string,
			CURLOPT_HTTPHEADER => array(
				'Content-Type: '.$this->request->getPost("input[content-type]")
				),
			));
			
			$response = curl_exec($curl);
			//var_dump($response);
			curl_close($curl);
			if($response==1){
				$respon = "Registrasi Berhasil, Silakan Cek E-Mail, Spam atau All Mail Anda Secara Berkala Maksimal 3x24 Jam Untuk Melakukan Aktivasi";
				return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#redirect_aktivasi').trigger('click');"]);
			}elseif($response==2){
				$respon = "Registrasi Gagal, NIK Sudah Terdaftar";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-daftar').val('');"]);
			}elseif($response==3){
				$respon = "Registrasi Gagal, Email Sudah Terdaftar";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-daftar').val('');"]);
			}elseif($response==4){
				$respon = "Registrasi Gagal, Nomor Handphone Sudah Terdaftar";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-daftar').val('');"]);
			}elseif($response==0){
				$respon = "Registrasi Gagal, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-daftar').val('');"]);
			}elseif($response==5){
				$respon = "Registrasi Gagal, Inputan Tidak Boleh Ada Yang Kosong";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-daftar').val('');"]);
			}
		}
	}
	
	public function simpanKedatangan(){		
		$request=$this->request;
		if($request->getMethod()=="post"){
			if(!$this->session->has("captcha") || $_POST['cek']['captcha-kedatangan']!=$this->session->getFlashdata("captcha")){
				return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_kedatangan').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-kedatangan').val('');"]);
			}
			$nik = $_POST["input"]["NIK"];
			$newName = $nik."_".uniqid();
			$_POST2 = array();
			$_POST2["DAFTARID"] = $newName;
			$_POST2["NO_SKPWNI"] = $_POST["input"]["NO_SKPWNI"];
			$_POST2["NIK"] = $_POST["input"]["NIK"];
			$_POST2["NAMA"] = $_POST["input"]["NAMA"];
			$_POST2["ALAMAT"] = $_POST["input"]["ALAMAT"];
			$_POST2["KEC"] = $_POST["input"]["KEC_DATANG"];
			$_POST2["KEL"] = $_POST["input"]["KEL_DATANG"];
			$_POST2["NO_HP"] = $_POST["input"]["NO_HP"];
			$_POST2["EMAIL"] = $_POST["input"]["EMAIL"];
			/*if(!empty($_POST["input"]["DUSUN"]) || $_POST["input"]["DUSUN"] != NULL){
				$_POST2["DUSUN"] = $_POST["input"]["DUSUN"];
			}*/
			if(!empty($_POST["input"]["CATATAN"]) || $_POST["input"]["CATATAN"] != NULL){
				$_POST2["CATATAN"] = $_POST["input"]["CATATAN"];
			}else{
				$_POST2["CATATAN"] = "";
			}
			
			$curl = curl_init();
			$data_string = json_encode(array("REGISTRASI"=>$_POST2));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Home/kedatangan/registrasi",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER =>false,	
			CURLOPT_SSL_VERIFYHOST =>false,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST =>  "POST",
			CURLOPT_POSTFIELDS =>$data_string,
			CURLOPT_HTTPHEADER => array(
				'Content-Type: '.$this->request->getPost("input[content-type]")
				),
			));
			
			$response = curl_exec($curl);
			//var_dump($response);
			curl_close($curl);
			if($response==1){
				$respon = "Permohonan Kedatangan Dari Luar Kabupaten Bekasi Berhasil Disimpan.<br>Silakan Pantau Proses Permohonan Pada Menu Pantau Permohonan Kedatangan";
				return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_kedatangan').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-kedatangan').val('');cash('#redirect_pantau_kedatangan').trigger('click');"]);
			}elseif($response==2){
				$respon = "Pengajuan Permohonan Kedatangan Dari Luar Kabupaten Bekasi Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_kedatangan').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-kedatangan').val('');"]);
			}elseif($response==3){
				$respon = "Permohonan Kedatangan Dari Luar Kabupaten Bekasi Sedang Dalam Proses Pengajuan.<br>Silakan Pantau Proses Permohonan Pada Menu Pantau Permohonan Kedatangan";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_kedatangan').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-kedatangan').val('');"]);
			}elseif($response==4){
				$respon = "Permohonan Kedatangan Dari Luar Kabupaten Bekasi Sedang Dalam Proses Verifikasi.<br>Silakan Pantau Proses Permohonan Pada Menu Pantau Permohonan Kedatangan";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_kedatangan').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-kedatangan').val('');"]);
			}elseif($response==0){
				$respon = "Pengajuan Permohonan Kedatangan Dari Luar Kabupaten Bekasi Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_kedatangan').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-kedatangan').val('');"]);
			}
		}
	}
	
	public function aktivasi(){		
		$request=$this->request;
		if($request->getMethod()=="post"){
			$curl = curl_init();
			$data_string = json_encode(array("AKTIVASI"=>$_POST['input']));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Home/daftar/aktivasi",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER =>false,	
			CURLOPT_SSL_VERIFYHOST =>false,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST =>  "POST",
			CURLOPT_POSTFIELDS =>$data_string,
			CURLOPT_HTTPHEADER => array(
				'Content-Type: '.$this->request->getPost("input[content-type]")
				),
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			if($response==1){
				$respon = "Aktivasi Berhasil, Silakan Login";
				return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#kembali_ke_login').trigger('click');"]);
			}elseif($response==2){
				$respon = "Aktivasi Gagal";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
			}elseif($response==3){
				$respon = "Aktivasi Gagal, Inputan Tidak Boleh Ada Yang Kosong";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
			}elseif($response==4){
				$respon = "Aktivasi Gagal, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
			}elseif($response==0){
				$respon = "Aktivasi Gagal, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
			}
		}else{
			return view($this->namaPath);
		}
	}
	
	public function aktivasi_kedatangan(){		
		$request=$this->request;
		if($request->getMethod()=="post"){
			$curl = curl_init();
			$data_string = json_encode(array("AKTIVASI"=>$_POST['input']));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Home/kedatangan/aktivasi_kedatangan",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER =>false,	
			CURLOPT_SSL_VERIFYHOST =>false,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST =>  "POST",
			CURLOPT_POSTFIELDS =>$data_string,
			CURLOPT_HTTPHEADER => array(
				'Content-Type: '.$this->request->getPost("input[content-type]")
				),
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			if($response==1){
				$respon = "Aktivasi Permohonan Kedatangan Dari Luar Kabupaten Bekasi Berhasil";
				return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#kembali_ke_form_kedatangan').trigger('click');cash('#redirect_pantau_kedatangan').trigger('click');"]);
			}elseif($response==2){
				$respon = "Aktivasi Gagal";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
			}
		}else{
			return view($this->namaPath);
		}
	}
	
	public function pantau_kedatangan(){		
		return view($this->namaPath);
	}
	
	function list_pantau_kedatangan(){
		$request=$this->request;
		if($request->getMethod()=="post"){
			if(!$this->session->has("captcha") || $_POST['cek']['captcha-pantau-kedatangan']!=$this->session->getFlashdata("captcha")){
				return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_pantau_kedatangan').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-pantau-kedatangan').val('');"]);
			}
			$_POST2 = array();
			$_POST2["NO_SKPWNI"] = $_POST["input"]["NO_SKPWNI"];
			$_POST2["NIK"] = $_POST["input"]["NIK"];
			$_POST2["EMAIL"] = $_POST["input"]["EMAIL"];
			
			$curl = curl_init();
			$data_string = json_encode(array("CEK_PERMOHONAN"=>$_POST2));
			curl_setopt_array(
				$curl, array(
					CURLOPT_URL => $this->urlApi."/Home/kedatangan/cekPermohonanKedatangan",
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_SSL_VERIFYPEER =>false,	
					CURLOPT_SSL_VERIFYHOST =>false,
					CURLOPT_ENCODING => '',
					CURLOPT_MAXREDIRS => 10,
					CURLOPT_TIMEOUT => 0,
					CURLOPT_FOLLOWLOCATION => true,
					CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					CURLOPT_CUSTOMREQUEST =>  "POST",
					CURLOPT_POSTFIELDS =>$data_string,
					CURLOPT_HTTPHEADER => array('Content-Type: '.$this->request->getPost("input[content-type]")),
				)
			);
			
			$response = curl_exec($curl);
			curl_close($curl);
			if($response == 1){
				$respon = "Permohonan Tidak Ditemukan";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_pantau_kedatangan').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-pantau-kedatangan').val('');"]);
			}elseif($response == 10){
				$respon = "Tidak Boleh Ada Yang Kosong";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_pantau_kedatangan').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-pantau-kedatangan').val('');"]);
			}else{
				return view($this->namaPath,["data"=>$response]);
			}
		}
	}
	
	public function logout(){
		$this->session->destroy();
		if($this->request->getUserAgent()->getAgentString()=="sitepak"){
			return $this->response->setJson(["message"=>"Terima Kasih","js"=>"localStorage.clear();location.replace('./index.html');"]);
		}
		return $this->response->setJSON(["js"=>"location.replace('".\base_url()."')","message"=>"Terima Kasih"]);
	}
	
	public function showCaptcha(){
		$this->fontFile=dirname(__FILE__).'/Duality.ttf';
		if($this->minLength < 3)
			$this->minLength = 3;
		if($this->maxLength > 20)
			$this->maxLength = 20;
		if($this->minLength > $this->maxLength)
			$this->maxLength = $this->minLength;
		$length = mt_rand($this->minLength,$this->maxLength);
		$letters = 'bcdfghjklmnpqrstvwxyz';
		$vowels = 'aeiou';
		$code = '';
		for($i = 0; $i < $length; ++$i)
		{
			if($i % 2 && mt_rand(0,10) > 2 || !($i % 2) && mt_rand(0,10) > 9)
				$code.=$vowels[mt_rand(0,4)];
			else
				$code.=$letters[mt_rand(0,20)];
		}
		$this->session->setFlashdata("captcha",$code);
		$image = imagecreatetruecolor($this->width,$this->height);
		$backColor = imagecolorallocate($image,
				(int)($this->backColor % 0x1000000 / 0x10000),
				(int)($this->backColor % 0x10000 / 0x100),
				$this->backColor % 0x100);
		imagefilledrectangle($image,0,0,$this->width,$this->height,$backColor);
		imagecolordeallocate($image,$backColor);
		if($this->transparent)
			imagecolortransparent($image,$backColor);
		$foreColor = imagecolorallocate($image,
				(int)($this->foreColor % 0x1000000 / 0x10000),
				(int)($this->foreColor % 0x10000 / 0x100),
				$this->foreColor % 0x100);
		$offset = 2;
		$length = strlen($code);
		$box = imagettfbbox(30,0,$this->fontFile,$code);
		$w = $box[4] - $box[0] - $offset * ($length - 1);
		$h = $box[1] - $box[5];
		$scale = min(($this->width - $this->padding * 2) / $w,($this->height - $this->padding * 2) / $h);
		$x = 10;
		$y = round($this->height * 27 / 40);
		for($i = 0; $i < $length; ++$i)
		{
			$fontSize = (int)(rand(26,32) * $scale * 0.8);
			$angle = rand(-10,10);
			$letter = $code[$i];
			$box = imagettftext($image,$fontSize,$angle,$x,$y,$foreColor,$this->fontFile,$letter);
			$x = $box[2] - $offset;
		}
		imagecolordeallocate($image,$foreColor);
		$this->response->setHeader("Pragma","public");
		$this->response->setHeader("Expires","0");
		$this->response->setCache(["no-cache","must-revalidate"]);				
		$this->response->setHeader("Content-Transfer-Encoding","binary");
		$this->response->setContentType("image/png");
		$stream = fopen('php://memory','r+');
		imagepng($image,$stream);
		rewind($stream);
		$stringdata = stream_get_contents($stream);
		imagedestroy($image);
		return $this->response->setStatusCode(200)->setBody($stringdata);
	}	
	
	public function showCaptchaTrans(){
		$this->fontFile=dirname(__FILE__).'/Caveat-VariableFont_wght.ttf';
		if($this->minLength < 3)
			$this->minLength = 3;
		if($this->maxLength > 20)
			$this->maxLength = 20;
		if($this->minLength > $this->maxLength)
			$this->maxLength = $this->minLength;
		$length = mt_rand($this->minLength,$this->maxLength);
		$letters = 'bcdfghjklmnpqrstvwxyz';
		$vowels = 'aeiou';
		$code = '';
		for($i = 0; $i < $length; ++$i)
		{
			if($i % 2 && mt_rand(0,10) > 2 || !($i % 2) && mt_rand(0,10) > 9)
				$code.=$vowels[mt_rand(0,4)];
			else
				$code.=$letters[mt_rand(0,20)];
		}
		$this->session->setFlashdata("captcha",$code);
		$image = imagecreatetruecolor($this->width,$this->height);
		$backColor = imagecolorallocate($image,248,241,245);
		imagefilledrectangle($image,0,0,$this->width,$this->height,$backColor);
		imagecolordeallocate($image,$backColor);
		if($this->transparent)
			imagecolortransparent($image,$backColor);
		$foreColor = imagecolorallocate($image,
				(int)($this->foreColor % 0x1000000 / 0x10000),
				(int)($this->foreColor % 0x10000 / 0x100),
				$this->foreColor % 0x100);
		$offset = 2;
		$length = strlen($code);
		$box = imagettfbbox(30,0,$this->fontFile,$code);
		$w = $box[4] - $box[0] - $offset * ($length - 1);
		$h = $box[1] - $box[5];
		$scale = min(($this->width - $this->padding * 2) / $w,($this->height - $this->padding * 2) / $h);
		$x = 10;
		$y = round($this->height * 27 / 40);
		for($i = 0; $i < $length; ++$i)
		{
			$fontSize = (int)(rand(26,32) * $scale * 0.8);
			$angle = rand(-10,10);
			$letter = $code[$i];
			$box = imagettftext($image,$fontSize,$angle,$x,$y,$foreColor,$this->fontFile,$letter);
			$x = $box[2] - $offset;
		}
		imagecolordeallocate($image,$foreColor);
		$this->response->setHeader("Pragma","public");
		$this->response->setHeader("Expires","0");
		$this->response->setCache(["no-cache","must-revalidate"]);				
		$this->response->setHeader("Content-Transfer-Encoding","binary");
		$this->response->setContentType("image/png");
		$stream = fopen('php://memory','r+');
		imagepng($image,$stream);
		rewind($stream);
		$stringdata = stream_get_contents($stream);
		imagedestroy($image);
		return $this->response->setStatusCode(200)->setBody($stringdata);
	}
}