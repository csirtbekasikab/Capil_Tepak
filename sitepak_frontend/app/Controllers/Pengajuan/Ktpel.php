<?php namespace App\Controllers\Pengajuan;
use App\Controllers\BaseController;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
class Ktpel extends BaseController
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
				
				$input = $this->validate(['doc_ktp' => 'uploaded[doc_ktp]|max_size[doc_ktp,5120]|mime_in[doc_ktp,image/jpg,image/jpeg],']);
				if(!$input){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$folderTanggal = date('Y-m-d');
					if(!file_exists(getcwd()."/upload/permohonan/ktpel/".$folderTanggal)) {
						mkdir(getcwd()."/upload/permohonan/ktpel/".$folderTanggal, 0777, true);
					}
					
					$newName = uniqid().date("YmdHis");
					if(file_exists(getcwd()."/upload/permohonan/ktpel/".$folderTanggal."/".$newName.".jpg")) {
						unlink(getcwd()."/upload/permohonan/ktpel/".$folderTanggal."/".$newName.".jpg");
					}
					
					$fileKtp = $this->request->getFile("doc_ktp")->move(getcwd()."/upload/permohonan/ktpel/".$folderTanggal."/", $newName.".jpg");
					if(!$fileKtp) {
						return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
					}else{
						$_POST2 = array();
						$_POST2["DAFTARID"] = $newName;
						$_POST2["AKUN"] = $this->session->get("nik");
						$_POST2["NIK"] = $_POST["input"]["NIK"];
						$_POST2["NAMA"] = $_POST["input"]["NAMA"];
						$_POST2["NO_KK"] = $this->session->get("no_kk");
						$_POST2["KEC"] = $this->session->get("no_kec");
						$_POST2["KEL"] = $this->session->get("no_kel");
						$_POST2["ALASAN"] = $_POST["input"]["ALASAN"];
						$_POST2["PENGAMBILAN"] = $_POST["input"]["PENGAMBILAN"];
						$_POST2["SC_KTP"] = $folderTanggal."/".$newName.".jpg";
						
						$curl = curl_init();
						$data_string = json_encode(array("SIMPANKTP"=>$_POST2));
						curl_setopt_array($curl, array(
						CURLOPT_URL => $this->urlApi."/Pengajuan/Ktpel/upload_permohonan_ktp/simpan_permohonan_ktp",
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
							$respon = "Pengajuan Permohonan KTP-EL Berhasil Disimpan";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
						}elseif($response==2){
							$respon = "Pengajuan Permohonan KTP-EL Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==0){
							$respon = "Pengajuan Permohonan KTP-EL Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==3){
							$respon = "NIK Yang Diajukan Sedang Dalam Proses Pengajuan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==4){
							$respon = "NIK Yang Diajukan Sedang Dalam Proses Verifikasi";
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