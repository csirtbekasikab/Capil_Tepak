<?php namespace App\Controllers\Beranda;
use App\Controllers\BaseController;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
class Personal extends BaseController{
	function cekSess() {
		$_POST2["NIK"] 		= service("session")->get("nik");
		$_POST2["NAMA"] 	= service("session")->get("nama_lengkap");
		$_POST2["NO_KK"] 	= service("session")->get("no_kk");
		$_POST2["KEC"] 		= service("session")->get("no_kec");
		$_POST2["KEL"] 		= service("session")->get("no_kel");
		$_POST2["NO_HP"] 	= service("session")->get("hp");
		$_POST2["EMAIL"] 	= service("session")->get("email");
		
		$curl = curl_init();
		$data_string = json_encode(array("CEK_SESS"=>$_POST2));
		curl_setopt_array($curl, array(
		CURLOPT_URL => $this->urlApi."/Beranda/Personal/profil/cek_session",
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
		return $response;
	}
	
	function menu_permohonan(){
		if($this->cekSess() == 1){
			$nik = service("session")->get("nik");
			$namaLgkp = service("session")->get("nama_lengkap");
			$noKk = service("session")->get("no_kk");
			$noKec = service("session")->get("no_kec");
			$noKel = service("session")->get("no_kel");
			$namaKec = service("session")->get("nama_kec");
			$namaKel = service("session")->get("nama_kel");
			return view($this->namaPath,["nik"=>$nik,"namaLgkp"=>$namaLgkp,"noKk"=>$noKk,"noKec"=>$noKec,"noKel"=>$noKel,"namaKec"=>$namaKec,"namaKel"=>$namaKel,"noHp"=>$noHp]);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_1').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function ubahPassword(){
		if($this->cekSess() == 1){
			$nik = service("session")->get("nik");
			if($this->request->getMethod()=="get"){
				return view($this->namaPath,["nik"=>$nik]);
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_1').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function savePassword(){
		if($this->cekSess() == 1){
			if(!$this->session->has("captcha") || $_POST['cek']['captcha-ubah-password']!=$this->session->getFlashdata("captcha")){
				return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_ubah_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-password').val('');"]);
			}
			
			$curl = curl_init();
			$data_string = json_encode(array("LUPA_PASS"=>$_POST['input']));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Beranda/Personal/profil/update_password",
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
				$respon = "Password Berhasil Diubah";
				return $this->response->setJSON(["js"=>"cash('#logOut').trigger('click')"]);
			}elseif($response==2){
				$respon = "Harap Periksa Kembali Password Anda";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-password').val('');"]);
			}elseif($response==0){
				$respon = "Permintaan Ubah Password Gagal, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-password').val('');"]);
			}elseif($response==3){
				$respon = "Permintaan Ubah Password Gagal, Tidak Boleh Ada Inputan Yang Kosong";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_password').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-password').val('');"]);
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_2').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}

	function ubahNohp(){
		if($this->cekSess() == 1){
			$nik = service("session")->get("nik");
			if($this->request->getMethod()=="get"){
				return view($this->namaPath,["nik"=>$nik]);
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_1').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}

	function saveNohp(){
		if($this->cekSess() == 1){
			if(!$this->session->has("captcha") || $_POST['cek']['captcha-ubah-no-hp']!=$this->session->getFlashdata("captcha")){
				return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-no-hp').val('');"]);
			}
			
			$_POST["input"]["NIK"] = $this->session->get("nik");
			
			$curl = curl_init();
			$data_string = json_encode(array("UBAH_NO_HP"=>$_POST["input"]));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Beranda/Personal/profil/token_update_no_hp",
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
				$respon = "Silakan Cek E-Mail Anda Untuk Melakukan Perubahan Nomor Handphone";
				return $this->response->setJSON(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-no-hp').val('');cash('#lanjutAktivasiNoHp').removeAttr('disabled');cash('#keAktivasiUbahNoHp').trigger('click');"]);
			}elseif($response==2){
				$respon = "Harap Periksa Kembali Nomor Handphone Yang Diinputkan";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-no-hp').val('');"]);
			}elseif($response==0){
				$respon = "Pengajuan Perubahan Nomor Handphone Gagal, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-no-hp').val('');"]);
			}elseif($response==3){
				$respon = "Pengajuan Perubahan Nomor Handphone Gagal, Inputan Tidak Boleh Ada Yang Kosong";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-no-hp').val('');"]);
			}elseif($response==4){
				$respon = "Token Gagal Dikirim, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-no-hp').val('');"]);
			}elseif($response==5){
				$respon = "Pengajuan Perubahan Nomor Handphone Gagal, Nomor Handphone Baru Yang Diinputkan Sudah Terdaftar";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-no-hp').val('');"]);
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_2').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
	
	function aktivasiNoHp(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
				if(!$this->session->has("captcha") || $_POST['cek']['captcha-aktivasi-ubah-no-hp']!=$this->session->getFlashdata("captcha")){
					return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_aktivasi_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-no-hp').val('');"]);
				}
				
				$_POST["input"]["NIK"] = $this->session->get("nik");
				$_POST["input"]["OLD_NO_HP"] = $this->session->get("hp");
				
				$curl = curl_init();
				$data_string = json_encode(array("AKTIVASI_NO_HP"=>$_POST["input"]));
				curl_setopt_array($curl, array(
				CURLOPT_URL => $this->urlApi."/Beranda/Personal/profil/aktivasi_token_update_no_hp",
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
					$respon = "Perubahan Nomor Handphone Telah Berhasil Dilakukan. Silahkan Login Ulang Kembali";
					return $this->response->setJSON(["message"=>$respon,"js"=>"setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
				}elseif($response==2){
					$respon = "Harap Periksa Kembali Data Yang Diinputkan";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_aktivasi_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-no-hp').val('');"]);
				}elseif($response==0){
					$respon = "Pengajuan Perubahan Nomor Handphone Gagal, Silakan Coba Beberapa Saat Lagi";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_aktivasi_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-no-hp').val('');"]);
				}elseif($response==3){
					$respon = "Pengajuan Perubahan Nomor Handphone Gagal, Inputan Tidak Boleh Ada Yang Kosong";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_aktivasi_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-no-hp').val('');"]);
				}elseif($response==4){
					$respon = "Sistem Bermasalah, Silakan Coba Beberapa Saat Lagi";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_aktivasi_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-no-hp').val('');"]);
				}elseif($response==5){
					$respon = "Token Expired, Silakan Ulangi Kembali";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#backAktivasiToUbahNoHp').trigger('click');cash('#lanjutAktivasiNoHp').removeAttr('disabled');cash('#image_captcha_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-no-hp').val('');"]);
				}elseif($response==6){
					$respon = "Anda Belum Pernah Melakukan Pengajuan Perubahan Nomor Handphone";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#backAktivasiToUbahNoHp').trigger('click');cash('#lanjutAktivasiNoHp').removeAttr('disabled');cash('#image_captcha_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-no-hp').val('');"]);
				}elseif($response==7){
					$respon = "Harap Periksa Kembali Data Yang Diinputkan";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_aktivasi_ubah_no_hp').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-no-hp').val('');"]);
				}
			}else{
				return view($this->namaPath);
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_3').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}

	function ubahEmail(){
		if($this->cekSess() == 1){
			$nik = service("session")->get("nik");
			if($this->request->getMethod()=="get"){
				return view($this->namaPath,["nik"=>$nik]);
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_1').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function saveEmail(){
		if($this->cekSess() == 1){
			if(!$this->session->has("captcha") || $_POST['cek']['captcha-ubah-email']!=$this->session->getFlashdata("captcha")){
				return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-email').val('');"]);
			}
			
			$_POST["input"]["NIK"] = $this->session->get("nik");
			
			$curl = curl_init();
			$data_string = json_encode(array("UBAH_EMAIL"=>$_POST['input']));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Beranda/Personal/profil/token_update_email",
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
				$respon = "Silakan Cek E-Mail Anda Untuk Melakukan Perubahan E-Mail";
				return $this->response->setJSON(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-email').val('');cash('#lanjutAktivasiEmail').removeAttr('disabled');cash('#keAktivasiUbahEmail').trigger('click');"]);
			}elseif($response==2){
				$respon = "Harap Periksa Kembali E-Mail Yang Diinputkan";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-email').val('');"]);
			}elseif($response==0){
				$respon = "Pengajuan Perubahan E-Mail Gagal, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-email').val('');"]);
			}elseif($response==3){
				$respon = "Pengajuan Perubahan E-Mail Gagal, Inputan Tidak Boleh Ada Yang Kosong";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-email').val('');"]);
			}elseif($response==4){
				$respon = "Token Gagal Dikirim, Silakan Coba Beberapa Saat Lagi";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-email').val('');"]);
			}elseif($response==5){
				$respon = "Pengajuan Perubahan E-Mail Gagal, E-Mail Baru Yang Diinputkan Sudah Terdaftar";
				return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-email').val('');"]);
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_2').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
	
	function aktivasiEmail(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
				if(!$this->session->has("captcha") || $_POST['cek']['captcha-aktivasi-ubah-email']!=$this->session->getFlashdata("captcha")){
					return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_aktivasi_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-email').val('');"]);
				}
				
				$_POST["input"]["NIK"] = $this->session->get("nik");
				$_POST["input"]["OLD_EMAIL"] = $this->session->get("email");
				
				$curl = curl_init();
				$data_string = json_encode(array("AKTIVASI_EMAIL"=>$_POST["input"]));
				curl_setopt_array($curl, array(
				CURLOPT_URL => $this->urlApi."/Beranda/Personal/profil/aktivasi_token_update_email",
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
					$respon = "Perubahan E-Mail Telah Berhasil Dilakukan. Silahkan Login Ulang Kembali";
					return $this->response->setJSON(["message"=>$respon,"js"=>"setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
				}elseif($response==2){
					$respon = "Harap Periksa Kembali Data Yang Diinputkan";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_aktivasi_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-email').val('');"]);
				}elseif($response==0){
					$respon = "Pengajuan Perubahan E-Mail Gagal, Silakan Coba Beberapa Saat Lagi";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_aktivasi_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-email').val('');"]);
				}elseif($response==3){
					$respon = "Pengajuan Perubahan E-Mail Gagal, Inputan Tidak Boleh Ada Yang Kosong";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_aktivasi_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-email').val('');"]);
				}elseif($response==4){
					$respon = "Sistem Bermasalah, Silakan Coba Beberapa Saat Lagi";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_aktivasi_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-email').val('');"]);
				}elseif($response==5){
					$respon = "Token Expired, Silakan Ulangi Kembali";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#backAktivasiToUbahEmail').trigger('click');cash('#lanjutAktivasiEmail').removeAttr('disabled');cash('#image_captcha_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-email').val('');"]);
				}elseif($response==6){
					$respon = "Anda Belum Pernah Melakukan Pengajuan Perubahan E-Mail";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#backAktivasiToUbahEmail').trigger('click');cash('#lanjutAktivasiEmail').removeAttr('disabled');cash('#image_captcha_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-email').val('');"]);
				}elseif($response==7){
					$respon = "Harap Periksa Kembali Data Yang Diinputkan";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#image_captcha_aktivasi_ubah_email').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-aktivasi-ubah-email').val('');"]);
				}
			}else{
				return view($this->namaPath);
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_3').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
	
	function ubahProfil(){
		if($this->cekSess() == 1){
			$nama_lengkap	= service("session")->get("nama_lengkap");
			$nik			= service("session")->get("nik");
			$no_kk			= service("session")->get("no_kk");
			$email			= service("session")->get("email");
			$hp				= service("session")->get("hp");
			$namaKec		= service("session")->get("nama_kec");
			$namaKel		= service("session")->get("nama_kel");
			
			$_POST2["NIK"] = service("session")->get("nik");
			
			$curl = curl_init();
			$data_string = json_encode(array("CEK_DATA_PROFIL"=>$_POST2));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Beranda/Personal/profil/cek_profil",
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
			if($dataUser['path_kk'] != NULL){
				$doc_kk = 1;
				$path_kk = $dataUser['path_kk'];
			}else{
				$doc_kk = 0;
				$path_kk = "";
			}
			
			if($dataUser['foto'] != NULL){
				$doc_foto_profil = 1;
				$path_foto_profil = $dataUser['foto'];
			}else{
				$doc_foto_profil = 0;
				$path_foto_profil = "";
			}
			
			return view($this->namaPath,["nama_lengkap"=>$nama_lengkap,"nik"=>$nik,"no_kk"=>$dataUser['no_kk'],"alamat"=>$dataUser['alamat'],"no_kec"=>$dataUser['kec'],"no_kel"=>$dataUser['kel'],'email'=>$email,"hp"=>$hp,"doc_kk"=>$doc_kk,"path_kk"=>$path_kk,"doc_foto_profil"=>$doc_foto_profil,"path_foto_profil"=>$path_foto_profil,"namaKec"=>$namaKec,"namaKel"=>$namaKel]);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_1').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function saveProfil(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
				$nik = service("session")->get("nik");	
				/*if(!$this->session->has("captcha") || $_POST['cek']['captcha_ubah_profil']!=$this->session->getFlashdata("captcha")){
					return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_ubah_profil').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-ubah-profil').val('');"]);
				}*/
				
				if(!empty($_FILES['doc_kk']['name'])){
					$inputDocKk = $this->validate(['doc_kk' => 'uploaded[doc_kk]|max_size[doc_kk,5120]|mime_in[doc_kk,image/jpg,image/jpeg,image/png],']);
				}
				
				if(!empty($_FILES['doc_kk']['name']) && !$inputDocKk){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Foto / Gambar Harus Format JPG / JPEG / PNG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$folderTanggal = date('Y-m-d');
					if(!file_exists(getcwd()."/upload/permohonan/ubah_profil/".$folderTanggal)) {
						mkdir(getcwd()."/upload/permohonan/ubah_profil/".$folderTanggal, 0777, true);
					}
					
					$newName = uniqid().date("YmdHis");
					
					if(!empty($_FILES['doc_kk']['name'])){
						$newNameDocKk = "doc_kk_".$newName;
					}
					
					if(!empty($_FILES['doc_kk']['name'])){
						if(file_exists(getcwd()."/upload/permohonan/ubah_profil/".$folderTanggal."/".$newNameDocKk.".jpg")) {
							unlink(getcwd()."/upload/permohonan/ubah_profil/".$folderTanggal."/".$newNameDocKk.".jpg");
						}
					}
					
					if(!empty($_FILES['doc_kk']['name'])){
						$fileDocKk = $this->request->getFile("doc_kk")->move(getcwd()."/upload/permohonan/ubah_profil/".$folderTanggal."/", $newNameDocKk.".jpg");
						$copiedDocKk = copy(getcwd()."/upload/permohonan/ubah_profil/".$folderTanggal."/".$newNameDocKk.".jpg",getcwd()."/upload/kk/".$newNameDocKk.".jpg");
					}
					
					if(!empty($_FILES['doc_kk']['name']) && !$fileDocKk && !$copiedDocKk) {
						return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
					}else{
						$_POST2 = array();
						$_POST2["HISTORYID"] = $newName;
						$_POST2["AKUN"] = $this->session->get("nik");
						$_POST2["NIK"] = $this->session->get("nik");
						$_POST2["NAMA"] = $this->session->get("nama_lengkap");
						$_POST2["NO_KK"] = $_POST["input"]["NO_KK"];
						$_POST2["KEC"] = $_POST["input"]["KEC"];
						$_POST2["KEL"] = $_POST["input"]["KEL"];
						$_POST2["ALAMAT"] = $_POST["input"]["ALAMAT"];
						//$_POST2["NO_HP"] = $_POST["input"]["NO_HP"];
						//$_POST2["EMAIL"] = $_POST["input"]["EMAIL"];
						if(!empty($_FILES['doc_kk']['name'])){
							$_POST2["PATH_KK"] = 'upload/permohonan/ubah_profil/'.$folderTanggal."/".$newNameDocKk.".jpg";
						}
						if(empty($_FILES['doc_kk']['name'])){
							$_POST2["PATH_KK"] = "";
						}
						$_POST2["STATUS"] = 2;
						
						$curl = curl_init();
						$data_string = json_encode(array("SIMPANUBAHPROFIL"=>$_POST2));
						curl_setopt_array($curl, array(
						CURLOPT_URL => $this->urlApi."/Beranda/Personal/profil/simpan_ubah_profil",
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
							$respon = "Pengajuan Permohonan Perbaharui Profil Data Alamat Berhasil Disimpan";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
						}elseif($response==2){
							$respon = "Pengajuan Permohonan Perbaharui Profil Data Alamat Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==0){
							$respon = "Pengajuan Permohonan Perbaharui Profil Data Alamat Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==3){
							$respon = "Permohonan Sedang Dalam Proses Pengajuan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==4){
							$respon = "Permohonan Sedang Dalam Proses Verifikasi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==5){
							$respon = "Tidak Ada Pembaharuan Profil Data Alamat Yang Dilakukan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==6){
							$respon = "Pengajuan Permohonan Perbaharui Profil Data Alamat Gagal Disimpan, Inputan Tidak Boleh Ada Yang Kosong";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}
					}
				}
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_2').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
	
	function ubahFotoProfil(){
		if($this->cekSess() == 1){
			$nama_lengkap	= service("session")->get("nama_lengkap");
			$nik			= service("session")->get("nik");
			$no_kk			= service("session")->get("no_kk");
			$email			= service("session")->get("email");
			$hp				= service("session")->get("hp");
			$namaKec		= service("session")->get("nama_kec");
			$namaKel		= service("session")->get("nama_kel");
			
			$_POST2["NIK"] = service("session")->get("nik");
			
			$curl = curl_init();
			$data_string = json_encode(array("CEK_DATA_PROFIL"=>$_POST2));
			curl_setopt_array($curl, array(
			CURLOPT_URL => $this->urlApi."/Beranda/Personal/profil/cek_profil",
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
			if($dataUser['path_kk'] != NULL){
				$doc_kk = 1;
				$path_kk = $dataUser['path_kk'];
			}else{
				$doc_kk = 0;
				$path_kk = "";
			}
			
			if($dataUser['foto'] != NULL){
				$doc_foto_profil = 1;
				$path_foto_profil = $dataUser['foto'];
			}else{
				$doc_foto_profil = 0;
				$path_foto_profil = "";
			}
			
			return view($this->namaPath,["nama_lengkap"=>$nama_lengkap,"nik"=>$nik,"no_kk"=>$no_kk,"alamat"=>$dataUser['alamat'],"no_kec"=>$dataUser['kec'],"no_kel"=>$dataUser['kel'],'email'=>$email,"hp"=>$hp,"doc_kk"=>$doc_kk,"path_kk"=>$path_kk,"doc_foto_profil"=>$doc_foto_profil,"path_foto_profil"=>$path_foto_profil,"namaKec"=>$namaKec,"namaKel"=>$namaKel]);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_1').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function saveFotoProfil(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
				$nik = service("session")->get("nik");	
				if(!empty($_FILES['doc_foto_profil']['name'])){
					$inputFotoProfil = $this->validate(['doc_foto_profil' => 'uploaded[doc_foto_profil]|max_size[doc_foto_profil,5120]|mime_in[doc_foto_profil,image/jpg,image/jpeg,image/png],']);
				}
				
				if((!empty($_FILES['doc_foto_profil']['name']) && !$inputFotoProfil)){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Foto / Gambar Harus Format JPG / JPEG / PNG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$newName = uniqid().date("YmdHis");
					if(!empty($_FILES['doc_foto_profil']['name'])){
						$newNameFotoProfil = "foto_profil_".$newName;
					}
					
					$_POST3 = array();
					$_POST3["NIK"] = $this->session->get("nik");
					$_POST3["NAMA"] = $this->session->get("nama_lengkap");
					if(!empty($_FILES['doc_foto_profil']['name'])){
						$_POST3["FOTO"] = 'upload/foto_profile/'.$newNameFotoProfil.".jpg";
					}
					if(empty($_FILES['doc_foto_profil']['name'])){
						$_POST3["FOTO"] = "";
					}
					
					$curl = curl_init();
					$data_string = json_encode(array("SIMPANSRCPROFIL"=>$_POST3));
					curl_setopt_array($curl, array(
					CURLOPT_URL => $this->urlApi."/Beranda/Personal/profil/simpan_ubah_foto_profil",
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
					$listData = json_decode($response,true);
					//var_dump($listData["pathFotoLama"]);
					//var_dump($response);
					if($listData["status"]==1){
						if(!empty($_FILES['doc_foto_profil']['name'])){
							$fileFotoProfil = $this->request->getFile("doc_foto_profil")->move(getcwd()."/upload/foto_profile/", $newNameFotoProfil.".jpg");
						}
						
						if(!empty($_FILES['doc_foto_profil']['name']) && !$fileFotoProfil) {
							$respon = "Foto Profil Gagal Diupload, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}else{
							if($listData["pathFotoLama"] != null){
								if(file_exists(getcwd()."/".$listData["pathFotoLama"])) {
									unlink(getcwd()."/".$listData["pathFotoLama"]);
								}
							}
							$respon = "Foto Profil Berhasil Diupload";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"location.reload(true);"]);
						}
					}elseif($listData["status"]==2){
						$respon = "Foto Profil Gagal Diupload, NIK Tidak Terdaftar";
						return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
					}elseif($listData["status"]==0){
						$respon = "Foto Profil Gagal Diupload, Silakan Coba Beberapa Saat Lagi";
						return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
					}elseif($listData["status"]==3){
						$respon = "Tidak Ada Perubahan Foto Profil Yang Dilakukan";
						return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
					}
				}
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_2').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
	
	function profile(){
		if($this->cekSess() == 1){
			$nama_lengkap	= service("session")->get("nama_lengkap");
			$nik			= service("session")->get("nik");
			$no_kk			= service("session")->get("no_kk");
			$email			= service("session")->get("email");
			$hp				= service("session")->get("hp");
			$alamat			= service("session")->get("alamat");
			$namaKec		= service("session")->get("nama_kec");
			$namaKel		= service("session")->get("nama_kel");
			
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
			if($dataUser['path_kk'] != NULL){
				$doc_kk = 1;
				$path_kk = $dataUser['path_kk'];
			}else{
				$doc_kk = 0;
				$path_kk = "";
			}
			
			if($dataUser['foto'] != NULL){
				$doc_foto_profil = 1;
				$path_foto_profil = $dataUser['foto'];
			}else{
				$doc_foto_profil = 0;
				$path_foto_profil = "";
			}
			
			$_POST3["TANGGAL"] = date("d-m-Y");
			
			$curl2 = curl_init();
			$data_string2 = json_encode(array("CEK_TGL_LIBUR"=>$_POST3));
			curl_setopt_array($curl2, array(
			CURLOPT_URL => $this->urlApi."/Beranda/Personal/upload_kk/cek_tgl_libur",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER =>false,	
			CURLOPT_SSL_VERIFYHOST =>false,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST =>  "POST",
			CURLOPT_POSTFIELDS =>$data_string2,
			CURLOPT_HTTPHEADER => array(
				'Content-Type: '.$this->request->getPost("input[content-type]")
				),
			));
			
			$response2 = curl_exec($curl2);
			curl_close($curl2);
			
			$dataTanggal=json_decode($response2, true);
			if($dataTanggal['tanggal'] != NULL){
				$validasiTanggal = "Tanggal Libur";
			}else{
				$validasiTanggal = "Bukan Tanggal Libur";
			}
			
			return view($this->namaPath,["nama_lengkap"=>$nama_lengkap,"nik"=>$nik,"no_kk"=>$dataUser['no_kk'],'email'=>$email,"hp"=>$hp,"doc_kk"=>$doc_kk,"path_kk"=>$path_kk,"doc_foto_profil"=>$doc_foto_profil,"path_foto_profil"=>$path_foto_profil,"namaKec"=>$dataUser['nama_kec'],"namaKel"=>$dataUser['nama_kel'],"alamat"=>$dataUser['alamat'],"validasiTanggal"=>$validasiTanggal]);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_1').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function upload_kk(){
		if($this->cekSess() == 1){
			if($this->request->getMethod()=="get"){
				$nik = service("session")->get("nik");
				return view($this->namaPath,["nik"=>$nik]);
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_1').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function simpanKk(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
					
				/*if(!$this->session->has("captcha") || $_POST['cek']['captcha_simpan_kk']!=$this->session->getFlashdata("captcha")){
					return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_simpan_kk').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden');cash('#cek-captcha-simpan-kk').val('');"]);
				}*/
				
				$input = $this->validate(['doc_kk' => 'uploaded[doc_kk]|max_size[doc_kk,5120]|mime_in[doc_kk,image/jpg,image/jpeg,image/png],']);
				if(!$input){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Kartu Keluarga Harus Format JPG / JPEG / PNG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$newName = uniqid().date("YmdHis").".jpg";
					
					$_POST = array();
					$_POST["NIK"] = $this->session->get("nik");
					$_POST["NO_KK"] = $this->session->get("no_kk");
					$_POST["PATH_KK"] = $newName;
					
					if(!empty($_FILES['doc_kk']['name'])){
						$_POST["DOC_KK"] = 'upload/foto_profile/'.$newNameFotoProfil.".jpg";
					}
					if(empty($_FILES['doc_kk']['name'])){
						$_POST["DOC_KK"] = "";
					}
					
					$curl = curl_init();
					$data_string = json_encode(array("SIMPANDOC"=>$_POST));
					curl_setopt_array($curl, array(
					CURLOPT_URL => $this->urlApi."/Beranda/Personal/upload_kk/simpan_kk",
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
					$listData = json_decode($response,true);
					//var_dump($listData["pathKkLama"]);
					//var_dump($response);
					if($listData["status"]==1){
						if(file_exists(getcwd()."/upload/kk/".$newName)) {
							unlink(getcwd()."/upload/kk/".$newName);
						}
						
						$fileKk = $this->request->getFile("doc_kk")->move(getcwd()."/upload/kk/", $newName);
						if(!$fileKk) {
							$respon = "Kartu Keluarga Gagal Diupload, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}else{
							if($listData["pathKkLama"] != null){
								if(file_exists(getcwd()."/".$listData["pathKkLama"])) {
									unlink(getcwd()."/".$listData["pathKkLama"]);
								}
							}
							$respon = "Kartu Keluarga Berhasil Diupload";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"location.reload(true);"]);
						}
					}elseif($listData["status"]==2){
						$respon = "Kartu Keluarga Gagal Diupload, NIK Tidak Terdaftar";
						return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
					}elseif($listData["status"]==0){
						$respon = "Kartu Keluarga Gagal Diupload, Silakan Coba Beberapa Saat Lagi";
						return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
					}elseif($listData["status"]==3){
						$respon = "Kartu Keluarga Gagal Diupload, Tidak Ada File Yang Dikirim";
						return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
					}
				}
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_2').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
	
	function pantau_permohonan(){
		if($this->cekSess() == 1){
			$nik = service("session")->get("nik");
			$namaLgkp = service("session")->get("nama_lengkap");
			$noKk = service("session")->get("no_kk");
			$noKec = service("session")->get("no_kec");
			$noKel = service("session")->get("no_kel");
			$namaKec = service("session")->get("nama_kec");
			$namaKel = service("session")->get("nama_kel");
			return view($this->namaPath,["nik"=>$nik,"namaLgkp"=>$namaLgkp,"noKk"=>$noKk,"noKec"=>$noKec,"noKel"=>$noKel,"namaKec"=>$namaKec,"namaKel"=>$namaKel,"noHp"=>$noHp]);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_1').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function listPantauPermohonan(){
		if($this->cekSess() == 1){
			$request=$this->request;
			$nik = service("session")->get("nik");
			$jenisPermohonan = $_POST['input']['JENIS_PERMOHONAN'];
			if($request->getMethod()=="post"){
				$_POST["input"]["AKUN"] = $nik;
				$curl = curl_init();
				$data_string = json_encode(array("CEK_PERMOHONAN"=>$_POST['input']));
				curl_setopt_array(
					$curl, array(
						CURLOPT_URL => $this->urlApi."/Beranda/Personal/pantauPermohonan/cekPermohonan",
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
					$respon = "Anda Belum Pernah Melakukan Permohonan KTP-EL";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
				}elseif($response == 2){
					$respon = "Anda Belum Pernah Melakukan Permohonan KIA";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
				}elseif($response == 3){
					$respon = "Anda Belum Pernah Melakukan Permohonan Kartu Keluarga";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
				}elseif($response == 4){
					$respon = "Anda Belum Pernah Melakukan Permohonan Akta Kelahiran";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
				}elseif($response == 5){
					$respon = "Anda Belum Pernah Melakukan Permohonan Surat Keterangan Pindah";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
				}elseif($response == 6){
					$respon = "Anda Belum Pernah Melakukan Permohonan Identitas Kependudukan Digital";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
				}elseif($response == 7){
					$respon = "Anda Belum Pernah Melakukan Permohonan Pekalahiria";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
				}elseif($response == 8){
					$respon = "Anda Belum Pernah Melakukan Permohonan Salam";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
				}elseif($response == 9){
					$respon = "Anda Belum Pernah Melakukan Permohonan Pengajuan Perbaharui Profil Data Alamat";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
				}elseif($response == 10){
					$respon = "Anda Tidak Memiliki Hak Untuk Inspeksi Halaman";
					return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
				}else{
					return view($this->namaPath,["data"=>$response,'jenisPermohonan'=>$jenisPermohonan]);
				}
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
}