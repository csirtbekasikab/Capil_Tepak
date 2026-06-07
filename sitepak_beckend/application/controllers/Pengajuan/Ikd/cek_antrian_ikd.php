<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class cek_antrian_ikd extends CI_Controller {
	function cek_antrian(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		
		$where["TOTAL_ANTRIAN >= "]=$data_post['CEK_MAX_ANTRIAN_IKD']["MAX_ANTRIAN"];
		$order = "TANGGAL DESC";
		$dataAntrian = Antrian_ikd_model::get_criteria(array('where'=>$where,'order'=>$order));
		$data = $dataAntrian;
		foreach ($data as $results) {
			$hasil[] = array(
			   'tanggal' => $results->tanggal->format('d-m-Y'),
			   'total_antrian' => $results->total_antrian,
			   'status' => 'PENUH'
			);
		}
		
		$listTanggal = Tgl_libur_model::get_criteria(array('order'=>'TANGGAL ASC'));
		foreach($listTanggal as $dataTanggal){
			$hasil[] = array(
			   'tanggal' => $dataTanggal->tanggal->format('d-m-Y'),
			   'total_antrian' => 0,
			   'status' => 'LIBUR NASIONAL'
			);
		}
		
		$this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }
	
	function simpan_permohonan_ikd(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['SIMPANIKD']["NIK"] =="" || $data_post['SIMPANIKD']["NO_KK"] =="" || $data_post['SIMPANIKD']["NAMA_LGKP"] =="" || $data_post['SIMPANIKD']["NO_KEC"] =="" || $data_post['SIMPANIKD']["NO_KEL"] =="" || $data_post['SIMPANIKD']["NO_HP"] =="" || $data_post['SIMPANIKD']["EMAIL"] =="" || $data_post['SIMPANIKD']["TGL_AKTIVASI"] =="" || $data_post['SIMPANIKD']["DAFTARID"] ==""){
			$hasil = 6;
		}else{
			$numRecords = count(Daftar_ikd_model::get_criteria(array("DAFTARID"=>$data_post['SIMPANIKD']["DAFTARID"])));
			$checkRecordAktif = Daftar_ikd_model::get_criteria(array("NIK"=>$data_post['SIMPANIKD']["NIK"],"STATUS"=>array(1,2)));
			if(count($checkRecordAktif) > 0){
				if($checkRecordAktif[0]->status == 1){
					$hasil=3;
				}elseif($checkRecordAktif[0]->status == 2){
					$hasil=4;
				}
			}else{
				if($numRecords==0){
					$cekAntrianMax=array();
					$cekAntrianMax["TANGGAL"] = MY_model::create_date($data_post['SIMPANANTRIAN']["TANGGAL"]);
					$cekAntrianMax["TOTAL_ANTRIAN >= "] = $data_post['SIMPANANTRIAN']["MAX_ANTRIAN"];
					$cekTotalAntrianMax = Antrian_ikd_model::count_criteria(array('where'=>$cekAntrianMax));
					if($cekTotalAntrianMax > 0){
						$hasil = 5;
					}else{
						$data_ikd['SIMPANIKD']['DAFTARID'] = $data_post['SIMPANIKD']["DAFTARID"];
						$data_ikd['SIMPANIKD']['NIK'] = $data_post['SIMPANIKD']["NIK"];
						$data_ikd['SIMPANIKD']['NO_KK'] = $data_post['SIMPANIKD']["NO_KK"];
						$data_ikd['SIMPANIKD']['NAMA_LGKP'] = $data_post['SIMPANIKD']["NAMA_LGKP"];
						$data_ikd['SIMPANIKD']['NO_KEC'] = $data_post['SIMPANIKD']["NO_KEC"];
						$data_ikd['SIMPANIKD']['NO_KEL'] = $data_post['SIMPANIKD']["NO_KEL"];
						$data_ikd['SIMPANIKD']['NO_HP'] = $data_post['SIMPANIKD']["NO_HP"];
						$data_ikd['SIMPANIKD']['EMAIL'] = $data_post['SIMPANIKD']["EMAIL"];
						$data_ikd['SIMPANIKD']['TGL_AKTIVASI'] = $data_post['SIMPANIKD']["TGL_AKTIVASI"];
						if($data_post['SIMPANIKD']["SC_KTP"] != ""){
							$data_ikd['SIMPANIKD']['SC_KTP'] = $data_post['SIMPANIKD']["SC_KTP"];
						}
						$data_ikd['SIMPANIKD']['AKUN'] = $data_post['SIMPANIKD']["AKUN"];
						$data_ikd['SIMPANIKD']['STATUS'] = 1;
						$simpanDaftarIkd=new Daftar_ikd_model($data_ikd['SIMPANIKD']);
						$affected_rows=$simpanDaftarIkd->save();
						
						$hasil=1;
					}
				}else{
					$hasil = 2;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
}