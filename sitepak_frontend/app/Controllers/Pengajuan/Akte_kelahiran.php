<?php namespace App\Controllers\Pengajuan;
use App\Controllers\BaseController;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
class Akte_kelahiran extends BaseController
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
				
				$inputDocF201 = $this->validate(['doc_f201' => 'uploaded[doc_f201]|max_size[doc_f201,1023]|mime_in[doc_f201,image/jpg,image/jpeg],']);
				$inputDocNikah = $this->validate(['doc_nikah' => 'uploaded[doc_nikah]|max_size[doc_nikah,1023]|mime_in[doc_nikah,image/jpg,image/jpeg],']);
				$inputDocKtpelSuamiIsteri = $this->validate(['doc_ktpel_suami_isteri' => 'uploaded[doc_ktpel_suami_isteri]|max_size[doc_ktpel_suami_isteri,1023]|mime_in[doc_ktpel_suami_isteri,image/jpg,image/jpeg],']);
				$inputDocSKL = $this->validate(['doc_skl' => 'uploaded[doc_skl]|max_size[doc_skl,1023]|mime_in[doc_skl,image/jpg,image/jpeg],']);
				
				if(!$inputDocF201 || !$inputDocNikah || !$inputDocKtpelSuamiIsteri || !$inputDocSKL){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 1 MB (1.024 KB)"]);
				}else{
					$folderTanggal = date('Y-m-d');
					if(!file_exists(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal)) {
						mkdir(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal, 0777, true);
					}
					
					$newName = uniqid().date("YmdHis");
					$newNameDocF201 = "doc_f201_".$newName;
					$newNameDocNikah = "doc_nikah_".$newName;
					$newNameDocKtpelSuamiIsteri = "doc_ktpel_".$newName;
					$newNameDocSKL = "doc_skl_".$newName;
					
					if(file_exists(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/".$newNameDocF201.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/".$newNameDocF201.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/".$newNameDocNikah.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/".$newNameDocNikah.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/".$newNameDocKtpelSuamiIsteri.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/".$newNameDocKtpelSuamiIsteri.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/".$newNameDocSKL.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/".$newNameDocSKL.".jpg");
					}
					
					$fileDocF201 = $this->request->getFile("doc_f201")->move(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/", $newNameDocF201.".jpg");
					
					$fileDocNikah = $this->request->getFile("doc_nikah")->move(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/", $newNameDocNikah.".jpg");
					
					$fileDocKtpelSuamiIsteri = $this->request->getFile("doc_ktpel_suami_isteri")->move(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/", $newNameDocKtpelSuamiIsteri.".jpg");
					
					$fileDocSKL = $this->request->getFile("doc_skl")->move(getcwd()."/upload/permohonan/akte_kelahiran/".$folderTanggal."/", $newNameDocSKL.".jpg");
					
					if(!$fileDocF201 || !$fileDocNikah || !$fileDocKtpelSuamiIsteri || !$fileDocSKL) {
						return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
					}else{
						$_POST2 = array();
						$_POST2["DAFTARID"] = $newName;
						$_POST2["AKUN"] = $this->session->get("nik");
						$_POST2["NIK_BAYI"] = $_POST["input"]["NIK_BAYI"];
						$_POST2["NAMA_BAYI"] = $_POST["input"]["NAMA_BAYI"];
						$_POST2["ANAK_KE"] = $_POST["input"]["ANAK_KE"];
						$_POST2["BERAT_BAYI"] = $_POST["input"]["BERAT_BAYI"];
						$_POST2["JENIS_KELAHIRAN"] = $_POST["input"]["JENIS_KELAHIRAN"];
						$_POST2["TEMPAT_KELAHIRAN"] = $_POST["input"]["TEMPAT_KELAHIRAN"];
						$_POST2["PENOLONG_KELAHIRAN"] = $_POST["input"]["PENOLONG_KELAHIRAN"];
						$_POST2["NO_KK"] = $this->session->get("no_kk");
						$_POST2["KEC"] = $this->session->get("no_kec");
						$_POST2["KEL"] = $this->session->get("no_kel");
						$_POST2["DOC_F201"] = $folderTanggal."/".$newNameDocF201.".jpg";
						$_POST2["DOC_NIKAH"] = $folderTanggal."/".$newNameDocNikah.".jpg";
						$_POST2["DOC_KTPEL_ORTU"] = $folderTanggal."/".$newNameDocKtpelSuamiIsteri.".jpg";
						$_POST2["DOC_SKL"] = $folderTanggal."/".$newNameDocSKL.".jpg";
						
						$curl = curl_init();
						$data_string = json_encode(array("SIMPANAKTALAHIR"=>$_POST2));
						curl_setopt_array($curl, array(
						CURLOPT_URL => $this->urlApi."/Pengajuan/Akte_kelahiran/upload_permohonan_akte_kelahiran/simpan_permohonan_akte_kelahiran",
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
							$respon = "Pengajuan Permohonan Akte Kelahiran Berhasil Disimpan";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
						}elseif($response==2){
							$respon = "Pengajuan Permohonan Akte Kelahiran Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==0){
							$respon = "Pengajuan Permohonan Akte Kelahiran Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==3){
							$respon = "NIK Bayi Yang Diajukan Sedang Dalam Proses Pengajuan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==4){
							$respon = "NIK Bayi Yang Diajukan Sedang Dalam Proses Verifikasi";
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