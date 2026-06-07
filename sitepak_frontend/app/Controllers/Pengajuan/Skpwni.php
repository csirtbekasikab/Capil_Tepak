<?php namespace App\Controllers\Pengajuan;
use App\Controllers\BaseController;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
class Skpwni extends BaseController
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
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_menu_permohonan').hide();setTimeout(function(){cash('#logOut').trigger('click');},2000);"]);
		}
	}
	
	function savePermohonan(){
		if($this->cekSess() == 1){
			$request=$this->request;
			if($request->getMethod()=="post"){
				$nik = service("session")->get("nik");	
				/*if(!$this->session->has("captcha") || $_POST['cek']['captcha']!=$this->session->getFlashdata("captcha")){
					return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden')"]);
				}*/
				
				$inputDocF103 = $this->validate(['doc_f103' => 'uploaded[doc_f103]|max_size[doc_f103,5120]|mime_in[doc_f103,image/jpg,image/jpeg],']);
				$inputDocKTP = $this->validate(['doc_ktpel' => 'uploaded[doc_ktpel]|max_size[doc_ktpel,5120]|mime_in[doc_ktpel,image/jpg,image/jpeg],']);
				
				if(!$inputDocF103 || !$inputDocKTP){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$folderTanggal = date('Y-m-d');
					if(!file_exists(getcwd()."/upload/permohonan/skpwni/".$folderTanggal)) {
						mkdir(getcwd()."/upload/permohonan/skpwni/".$folderTanggal, 0777, true);
					}
					
					$newName = uniqid().date("YmdHis");
					$newNameDocF103 = "doc_f103_".$newName;
					$newNameDocKTP = "doc_ktpel_".$newName;
					
					if(file_exists(getcwd()."/upload/permohonan/skpwni/".$folderTanggal."/".$newNameDocF103.".jpg")) {
						unlink(getcwd()."/upload/permohonan/skpwni/".$folderTanggal."/".$newNameDocF103.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/skpwni/".$folderTanggal."/".$newNameDocKTP.".jpg")) {
						unlink(getcwd()."/upload/permohonan/skpwni/".$folderTanggal."/".$newNameDocKTP.".jpg");
					}
					
					$fileDocF103 = $this->request->getFile("doc_f103")->move(getcwd()."/upload/permohonan/skpwni/".$folderTanggal."/", $newNameDocF103.".jpg");
					
					$fileDocKTP = $this->request->getFile("doc_ktpel")->move(getcwd()."/upload/permohonan/skpwni/".$folderTanggal."/", $newNameDocKTP.".jpg");
					
					if(!$fileDocF103 || !$fileDocKTP) {
						return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
					}else{
						$_POST2 = array();
						$_POST2["DAFTARID"] = $newName;
						$_POST2["AKUN"] = $this->session->get("nik");
						$_POST2["NIK"] = $this->session->get("nik");
						$_POST2["NAMA_LGKP"] = $this->session->get("nama_lengkap");
						$_POST2["NO_KK"] = $this->session->get("no_kk");
						$_POST2["NO_KEC"] = $this->session->get("no_kec");
						$_POST2["NO_KEL"] = $this->session->get("no_kel");
						$_POST2["JENIS_KEPINDAHAN"] = $_POST["input"]["JENIS_KEPINDAHAN"];
						$_POST2["SC_F103"] = 'upload/permohonan/skpwni/'.$folderTanggal."/".$newNameDocF103.".jpg";
						$_POST2["SC_KTP"] = 'upload/permohonan/skpwni/'.$folderTanggal."/".$newNameDocKTP.".jpg";
						$_POST2["STATUS"] = 1;
						
						$curl = curl_init();
						$data_string = json_encode(array("SIMPANSKPWNI"=>$_POST2));
						curl_setopt_array($curl, array(
						CURLOPT_URL => $this->urlApi."/Pengajuan/Skpwni/upload_permohonan_skpwni/simpan_permohonan_skpwni",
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
							$respon = "Pengajuan Permohonan SKPWNI Berhasil Disimpan";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
						}elseif($response==2){
							$respon = "Pengajuan Permohonan SKPWNI Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==0){
							$respon = "Pengajuan Permohonan SKPWNI Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==3){
							$respon = "Permohonan Sedang Dalam Proses Pengajuan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==4){
							$respon = "Permohonan Yang Diajukan Sedang Dalam Proses Verifikasi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}
					}
				}
			}
		}else{
			$respon = "Silahkan Login Ulang Kembali";
			return $this->response->setStatusCode(401)->setJson(["message"=>$respon,"js"=>"cash('#hal_detail_permohonan').hide();setTimeout(function(){cash('#logOut').trigger('click');},3000);"]);
		}
	}
}