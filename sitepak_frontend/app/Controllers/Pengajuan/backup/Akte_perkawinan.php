<?php namespace App\Controllers\Pengajuan;
use App\Controllers\BaseController;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
class Akte_perkawinan extends BaseController
{
	function index(){
		$nik = service("session")->get("nik");
		$namaLgkp = service("session")->get("nama_lengkap");
		$noKk = service("session")->get("no_kk");
		$noKec = service("session")->get("no_kec");
		$noKel = service("session")->get("no_kel");
		$namaKec = service("session")->get("nama_kec");
		$namaKel = service("session")->get("nama_kel");
		return view($this->namaPath,["nik"=>$nik,"namaLgkp"=>$namaLgkp,"noKk"=>$noKk,"noKec"=>$noKec,"noKel"=>$noKel,"namaKec"=>$namaKec,"namaKel"=>$namaKel]);
	}
	
	function savePermohonan(){
		$request=$this->request;
		if($request->getMethod()=="post"){
			$nik = service("session")->get("nik");	
			/*if(!$this->session->has("captcha") || $_POST['cek']['captcha']!=$this->session->getFlashdata("captcha")){
				return $this->response->setStatusCode(401)->setJson(["message"=>"Captcha Tidak Valid","js"=>"cash('#image_captcha_daftar').attr('src','".site_url("home/showCaptcha?_=").time()."');cash('#div-captcha').removeClass('hidden')"]);
			}*/
			
			$inputDocF201 = $this->validate(['doc_f201' => 'uploaded[doc_f201]|max_size[doc_f201,5120]|mime_in[doc_f201,image/jpg,image/jpeg],']);
			$inputDocNikah = $this->validate(['doc_nikah' => 'uploaded[doc_nikah]|max_size[doc_nikah,5120]|mime_in[doc_nikah,image/jpg,image/jpeg],']);
			$inputDocKtpelSuamiIsteri = $this->validate(['doc_ktpel_suami_isteri' => 'uploaded[doc_ktpel_suami_isteri]|max_size[doc_ktpel_suami_isteri,5120]|mime_in[doc_ktpel_suami_isteri,image/jpg,image/jpeg],']);
			$inputDocSKL = $this->validate(['doc_skl' => 'uploaded[doc_skl]|max_size[doc_skl,5120]|mime_in[doc_skl,image/jpg,image/jpeg],']);
			
			if(!$inputDocF201 || !$inputDocNikah || !$inputDocKtpelSuamiIsteri || !$inputDocSKL){
				$data['validation'] = $this->validator;
				return $this->response->setStatusCode("404")->setJSON(["message"=>"File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
			}else{
				$folderTanggal = date('Y-m-d');
				if(!file_exists(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal)) {
					mkdir(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal, 0777, true);
				}
				
				$newName = uniqid().date("YmdHis");
				$newNameDocF201 = "doc_f201_".$newName;
				$newNameDocNikah = "doc_nikah_".$newName;
				$newNameDocKtpelSuamiIsteri = "doc_ktpel_".$newName;
				$newNameDocSKL = "doc_skl_".$newName;
				
				if(file_exists(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/".$newNameDocF201.".jpg")) {
					unlink(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/".$newNameDocF201.".jpg");
				}
				
				if(file_exists(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/".$newNameDocNikah.".jpg")) {
					unlink(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/".$newNameDocNikah.".jpg");
				}
				
				if(file_exists(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/".$newNameDocKtpelSuamiIsteri.".jpg")) {
					unlink(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/".$newNameDocKtpelSuamiIsteri.".jpg");
				}
				
				if(file_exists(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/".$newNameDocSKL.".jpg")) {
					unlink(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/".$newNameDocSKL.".jpg");
				}
				
				$fileDocF201 = $this->request->getFile("doc_f201")->move(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/", $newNameDocF201.".jpg");
				
				$fileDocNikah = $this->request->getFile("doc_nikah")->move(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/", $newNameDocNikah.".jpg");
				
				$fileDocKtpelSuamiIsteri = $this->request->getFile("doc_ktpel_suami_isteri")->move(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/", $newNameDocKtpelSuamiIsteri.".jpg");
				
				$fileDocSKL = $this->request->getFile("doc_skl")->move(getcwd()."/upload/permohonan/akte_perkawinan/".$folderTanggal."/", $newNameDocSKL.".jpg");
				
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
					CURLOPT_URL => $this->urlApi."/Pengajuan/Akte_perkawinan/upload_permohonan_akte_perkawinan/simpan_permohonan_akte_perkawinan",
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
					//$hasil = json_encode(json_decode($response), JSON_PRETTY_PRINT);
					//$hasil2 = "<pre>".$hasil."<pre>"; 
					//return $this->response->setStatusCode(200)->setJson($data_string);
					curl_close($curl);
					//echo $response;
					if($response==1){
						$respon = "Pengajuan Permohonan Akte Perkawinan Berhasil Disimpan";
						return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
					}elseif($response==2){
						$respon = "Pengajuan Permohonan Akte Perkawinan Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
						return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
					}elseif($response==0){
						$respon = "Pengajuan Permohonan Akte Perkawinan Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
						return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
					}elseif($response==3){
						$respon = "Permohonan Yang Diajukan Sedang Dalam Proses Pengajuan";
						return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
					}elseif($response==4){
						$respon = "Permohonan Yang Diajukan Sedang Dalam Proses Verifikasi";
						return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
					}
				}
			}
		}
	}
}