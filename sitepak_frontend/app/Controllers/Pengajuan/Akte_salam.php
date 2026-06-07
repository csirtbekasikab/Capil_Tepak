<?php namespace App\Controllers\Pengajuan;
use App\Controllers\BaseController;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
class Akte_salam extends BaseController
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
				
				$inputDocF101 = $this->validate(['doc_f101' => 'uploaded[doc_f101]|max_size[doc_f101,5120]|mime_in[doc_f101,image/jpg,image/jpeg],']);
				$inputDocF102 = $this->validate(['doc_f102' => 'uploaded[doc_f102]|max_size[doc_f102,5120]|mime_in[doc_f102,image/jpg,image/jpeg],']);
				$inputDocF201 = $this->validate(['doc_f201' => 'uploaded[doc_f201]|max_size[doc_f201,5120]|mime_in[doc_f201,image/jpg,image/jpeg],']);
				$inputDocSkm = $this->validate(['doc_skm' => 'uploaded[doc_skm]|max_size[doc_skm,5120]|mime_in[doc_skm,image/jpg,image/jpeg],']);
				$inputDocSptjmKematian = $this->validate(['doc_sptjm_kematian' => 'uploaded[doc_sptjm_kematian]|max_size[doc_sptjm_kematian,5120]|mime_in[doc_sptjm_kematian,image/jpg,image/jpeg],']);
				$inputDocKtpel = $this->validate(['doc_ktpel' => 'uploaded[doc_ktpel]|max_size[doc_ktpel,5120]|mime_in[doc_ktpel,image/jpg,image/jpeg],']);
				$inputDocKtpel2 = $this->validate(['doc_ktpel2' => 'uploaded[doc_ktpel2]|max_size[doc_ktpel2,5120]|mime_in[doc_ktpel2,image/jpg,image/jpeg],']);
				/*
				$inputDocKtpel3 = $this->validate(['doc_ktpel3' => 'uploaded[doc_ktpel3]|max_size[doc_ktpel3,5120]|mime_in[doc_ktpel3,image/jpg,image/jpeg],']);
				$inputDocKtpel4 = $this->validate(['doc_ktpel4' => 'uploaded[doc_ktpel4]|max_size[doc_ktpel4,5120]|mime_in[doc_ktpel4,image/jpg,image/jpeg],']);
				*/
				if(!$inputDocF101 || !$inputDocF102 || !$inputDocF201 || !$inputDocSkm || !$inputDocSptjmKematian || !$inputDocKtpel || !$inputDocKtpel2 /*|| !$inputDocKtpel3 || !$inputDocKtpel4*/){
					$data['validation'] = $this->validator;
					return $this->response->setStatusCode("404")->setJSON(["message"=>"File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)"]);
				}else{
					$folderTanggal = date('Y-m-d');
					if(!file_exists(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal)) {
						mkdir(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal, 0777, true);
					}
					
					$newName = uniqid().date("YmdHis");
					$newNameDocF101 = "doc_f101_".$newName;
					$newNameDocF102 = "doc_f102_".$newName;
					$newNameDocF201 = "doc_f201_".$newName;
					$newNameDocSkm = "doc_skm_".$newName;
					$newNameDocSptjmKematian = "doc_sptjm_kematian_".$newName;
					$newNameDocKtpel = "doc_ktpel_".$newName;
					$newNameDocKtpel2 = "doc_ktpel2_".$newName;
					/*
					$newNameDocKtpel3 = "doc_ktpel3_".$newName;
					$newNameDocKtpel4 = "doc_ktpel4_".$newName;
					*/
					
					if(file_exists(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocF101.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocF101.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocF102.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocF102.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocF201.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocF201.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocSkm.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocSkm.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocSptjmKematian.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocSptjmKematian.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocKtpel.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocKtpel.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocKtpel2.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocKtpel2.".jpg");
					}
					/*
					if(file_exists(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocKtpel3.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocKtpel3.".jpg");
					}
					
					if(file_exists(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocKtpel4.".jpg")) {
						unlink(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/".$newNameDocKtpel4.".jpg");
					}
					*/
					
					$fileDocF101 = $this->request->getFile("doc_f101")->move(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/", $newNameDocF101.".jpg");
					
					$fileDocF102 = $this->request->getFile("doc_f102")->move(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/", $newNameDocF102.".jpg");
					
					$fileDocF201 = $this->request->getFile("doc_f201")->move(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/", $newNameDocF201.".jpg");
					
					$fileDocSkm = $this->request->getFile("doc_skm")->move(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/", $newNameDocSkm.".jpg");
					
					$fileSptjmKematian = $this->request->getFile("doc_sptjm_kematian")->move(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/", $newNameDocSptjmKematian.".jpg");
					
					$fileDocKtpel = $this->request->getFile("doc_ktpel")->move(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/", $newNameDocKtpel.".jpg");
					
					$fileDocKtpel2 = $this->request->getFile("doc_ktpel2")->move(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/", $newNameDocKtpel2.".jpg");
					/*
					$fileDocKtpel3 = $this->request->getFile("doc_ktpel3")->move(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/", $newNameDocKtpel3.".jpg");
					$fileDocKtpel4 = $this->request->getFile("doc_ktpel4")->move(getcwd()."/upload/permohonan/akte_salam/".$folderTanggal."/", $newNameDocKtpel4.".jpg");
					*/
					if(!$fileDocF101 || !$fileDocF102 || !$fileDocF201 || !$fileDocSkm || !$fileSptjmKematian || !$fileDocKtpel || !$fileDocKtpel2 /*|| !$fileDocKtpel3 || !$fileDocKtpel4*/) {
						return $this->response->setStatusCode("404")->setJSON(["message"=>"Foto / Gambar / Dokumen Gagal Diupload"]);
					}else{
						$_POST2 = array();
						$_POST2["DAFTARID"] = $newName;
						$_POST2["AKUN"] = $this->session->get("nik");
						$_POST2["NIK_JENAZAH"] = $_POST["input"]["NIK_JENAZAH"];
						$_POST2["NAMA_JENAZAH"] = $_POST["input"]["NAMA_JENAZAH"];
						/*$_POST2["TMPT_KEMATIAN"] = $_POST["input"]["TMPT_KEMATIAN"];*/
						$_POST2["NO_PROP"] = $_POST["input"]["PROV"];
						$_POST2["NO_KAB"] = $_POST["input"]["KAB"];
						$_POST2["SEBAB_KEMATIAN"] = $_POST["input"]["SEBAB_KEMATIAN"];
						$_POST2["MENERANGKAN_KEMATIAN"] = $_POST["input"]["MENERANGKAN_KEMATIAN"];
						$_POST2["NO_KK"] = $this->session->get("no_kk");
						$_POST2["KEC"] = $this->session->get("no_kec");
						$_POST2["KEL"] = $this->session->get("no_kel");
						$_POST2["DOC_F101"] = $folderTanggal."/".$newNameDocF101.".jpg";
						$_POST2["DOC_F102"] = $folderTanggal."/".$newNameDocF102.".jpg";
						$_POST2["DOC_F201"] = $folderTanggal."/".$newNameDocF201.".jpg";
						$_POST2["DOC_SKM"] = $folderTanggal."/".$newNameDocSkm.".jpg";
						$_POST2["DOC_SPTJM_KEMATIAN"] = $folderTanggal."/".$newNameDocSptjmKematian.".jpg";
						$_POST2["DOC_KTPEL"] = $folderTanggal."/".$newNameDocKtpel.".jpg";
						$_POST2["DOC_KTPEL2"] = $folderTanggal."/".$newNameDocKtpel2.".jpg";
						/*
						$_POST2["DOC_KTPEL3"] = $folderTanggal."/".$newNameDocKtpel3.".jpg";
						$_POST2["DOC_KTPEL4"] = $folderTanggal."/".$newNameDocKtpel4.".jpg";
						*/
						$_POST2["PENGAMBILAN"] = $_POST["input"]["PENGAMBILAN"];
						
						$curl = curl_init();
						$data_string = json_encode(array("SIMPANSALAM"=>$_POST2));
						curl_setopt_array($curl, array(
						CURLOPT_URL => $this->urlApi."/Pengajuan/Akte_salam/upload_permohonan_akte_salam/simpan_permohonan_akte_salam",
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
							$respon = "Pengajuan Permohonan SALAM Berhasil Disimpan";
							return $this->response->setStatusCode(200)->setJson(["message"=>$respon,"js"=>"cash('#userProfile').trigger('click');"]);
						}elseif($response==2){
							$respon = "Pengajuan Permohonan SALAM Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==0){
							$respon = "Pengajuan Permohonan SALAM Gagal Disimpan, Silakan Coba Beberapa Saat Lagi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==3){
							$respon = "NIK Jenazah Yang Diajukan Sedang Dalam Proses Pengajuan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==4){
							$respon = "NIK Jenazah Yang Diajukan Sedang Dalam Proses Verifikasi";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==5){
							$respon = "Pengajuan Permohonan SALAM Gagal Disimpan, Provinsi Tempat Kematian Tidak Ditemukan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==6){
							$respon = "Pengajuan Permohonan SALAM Gagal Disimpan, Kabupaten/Kota Tempat Kematian Tidak Ditemukan";
							return $this->response->setStatusCode(401)->setJson(["message"=>$respon]);
						}elseif($response==7){
							$respon = "Pengajuan Permohonan SALAM Gagal Disimpan, Tidak Boleh Ada Inputan Yang Kosong";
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