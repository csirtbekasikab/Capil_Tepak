<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class upload_permohonan_pekalahiria extends CI_Controller {
    function simpan_permohonan_pekalahiria(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['SIMPANPEKALAHIRIA']["NO_KK"] =="" || $data_post['SIMPANPEKALAHIRIA']["KEC"] =="" || $data_post['SIMPANPEKALAHIRIA']["KEL"] =="" || $data_post['SIMPANPEKALAHIRIA']["DAFTARID"] =="" || $data_post['SIMPANPEKALAHIRIA']["AKUN"] =="" || /*$data_post['SIMPANPEKALAHIRIA']["NIK_BAYI"] =="" ||*/ $data_post['SIMPANPEKALAHIRIA']["NAMA_BAYI"] =="" || $data_post['SIMPANPEKALAHIRIA']["ANAK_KE"] =="" || /*$data_post['SIMPANPEKALAHIRIA']["BERAT_BAYI"] =="" ||*/ $data_post['SIMPANPEKALAHIRIA']["JENIS_KELAHIRAN"] =="" || $data_post['SIMPANPEKALAHIRIA']["TEMPAT_KELAHIRAN"] =="" || $data_post['SIMPANPEKALAHIRIA']["PENOLONG_KELAHIRAN"] =="" || $data_post['SIMPANPEKALAHIRIA']["DOC_F101"] =="" || $data_post['SIMPANPEKALAHIRIA']["DOC_F201"] =="" || $data_post['SIMPANPEKALAHIRIA']["DOC_NIKAH"] =="" || /*$data_post['SIMPANPEKALAHIRIA']["DOC_KTPEL_ORTU"] =="" ||*/ $data_post['SIMPANPEKALAHIRIA']["DOC_KTPEL_SUAMI"] =="" || $data_post['SIMPANPEKALAHIRIA']["DOC_KTPEL_ISTRI"] =="" || $data_post['SIMPANPEKALAHIRIA']["DOC_SKL"] =="" || $data_post['SIMPANPEKALAHIRIA']["PENGAMBILAN"] ==""){
			$hasil = 5;
		}else{
			$numRecords = count(Daftar_pekalahiria_model::get_criteria(array("DAFTARID"=>$data_post['SIMPANPEKALAHIRIA']["DAFTARID"])));
			$checkRecordAktif = Daftar_pekalahiria_model::get_criteria(array("AKUN"=>$data_post['SIMPANPEKALAHIRIA']["AKUN"],"NO_KK"=>$data_post['SIMPANPEKALAHIRIA']["NO_KK"],"NAMA_LGKP"=>$data_post['SIMPANPEKALAHIRIA']["NAMA_BAYI"],"STATUS"=>array(1,2)));
			if(count($checkRecordAktif) > 0){
				if($checkRecordAktif[0]->status == 1){
					$hasil=3;
				}elseif($checkRecordAktif[0]->status == 2){
					$hasil=4;
				}
			}else{
				if($numRecords==0){
					$data_ktp['SIMPANPEKALAHIRIA']['DAFTARID'] = $data_post['SIMPANPEKALAHIRIA']["DAFTARID"];
					$data_ktp['SIMPANPEKALAHIRIA']['NO_KK'] = $data_post['SIMPANPEKALAHIRIA']["NO_KK"];
					$data_ktp['SIMPANPEKALAHIRIA']['NO_KEC'] = $data_post['SIMPANPEKALAHIRIA']["KEC"];
					$data_ktp['SIMPANPEKALAHIRIA']['NO_KEL'] = $data_post['SIMPANPEKALAHIRIA']["KEL"];
					/*$data_ktp['SIMPANPEKALAHIRIA']['NIK'] = $data_post['SIMPANPEKALAHIRIA']["NIK_BAYI"];*/
					$data_ktp['SIMPANPEKALAHIRIA']['NAMA_LGKP'] = $data_post['SIMPANPEKALAHIRIA']["NAMA_BAYI"];
					$data_ktp['SIMPANPEKALAHIRIA']['ANAK_KE'] = $data_post['SIMPANPEKALAHIRIA']["ANAK_KE"];
					/*$data_ktp['SIMPANPEKALAHIRIA']['BERAT_BAYI'] = $data_post['SIMPANPEKALAHIRIA']["BERAT_BAYI"];*/
					$data_ktp['SIMPANPEKALAHIRIA']['JENIS_LAHIR'] = $data_post['SIMPANPEKALAHIRIA']["JENIS_KELAHIRAN"];
					$data_ktp['SIMPANPEKALAHIRIA']['TEMPAT_LHR'] = $data_post['SIMPANPEKALAHIRIA']["TEMPAT_KELAHIRAN"];
					$data_ktp['SIMPANPEKALAHIRIA']['PENOLONG_LHR'] = $data_post['SIMPANPEKALAHIRIA']["PENOLONG_KELAHIRAN"];
					$data_ktp['SIMPANPEKALAHIRIA']['FORMULIR_F101'] = 'upload/permohonan/pekalahiria/'.$data_post['SIMPANPEKALAHIRIA']["DOC_F101"];
					$data_ktp['SIMPANPEKALAHIRIA']['FORMULIR_F201'] = 'upload/permohonan/pekalahiria/'.$data_post['SIMPANPEKALAHIRIA']["DOC_F201"];
					$data_ktp['SIMPANPEKALAHIRIA']['BUKTI_NIKAH_FOTO'] = 'upload/permohonan/pekalahiria/'.$data_post['SIMPANPEKALAHIRIA']["DOC_NIKAH"];
					/*$data_ktp['SIMPANPEKALAHIRIA']['KTP_ORTU_FOTO'] = 'upload/permohonan/pekalahiria/'.$data_post['SIMPANPEKALAHIRIA']["DOC_KTPEL_ORTU"];*/
					$data_ktp['SIMPANPEKALAHIRIA']['KTP_SUAMI_FOTO'] = 'upload/permohonan/pekalahiria/'.$data_post['SIMPANPEKALAHIRIA']["DOC_KTPEL_SUAMI"];
					$data_ktp['SIMPANPEKALAHIRIA']['KTP_ISTRI_FOTO'] = 'upload/permohonan/pekalahiria/'.$data_post['SIMPANPEKALAHIRIA']["DOC_KTPEL_ISTRI"];
					$data_ktp['SIMPANPEKALAHIRIA']['BUKTI_LAHIR_FOTO'] = 'upload/permohonan/pekalahiria/'.$data_post['SIMPANPEKALAHIRIA']["DOC_SKL"];
					$data_ktp['SIMPANPEKALAHIRIA']['AKUN'] = $data_post['SIMPANPEKALAHIRIA']["AKUN"];
					$data_ktp['SIMPANPEKALAHIRIA']['STATUS'] = 1;
					$data_ktp['SIMPANPEKALAHIRIA']['PENGAMBILAN'] = $data_post['SIMPANPEKALAHIRIA']["PENGAMBILAN"];
					$record=new Daftar_pekalahiria_model($data_ktp['SIMPANPEKALAHIRIA']);
					$affected_rows=$record->save();
					if(!$affected_rows){
						$hasil=0;
					}else{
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