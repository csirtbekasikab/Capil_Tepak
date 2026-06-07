<?php namespace App\Controllers\Pengajuan;
use App\Controllers\BaseController;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
class Kk extends BaseController
{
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
	
	function index(){
		if($this->cekSess() == 1){
			return view($this->namaPath);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_menu_permohonan').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function tambah_jiwa(){
		if($this->cekSess() == 1){
			$nik = service("session")->get("nik");
			$namaLgkp = service("session")->get("nama_lengkap");
			$noKk = service("session")->get("no_kk");
			$noKec = service("session")->get("no_kec");
			$noKel = service("session")->get("no_kel");
			$namaKec = service("session")->get("nama_kec");
			$namaKel = service("session")->get("nama_kel");
			return view($this->namaPath,["nik"=>$nik,"namaLgkp"=>$namaLgkp,"noKk"=>$noKk,"noKec"=>$noKec,"noKel"=>$noKel,"namaKec"=>$namaKec,"namaKel"=>$namaKel]);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function savePermohonanTambahJiwa(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
				$nik = service("session")->get("nik");	
				/*if(!$this->session->has("captcha") || $_POST['cek']['captcha']!=$this->session->getFlashdata("captcha")){
					return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden')"]);
				}*/
				
				$inputDocF101 = $this->validate(['doc_f101' => 'uploaded[doc_f101]|max_size[doc_f101,5120]|mime_in[doc_f101,image/jpg,image/jpeg],']);
				$inputDocNikah = $this->validate(['doc_nikah' => 'uploaded[doc_nikah]|max_size[doc_nikah,5120]|mime_in[doc_nikah,image/jpg,image/jpeg],']);
				$inputDocSKL = $this->validate(['doc_skl' => 'uploaded[doc_skl]|max_size[doc_skl,5120]|mime_in[doc_skl,image/jpg,image/jpeg],']);
				
				if(!$inputDocF101 || !$inputDocNikah || !$inputDocSKL){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$folderTanggal = date('Y-m-d');
					if(!file_exists(getcwd()."/upload/permohonan/kk/tambah_jiwa/".$folderTanggal)) {
						mkdir(getcwd()."/upload/permohonan/kk/tambah_jiwa/".$folderTanggal, 0777, true);
					}
					
					$newName = uniqid().date("YmdHis");
					$newNameDocF101 = "doc_f101_".$newName;
					$newNameDocNikah = "doc_nikah_".$newName;
					$newNameDocSKL = "doc_skl_".$newName;
					
					if(file_exists(getcwd()."/upload/permohonan/kk/tambah_jiwa/".$folderTanggal."/".$newNameDocF101.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/tambah_jiwa/".$folderTanggal."/".$newNameDocF101.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/kk/tambah_jiwa/".$folderTanggal."/".$newNameDocNikah.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/tambah_jiwa/".$folderTanggal."/".$newNameDocNikah.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/kk/tambah_jiwa/".$folderTanggal."/".$newNameDocSKL.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/tambah_jiwa/".$folderTanggal."/".$newNameDocSKL.".jpg");
					}
					
					$fileDocF101 = $this->request->getFile("doc_f101")->move(getcwd()."/upload/permohonan/kk/tambah_jiwa/".$folderTanggal."/", $newNameDocF101.".jpg");
					
					$fileDocNikah = $this->request->getFile("doc_nikah")->move(getcwd()."/upload/permohonan/kk/tambah_jiwa/".$folderTanggal."/", $newNameDocNikah.".jpg");
					
					$fileDocSKL = $this->request->getFile("doc_skl")->move(getcwd()."/upload/permohonan/kk/tambah_jiwa/".$folderTanggal."/", $newNameDocSKL.".jpg");
					
					if(!$fileDocF101 || !$fileDocNikah || !$fileDocSKL) {
						return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
					}else{
						$_POST2 = array();
						$_POST2["DAFTARID"] = $newName;
						$_POST2["AKUN"] = $this->session->get("nik");
						$_POST2["NO_KK"] = $this->session->get("no_kk");
						$_POST2["KEC"] = $this->session->get("no_kec");
						$_POST2["KEL"] = $this->session->get("no_kel");
						$_POST2["ALASAN"] = 1;
						$_POST2["SC_F101"] = $folderTanggal."/".$newNameDocF101.".jpg";
						$_POST2["SC_NIKAH"] = $folderTanggal."/".$newNameDocNikah.".jpg";
						$_POST2["SC_SKL"] = $folderTanggal."/".$newNameDocSKL.".jpg";
						
						$curl = curl_init();
						$data_string = json_encode(array("SIMPANKK"=>$_POST2));
						curl_setopt_array($curl, array(
						CURLOPT_URL => $this->urlApi."/Pengajuan/Kk/upload_permohonan_kk/simpan_permohonan_tambah_jiwa",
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
							$respon = "Pengajuan Permohonan Penambahan Jiwa Dalam Kartu Keluarga Berhasil Disimpan";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
						}elseif($response==2){
							$respon = "Pengajuan Permohonan Penambahan Jiwa Dalam Kartu Keluarga Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==0){
							$respon = "Pengajuan Permohonan Penambahan Jiwa Dalam Kartu Keluarga Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==3){
							$respon = "Nomor KK Yang Diajukan Sedang Dalam Proses Pengajuan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==4){
							$respon = "Nomor KK Yang Diajukan Sedang Dalam Proses Verifikasi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}
					}
				}
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_detail_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
	
	function kurang_jiwa(){
		if($this->cekSess() == 1){
			$nik = service("session")->get("nik");
			$namaLgkp = service("session")->get("nama_lengkap");
			$noKk = service("session")->get("no_kk");
			$noKec = service("session")->get("no_kec");
			$noKel = service("session")->get("no_kel");
			$namaKec = service("session")->get("nama_kec");
			$namaKel = service("session")->get("nama_kel");
			return view($this->namaPath,["nik"=>$nik,"namaLgkp"=>$namaLgkp,"noKk"=>$noKk,"noKec"=>$noKec,"noKel"=>$noKel,"namaKec"=>$namaKec,"namaKel"=>$namaKel]);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function savePermohonanKurangJiwa(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
				$nik = service("session")->get("nik");	
				/*if(!$this->session->has("captcha") || $_POST['cek']['captcha']!=$this->session->getFlashdata("captcha")){
					return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden')"]);
				}*/
				
				$inputDocF101 = $this->validate(['doc_f101' => 'uploaded[doc_f101]|max_size[doc_f101,5120]|mime_in[doc_f101,image/jpg,image/jpeg],']);
				$inputDocNikah = $this->validate(['doc_nikah' => 'uploaded[doc_nikah]|max_size[doc_nikah,5120]|mime_in[doc_nikah,image/jpg,image/jpeg],']);
				$inputDocKematian = $this->validate(['doc_akte_kematian' => 'uploaded[doc_akte_kematian]|max_size[doc_akte_kematian,5120]|mime_in[doc_akte_kematian,image/jpg,image/jpeg],']);
				
				if(!$inputDocF101 || !$inputDocNikah || !$inputDocKematian){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$folderTanggal = date('Y-m-d');
					if(!file_exists(getcwd()."/upload/permohonan/kk/kurang_jiwa/".$folderTanggal)) {
						mkdir(getcwd()."/upload/permohonan/kk/kurang_jiwa/".$folderTanggal, 0777, true);
					}
					
					$newName = uniqid().date("YmdHis");
					$newNameDocF101 = "doc_f101_".$newName;
					$newNameDocNikah = "doc_nikah_".$newName;
					$newNameDocKematian = "doc_kematian_".$newName;
					
					if(file_exists(getcwd()."/upload/permohonan/kk/kurang_jiwa/".$folderTanggal."/".$newNameDocF101.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/kurang_jiwa/".$folderTanggal."/".$newNameDocF101.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/kk/kurang_jiwa/".$folderTanggal."/".$newNameDocNikah.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/kurang_jiwa/".$folderTanggal."/".$newNameDocNikah.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/kk/kurang_jiwa/".$folderTanggal."/".$newNameDocKematian.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/kurang_jiwa/".$folderTanggal."/".$newNameDocKematian.".jpg");
					}
					
					$fileDocF101 = $this->request->getFile("doc_f101")->move(getcwd()."/upload/permohonan/kk/kurang_jiwa/".$folderTanggal."/", $newNameDocF101.".jpg");
					
					$fileDocNikah = $this->request->getFile("doc_nikah")->move(getcwd()."/upload/permohonan/kk/kurang_jiwa/".$folderTanggal."/", $newNameDocNikah.".jpg");
					
					$fileDocKematian = $this->request->getFile("doc_akte_kematian")->move(getcwd()."/upload/permohonan/kk/kurang_jiwa/".$folderTanggal."/", $newNameDocKematian.".jpg");
					
					if(!$fileDocF101 || !$fileDocNikah || !$fileDocKematian) {
						return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
					}else{
						$_POST2 = array();
						$_POST2["DAFTARID"] = $newName;
						$_POST2["AKUN"] = $this->session->get("nik");
						$_POST2["NO_KK"] = $this->session->get("no_kk");
						$_POST2["KEC"] = $this->session->get("no_kec");
						$_POST2["KEL"] = $this->session->get("no_kel");
						$_POST2["ALASAN"] = 2;
						$_POST2["SC_F101"] = $folderTanggal."/".$newNameDocF101.".jpg";
						$_POST2["SC_NIKAH"] = $folderTanggal."/".$newNameDocNikah.".jpg";
						$_POST2["SC_KEMATIAN"] = $folderTanggal."/".$newNameDocKematian.".jpg";
						
						$curl = curl_init();
						$data_string = json_encode(array("SIMPANKK"=>$_POST2));
						curl_setopt_array($curl, array(
						CURLOPT_URL => $this->urlApi."/Pengajuan/Kk/upload_permohonan_kk/simpan_permohonan_kurang_jiwa",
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
							$respon = "Pengajuan Permohonan Pengurangan Jiwa Dalam Kartu Keluarga Berhasil Disimpan";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
						}elseif($response==2){
							$respon = "Pengajuan Permohonan Pengurangan Jiwa Dalam Kartu Keluarga Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==0){
							$respon = "Pengajuan Permohonan Pengurangan Jiwa Dalam Kartu Keluarga Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==3){
							$respon = "Nomor KK Yang Diajaukan Sedang Dalam Proses Pengajuan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==4){
							$respon = "Nomor KK Yang Diajaukan Sedang Dalam Proses Verifikasi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}
					}
				}
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_detail_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
	
	function kk_rusak(){
		if($this->cekSess() == 1){
			$nik = service("session")->get("nik");
			$namaLgkp = service("session")->get("nama_lengkap");
			$noKk = service("session")->get("no_kk");
			$noKec = service("session")->get("no_kec");
			$noKel = service("session")->get("no_kel");
			$namaKec = service("session")->get("nama_kec");
			$namaKel = service("session")->get("nama_kel");
			return view($this->namaPath,["nik"=>$nik,"namaLgkp"=>$namaLgkp,"noKk"=>$noKk,"noKec"=>$noKec,"noKel"=>$noKel,"namaKec"=>$namaKec,"namaKel"=>$namaKel]);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function savePermohonanKkRusak(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
				$nik = service("session")->get("nik");	
				/*if(!$this->session->has("captcha") || $_POST['cek']['captcha']!=$this->session->getFlashdata("captcha")){
					return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden')"]);
				}*/
				
				$inputDocF101 = $this->validate(['doc_f101' => 'uploaded[doc_f101]|max_size[doc_f101,5120]|mime_in[doc_f101,image/jpg,image/jpeg],']);
				$inputDocNikah = $this->validate(['doc_nikah' => 'uploaded[doc_nikah]|max_size[doc_nikah,5120]|mime_in[doc_nikah,image/jpg,image/jpeg],']);
				$inputDocKk = $this->validate(['doc_kk' => 'uploaded[doc_kk]|max_size[doc_kk,5120]|mime_in[doc_kk,image/jpg,image/jpeg],']);
				
				if(!$inputDocF101 || !$inputDocNikah || !$inputDocKk){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$folderTanggal = date('Y-m-d');
					if(!file_exists(getcwd()."/upload/permohonan/kk/kk_rusak/".$folderTanggal)) {
						mkdir(getcwd()."/upload/permohonan/kk/kk_rusak/".$folderTanggal, 0777, true);
					}
					
					$newName = uniqid().date("YmdHis");
					$newNameDocF101 = "doc_f101_".$newName;
					$newNameDocNikah = "doc_nikah_".$newName;
					$newNameDocKk = "doc_kk_".$newName;
					
					if(file_exists(getcwd()."/upload/permohonan/kk/kk_rusak/".$folderTanggal."/".$newNameDocF101.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/kk_rusak/".$folderTanggal."/".$newNameDocF101.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/kk/kk_rusak/".$folderTanggal."/".$newNameDocNikah.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/kk_rusak/".$folderTanggal."/".$newNameDocNikah.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/kk/kk_rusak/".$folderTanggal."/".$newNameDocKk.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/kk_rusak/".$folderTanggal."/".$newNameDocKk.".jpg");
					}
					
					$fileDocF101 = $this->request->getFile("doc_f101")->move(getcwd()."/upload/permohonan/kk/kk_rusak/".$folderTanggal."/", $newNameDocF101.".jpg");
					
					$fileDocNikah = $this->request->getFile("doc_nikah")->move(getcwd()."/upload/permohonan/kk/kk_rusak/".$folderTanggal."/", $newNameDocNikah.".jpg");
					
					$fileDocKk = $this->request->getFile("doc_kk")->move(getcwd()."/upload/permohonan/kk/kk_rusak/".$folderTanggal."/", $newNameDocKk.".jpg");
					
					if(!$fileDocF101 || !$fileDocNikah || !$fileDocKk) {
						return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
					}else{
						$_POST2 = array();
						$_POST2["DAFTARID"] = $newName;
						$_POST2["AKUN"] = $this->session->get("nik");
						$_POST2["NO_KK"] = $this->session->get("no_kk");
						$_POST2["KEC"] = $this->session->get("no_kec");
						$_POST2["KEL"] = $this->session->get("no_kel");
						$_POST2["ALASAN"] = 3;
						$_POST2["SC_F101"] = $folderTanggal."/".$newNameDocF101.".jpg";
						$_POST2["SC_NIKAH"] = $folderTanggal."/".$newNameDocNikah.".jpg";
						$_POST2["SC_KK"] = $folderTanggal."/".$newNameDocKk.".jpg";
						
						$curl = curl_init();
						$data_string = json_encode(array("SIMPANKK"=>$_POST2));
						curl_setopt_array($curl, array(
						CURLOPT_URL => $this->urlApi."/Pengajuan/Kk/upload_permohonan_kk/simpan_permohonan_kk_rusak",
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
							$respon = "Pengajuan Permohonan Kartu Keluarga Berhasil Disimpan";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
						}elseif($response==2){
							$respon = "Pengajuan Permohonan Kartu Keluarga Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==0){
							$respon = "Pengajuan Permohonan Kartu Keluarga Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==3){
							$respon = "Nomor KK Yang Diajaukan Sedang Dalam Proses Pengajuan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==4){
							$respon = "Nomor KK Yang Diajaukan Sedang Dalam Proses Verifikasi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}
					}
				}
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_detail_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
	
	function kk_hilang(){
		if($this->cekSess() == 1){
			$nik = service("session")->get("nik");
			$namaLgkp = service("session")->get("nama_lengkap");
			$noKk = service("session")->get("no_kk");
			$noKec = service("session")->get("no_kec");
			$noKel = service("session")->get("no_kel");
			$namaKec = service("session")->get("nama_kec");
			$namaKel = service("session")->get("nama_kel");
			return view($this->namaPath,["nik"=>$nik,"namaLgkp"=>$namaLgkp,"noKk"=>$noKk,"noKec"=>$noKec,"noKel"=>$noKel,"namaKec"=>$namaKec,"namaKel"=>$namaKel]);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function savePermohonanKkHilang(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
				$nik = service("session")->get("nik");	
				/*if(!$this->session->has("captcha") || $_POST['cek']['captcha']!=$this->session->getFlashdata("captcha")){
					return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden')"]);
				}*/
				
				$inputDocF101 = $this->validate(['doc_f101' => 'uploaded[doc_f101]|max_size[doc_f101,5120]|mime_in[doc_f101,image/jpg,image/jpeg],']);
				$inputDocNikah = $this->validate(['doc_nikah' => 'uploaded[doc_nikah]|max_size[doc_nikah,5120]|mime_in[doc_nikah,image/jpg,image/jpeg],']);
				$inputDocSuratHilang = $this->validate(['doc_surat_hilang' => 'uploaded[doc_surat_hilang]|max_size[doc_surat_hilang,5120]|mime_in[doc_surat_hilang,image/jpg,image/jpeg],']);
				
				if(!$inputDocF101 || !$inputDocNikah || !$inputDocSuratHilang){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$folderTanggal = date('Y-m-d');
					if(!file_exists(getcwd()."/upload/permohonan/kk/kk_hilang/".$folderTanggal)) {
						mkdir(getcwd()."/upload/permohonan/kk/kk_hilang/".$folderTanggal, 0777, true);
					}
					
					$newName = uniqid().date("YmdHis");
					$newNameDocF101 = "doc_f101_".$newName;
					$newNameDocNikah = "doc_nikah_".$newName;
					$newNameDocSuratHilang = "doc_kk_".$newName;
					
					if(file_exists(getcwd()."/upload/permohonan/kk/kk_hilang/".$folderTanggal."/".$newNameDocF101.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/kk_hilang/".$folderTanggal."/".$newNameDocF101.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/kk/kk_hilang/".$folderTanggal."/".$newNameDocNikah.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/kk_hilang/".$folderTanggal."/".$newNameDocNikah.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/kk/kk_hilang/".$folderTanggal."/".$newNameDocSuratHilang.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/kk_hilang/".$folderTanggal."/".$newNameDocSuratHilang.".jpg");
					}
					
					$fileDocF101 = $this->request->getFile("doc_f101")->move(getcwd()."/upload/permohonan/kk/kk_hilang/".$folderTanggal."/", $newNameDocF101.".jpg");
					
					$fileDocNikah = $this->request->getFile("doc_nikah")->move(getcwd()."/upload/permohonan/kk/kk_hilang/".$folderTanggal."/", $newNameDocNikah.".jpg");
					
					$fileDocSuratHilang = $this->request->getFile("doc_surat_hilang")->move(getcwd()."/upload/permohonan/kk/kk_hilang/".$folderTanggal."/", $newNameDocSuratHilang.".jpg");
					
					if(!$fileDocF101 || !$fileDocNikah || !$fileDocSuratHilang) {
						return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
					}else{
						$_POST2 = array();
						$_POST2["DAFTARID"] = $newName;
						$_POST2["AKUN"] = $this->session->get("nik");
						$_POST2["NO_KK"] = $this->session->get("no_kk");
						$_POST2["KEC"] = $this->session->get("no_kec");
						$_POST2["KEL"] = $this->session->get("no_kel");
						$_POST2["ALASAN"] = 4;
						$_POST2["SC_F101"] = $folderTanggal."/".$newNameDocF101.".jpg";
						$_POST2["SC_NIKAH"] = $folderTanggal."/".$newNameDocNikah.".jpg";
						$_POST2["SC_KK_HILANG"] = $folderTanggal."/".$newNameDocSuratHilang.".jpg";
						
						$curl = curl_init();
						$data_string = json_encode(array("SIMPANKK"=>$_POST2));
						curl_setopt_array($curl, array(
						CURLOPT_URL => $this->urlApi."/Pengajuan/Kk/upload_permohonan_kk/simpan_permohonan_kk_hilang",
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
							$respon = "Pengajuan Permohonan Kartu Keluarga Berhasil Disimpan";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
						}elseif($response==2){
							$respon = "Pengajuan Permohonan Kartu Keluarga Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==0){
							$respon = "Pengajuan Permohonan Kartu Keluarga Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==3){
							$respon = "Nomor KK Yang Diajukan Sedang Dalam Proses Pengajuan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==4){
							$respon = "Nomor KK Yang Diajukan Sedang Dalam Proses Verifikasi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}
					}
				}
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_detail_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
	
	function kk_ubah_data(){
		if($this->cekSess() == 1){
			$nik = service("session")->get("nik");
			$namaLgkp = service("session")->get("nama_lengkap");
			$noKk = service("session")->get("no_kk");
			$noKec = service("session")->get("no_kec");
			$noKel = service("session")->get("no_kel");
			$namaKec = service("session")->get("nama_kec");
			$namaKel = service("session")->get("nama_kel");
			return view($this->namaPath,["nik"=>$nik,"namaLgkp"=>$namaLgkp,"noKk"=>$noKk,"noKec"=>$noKec,"noKel"=>$noKel,"namaKec"=>$namaKec,"namaKel"=>$namaKel]);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function savePermohonanUbahData(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
				$nik = service("session")->get("nik");	
				/*if(!$this->session->has("captcha") || $_POST['cek']['captcha']!=$this->session->getFlashdata("captcha")){
					return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden')"]);
				}*/
				
				if(empty($this->request->getPost("data_ubah[]"))){
					return $this->response->setStatusCode("404")->setJSON(["message"=>"Wajib Pilih Salah Satu Data Yang Diubah"]);
				}
				
				$inputDocF106 = $this->validate(['doc_f106' => 'uploaded[doc_f106]|max_size[doc_f106,5120]|mime_in[doc_f106,image/jpg,image/jpeg],']);
				
				if(!$inputDocF106){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$folderTanggal = date('Y-m-d');
					if(!file_exists(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal)) {
						mkdir(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal, 0777, true);
					}
					
					$newName = uniqid().date("YmdHis");
					$newNameDocF106 = "doc_f106_".$newName;
					
					if(file_exists(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNameDocF106.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNameDocF106.".jpg");
					}
					$fileDocF106 = $this->request->getFile("doc_f106")->move(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/", $newNameDocF106.".jpg");
					
					if(!empty($_FILES['doc_pendidikan']['name'])){
						$newNamePendidikan = "sc_pendidikan_".$newName;
						if(file_exists(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNamePendidikan.".jpg")) {
							unlink(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNamePendidikan.".jpg");
						}
						$filePendidikan = $this->request->getFile("doc_pendidikan")->move(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/", $newNamePendidikan.".jpg");
						
						if(!$filePendidikan) {
							return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
						}
					}
					if(!empty($_FILES['doc_pekerjaan']['name'])){
						$newNamePekerjaan = "sc_pekerjaan_".$newName;
						if(file_exists(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNamePekerjaan.".jpg")) {
							unlink(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNamePekerjaan.".jpg");
						}
						$filePekerjaan = $this->request->getFile("doc_pekerjaan")->move(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/", $newNamePekerjaan.".jpg");
						
						if(!$filePekerjaan) {
							return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
						}
					}
					if(!empty($_FILES['doc_agama']['name'])){
						$newNameAgama = "sc_agama_".$newName;
						if(file_exists(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNameAgama.".jpg")) {
							unlink(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNameAgama.".jpg");
						}
						$fileAgama = $this->request->getFile("doc_agama")->move(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/", $newNameAgama.".jpg");
						
						if(!$fileAgama) {
							return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
						}
					}
					if(!empty($_FILES['doc_nikah']['name'])){
						$newNameNikah = "sc_nikah_".$newName;
						if(file_exists(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNameNikah.".jpg")) {
							unlink(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNameNikah.".jpg");
						}
						$fileNikah = $this->request->getFile("doc_nikah")->move(getcwd()."/upload/permohonan/kk/ubah_data/".$folderTanggal."/", $newNameNikah.".jpg");
						
						if(!$fileNikah) {
							return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
						}
					}
					
					if(!$fileDocF106) {
						return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
					}else{
						$_POST2 = array();
						$_POST2["DAFTARID"] = $newName;
						$_POST2["AKUN"] = $this->session->get("nik");
						$_POST2["NIK"] = $_POST["input"]["NIK"];
						$_POST2["NAMA_LGKP"] = $_POST["input"]["NAMA"];
						$_POST2["NO_KK"] = $this->session->get("no_kk");
						$_POST2["NO_KEC"] = $this->session->get("no_kec");
						$_POST2["NO_KEL"] = $this->session->get("no_kel");
						$_POST2["ALASAN"] = 5;
						$_POST2["SC_F106"] = "upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNameDocF106.".jpg";
						if(!empty($_FILES['doc_pekerjaan']['name'])){
							$_POST2["SC_PEKERJAAN"] = "upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNamePekerjaan.".jpg";
						}
						if(!empty($_FILES['doc_pendidikan']['name'])){
							$_POST2["SC_PENDIDIKAN"] = "upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNamePendidikan.".jpg";
						}
						if(!empty($_FILES['doc_agama']['name'])){
							$_POST2["SC_AGAMA"] = "upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNameAgama.".jpg";
						}
						if(!empty($_FILES['doc_nikah']['name'])){
							$_POST2["SC_NIKAH"] = "upload/permohonan/kk/ubah_data/".$folderTanggal."/".$newNameNikah.".jpg";
						}
						$_POST2["DATA_UBAH"] = implode(";",$this->request->getPost("data_ubah[]"));
						$_POST2["STATUS"] = 1;
						
						$curl = curl_init();
						$data_string = json_encode(array("SIMPANKK"=>$_POST2));
						curl_setopt_array($curl, array(
						CURLOPT_URL => $this->urlApi."/Pengajuan/Kk/upload_permohonan_kk/simpan_permohonan_ubah_data",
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
							$respon = "Pengajuan Permohonan Perubahan Biodata Dalam Kartu Keluarga Berhasil Disimpan";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
						}elseif($response==2){
							$respon = "Pengajuan Permohonan Perubahan Biodata Dalam Kartu Keluarga Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==0){
							$respon = "Pengajuan Permohonan Perubahan Biodata Dalam Kartu Keluarga Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==3){
							$respon = "Nomor KK Yang Diajaukan Sedang Dalam Proses Pengajuan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==4){
							$respon = "Nomor KK Yang Diajaukan Sedang Dalam Proses Verifikasi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}
					}
				}
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_detail_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}

	function kk_baru_nikah(){
		if($this->cekSess() == 1){
			$nik = service("session")->get("nik");
			$namaLgkp = service("session")->get("nama_lengkap");
			$noKk = service("session")->get("no_kk");
			$noKec = service("session")->get("no_kec");
			$noKel = service("session")->get("no_kel");
			$namaKec = service("session")->get("nama_kec");
			$namaKel = service("session")->get("nama_kel");
			return view($this->namaPath,["nik"=>$nik,"namaLgkp"=>$namaLgkp,"noKk"=>$noKk,"noKec"=>$noKec,"noKel"=>$noKel,"namaKec"=>$namaKec,"namaKel"=>$namaKel]);
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function savePermohonanBaruNikah(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
				$nik = service("session")->get("nik");	
				/*if(!$this->session->has("captcha") || $_POST['cek']['captcha']!=$this->session->getFlashdata("captcha")){
					return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden')"]);
				}*/
				
				$inputDocF101 = $this->validate(['doc_f101' => 'uploaded[doc_f101]|max_size[doc_f101,5120]|mime_in[doc_f101,image/jpg,image/jpeg],']);
				$inputDocNikah = $this->validate(['doc_nikah' => 'uploaded[doc_nikah]|max_size[doc_nikah,5120]|mime_in[doc_nikah,image/jpg,image/jpeg],']);
				$inputDocKtpPasangan = $this->validate(['doc_ktp_pasangan' => 'uploaded[doc_ktp_pasangan]|max_size[doc_ktp_pasangan,5120]|mime_in[doc_ktp_pasangan,image/jpg,image/jpeg],']);
				$inputDocPasangan = $this->validate(['doc_pasangan' => 'uploaded[doc_pasangan]|max_size[doc_pasangan,5120]|mime_in[doc_pasangan,image/jpg,image/jpeg],']);
				
				if(!$inputDocF101 || !$inputDocNikah || !$inputDocPasangan || !$inputDocKtpPasangan){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$folderTanggal = date('Y-m-d');
					if(!file_exists(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal)) {
						mkdir(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal, 0777, true);
					}
					
					$newName = uniqid().date("YmdHis");
					$newNameDocF101 = "doc_f101_".$newName;
					$newNameDocNikah = "doc_nikah_".$newName;
					$newNameDocKtpPasangan = "doc_ktp_pasangan_".$newName;
					$newNameDocPasangan = "doc_pasangan_".$newName;
					
					if(file_exists(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/".$newNameDocF101.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/".$newNameDocF101.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/".$newNameDocNikah.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/".$newNameDocNikah.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/".$newNameDocKtpPasangan.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/".$newNameDocKtpPasangan.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/".$newNameDocPasangan.".jpg")) {
						unlink(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/".$newNameDocPasangan.".jpg");
					}
					
					$fileDocF101 = $this->request->getFile("doc_f101")->move(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/", $newNameDocF101.".jpg");
					
					$fileDocNikah = $this->request->getFile("doc_nikah")->move(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/", $newNameDocNikah.".jpg");
					
					$fileDocKtpPasangan = $this->request->getFile("doc_ktp_pasangan")->move(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/", $newNameDocKtpPasangan.".jpg");
					
					$fileDocPasangan = $this->request->getFile("doc_pasangan")->move(getcwd()."/upload/permohonan/kk/baru_nikah/".$folderTanggal."/", $newNameDocPasangan.".jpg");
					
					if(!$fileDocF101 || !$fileDocNikah || !$fileDocKtpPasangan || !$fileDocPasangan) {
						return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
					}else{
						$_POST2 = array();
						$_POST2["DAFTARID"] = $newName;
						$_POST2["AKUN"] = $this->session->get("nik");
						$_POST2["NIK"] = $this->session->get("nik");
						$_POST2["NAMA_LGKP"] = $this->session->get("nama_lengkap");
						$_POST2["NO_KK"] = $this->session->get("no_kk");
						$_POST2["KEC"] = $this->session->get("no_kec");
						$_POST2["KEL"] = $this->session->get("no_kel");
						$_POST2["NIK_PASANGAN"] = $_POST["input"]["NIK_PASANGAN"];
						$_POST2["NAMA_LGKP_PASANGAN"] = $_POST["input"]["NAMA_PASANGAN"];
						$_POST2["ALASAN"] = 6;
						$_POST2["SC_F101"] = $folderTanggal."/".$newNameDocF101.".jpg";
						$_POST2["SC_NIKAH"] = $folderTanggal."/".$newNameDocNikah.".jpg";
						$_POST2["SC_KTP_PASANGAN"] = $folderTanggal."/".$newNameDocKtpPasangan.".jpg";
						$_POST2["SC_PASANGAN"] = $folderTanggal."/".$newNameDocPasangan.".jpg";
						
						$curl = curl_init();
						$data_string = json_encode(array("SIMPANKK"=>$_POST2));
						curl_setopt_array($curl, array(
						CURLOPT_URL => $this->urlApi."/Pengajuan/Kk/upload_permohonan_kk/simpan_permohonan_baru_nikah",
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
							$respon = "Pengajuan Permohonan Kartu Keluarga Baru Karena Membentuk Keluarga Baru Berhasil Disimpan";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
						}elseif($response==2){
							$respon = "Pengajuan Permohonan Kartu Keluarga Baru Karena Membentuk Keluarga Baru Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==0){
							$respon = "Pengajuan Permohonan Kartu Keluarga Baru Karena Membentuk Keluarga Baru Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==3){
							$respon = "Nomor KK Yang Diajukan Sedang Dalam Proses Pengajuan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==4){
							$respon = "Nomor KK Yang Diajukan Sedang Dalam Proses Verifikasi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}
					}
				}
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_detail_permohonan_kk').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
}