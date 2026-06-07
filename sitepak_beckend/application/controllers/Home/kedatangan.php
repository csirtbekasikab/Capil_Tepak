<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class kedatangan extends CI_Controller {
    function registrasi(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['REGISTRASI']["NO_SKPWNI"] =="" || $data_post['REGISTRASI']["NIK"] =="" || $data_post['REGISTRASI']["NAMA"] =="" || $data_post['REGISTRASI']["ALAMAT"] =="" || $data_post['REGISTRASI']["KEC"] =="" || $data_post['REGISTRASI']["KEL"] =="" || $data_post['REGISTRASI']["NO_HP"] =="" || $data_post['REGISTRASI']["EMAIL"] ==""){
			$hasil = "Gagal Ajukan Permohonan Pindah Kedatangan, Silahkan Coba Ajukan Permohonan Ulang";
		}else{
			$numRecords = count(Daftar_kedatangan_model::get_criteria(array("DAFTARID"=>$data_post['REGISTRASI']["DAFTARID"])));
			$checkRecordAktif = Daftar_kedatangan_model::get_criteria(array("NO_SKPWNI"=>$data_post['REGISTRASI']["NO_SKPWNI"],"STATUS"=>array(1,2)));
			if(count($checkRecordAktif) > 0){
				if($checkRecordAktif[0]->status == 1){
					$hasil=3;
				}elseif($checkRecordAktif[0]->status == 2){
					$hasil=4;
				}
			}else{
				if($numRecords==0){
					$timestamp = time()-86400;
					$date = strtotime("+7 day", $timestamp);
					$exp = date('d-m-Y', $date);
					$activationCode = $this->generateRandomStringActivationCode();
					
					$data_kedatangan['REGISTRASI']['DAFTARID'] = $data_post['REGISTRASI']["DAFTARID"];
					$data_kedatangan['REGISTRASI']['NO_SKPWNI'] = $data_post['REGISTRASI']["NO_SKPWNI"];
					$data_kedatangan['REGISTRASI']['NIK'] = $data_post['REGISTRASI']["NIK"];
					$data_kedatangan['REGISTRASI']['NAMA'] = $data_post['REGISTRASI']["NAMA"];
					$data_kedatangan['REGISTRASI']['ALAMAT'] = $data_post['REGISTRASI']["ALAMAT"];
					$data_kedatangan['REGISTRASI']['KEC'] = $data_post['REGISTRASI']["KEC"];
					$data_kedatangan['REGISTRASI']['KEL'] = $data_post['REGISTRASI']["KEL"];
					$data_kedatangan['REGISTRASI']['NO_HP'] = $data_post['REGISTRASI']["NO_HP"];
					$data_kedatangan['REGISTRASI']['EMAIL'] = $data_post['REGISTRASI']["EMAIL"];
					$data_kedatangan['REGISTRASI']['AKUN'] = $data_post['REGISTRASI']["NIK"];
					/*if($data_post['REGISTRASI']["DUSUN"] != ""){
						$data_kedatangan['REGISTRASI']['DUSUN'] = $data_post['REGISTRASI']["DUSUN"];
					}*/
					if($data_post['REGISTRASI']["ALAMAT"] != ""){
						$data_kedatangan['REGISTRASI']['ALAMAT'] = $data_post['REGISTRASI']["ALAMAT"];
					}
					if($data_post['REGISTRASI']["CATATAN"] != ""){
						$data_kedatangan['REGISTRASI']['CATATAN'] = $data_post['REGISTRASI']["CATATAN"];
					}
					$data_kedatangan['REGISTRASI']['KODE_AKTIVASI'] = $activationCode;
					$data_kedatangan['REGISTRASI']['EXP_AKTIVASI'] = $exp;
					$data_kedatangan['REGISTRASI']['STATUS'] = 1;
					$simpanDaftarKedatangan = new Daftar_kedatangan_model($data_kedatangan['REGISTRASI']);
					$affected_rows = $simpanDaftarKedatangan->save();
					if(!$affected_rows){
						$hasil=0;
					}else{
						/*$pesan = "Kode Aktivasi : ".$activationCode;
						$configEmail = $this->config->item('email');
						$this->email->initialize($configEmail);
						$this->email->from($configEmail['smtp_user']);
						$this->email->to($data_post['REGISTRASI']["EMAIL"]);
						$this->email->subject('AKTIVASI PERMOHONAN KEDATANGAN DARI LUAR KABUPATEN BEKASI MELALUI APLIKASI SITEPAK DINAS DUKCAPIL KABUPATEN BEKASI');
						$this->email->message($pesan);
						
						if(!$this->email->send()){
							echo $this->email->print_debugger();
						}*/
						$hasil=1;
					}
				}else{
					$hasil = 2;
				}
			}
		}
		$this->output->set_content_type('application/json')
            ->set_output($hasil);
    }
	
	function generateRandomString() {
		$length = 128;
	    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	    $randomString = '';
	    for ($i = 0; $i < $length; $i++) {
	        $randomString .= $characters[rand(0, strlen($characters) - 1)];
	    }
	    return $randomString;
	}
	
	function generateRandomStringActivationCode() {
		$length = 10;
	    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	    $randomString = '';
	    for ($i = 0; $i < $length; $i++) {
	        $randomString .= $characters[rand(0, strlen($characters) - 1)];
	    }
	    return $randomString;
	}
	
	function aktivasi_kedatangan(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['AKTIVASI']["NO_SKPWNI"] =="" || $data_post['AKTIVASI']["NIK"] =="" || $data_post['AKTIVASI']["EMAIL"] =="" || $data_post['AKTIVASI']["KODE_AKTIVASI"] ==""){
			$hasil = "Tidak Boleh Ada Yang Kosong";
		}else{
			$numRecords = count(Daftar_kedatangan_model::get_criteria(array("NO_SKPWNI"=>$data_post['AKTIVASI']["NO_SKPWNI"],"NIK"=>$data_post['AKTIVASI']["NIK"],"KODE_AKTIVASI"=>$data_post['AKTIVASI']["KODE_AKTIVASI"],"EMAIL"=>$data_post['AKTIVASI']["EMAIL"],"STATUS"=>0)));
			if($numRecords == 0){
				$hasil=2;
			}else{
				$date = date('d-m-Y H:i:s');
				$data_post['UPDATE']['TGL_AKTIVASI'] = $date;
				$data_post['UPDATE']['STATUS'] = 1;
				$recUser=Daftar_kedatangan_model::get_criteria(array("NO_SKPWNI"=>$data_post['AKTIVASI']["NO_SKPWNI"],"NIK"=>$data_post['AKTIVASI']["NIK"],"KODE_AKTIVASI"=>$data_post['AKTIVASI']["KODE_AKTIVASI"],"EMAIL"=>$data_post['AKTIVASI']["EMAIL"],"STATUS"=>0));
				$affected_rows=$recUser[0]->update_attributes($data_post['UPDATE']);	
				if(!$affected_rows){
					$hasil=2;
				}else{
					$hasil=1;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
    
	function cekPermohonanKedatangan(){
        $input_data=file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['CEK_PERMOHONAN']["NO_SKPWNI"] != "" && $data_post['CEK_PERMOHONAN']["NIK"] != "" && $data_post['CEK_PERMOHONAN']["EMAIL"] != ""){
			$numRecords = count(Daftar_kedatangan_model::get_criteria(array("NO_SKPWNI"=>$data_post['CEK_PERMOHONAN']["NO_SKPWNI"],"NIK"=>$data_post['CEK_PERMOHONAN']["NIK"],"EMAIL"=>$data_post['CEK_PERMOHONAN']["EMAIL"])));
			if($numRecords>0){
				$where["NO_SKPWNI"]=$data_post['CEK_PERMOHONAN']["NO_SKPWNI"];
				$order = "TGL_PERMOHONAN DESC";
				$dataPermohonan = Daftar_kedatangan_model::get_criteria(array('where'=>$where,'order'=>$order));
				$data = $dataPermohonan;
				foreach ($data as $results) {
					$hasil[] = array(
					   'id_permohonan' => $results->daftarid,
					   'nik' => $results->nik,
					   'nama' => $results->nama,
					   'status' => $results->status,
					   'akun' => $results->akun,
					   'tgl_permohonan'=>$results->tgl_permohonan,
					   'alasan_penolakan'=>$results->alasan_penolakan,
					   'pesan'=>$results->pesan,
					   'no_resi'=>$results->no_resi,
					   'no_skpwni'=>$results->no_skpwni,
					   'jenis_permohonan'=>'RIWAYAT PENGAJUAN PERMOHONAN KEDATANGAN'
					);
				}
				$this->output->set_content_type('application/json')->set_output(json_encode($hasil));
			}else{
				$hasil = 1;
				$this->output->set_content_type('application/json')->set_output($hasil);
			}
		}else{
			$hasil = 10;
			$this->output->set_content_type('application/json')->set_output($hasil);
		}
    }
}