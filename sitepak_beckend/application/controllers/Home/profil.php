<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class profil extends CI_Controller {
    function update_profil(){
		// tambahkan table untuk history NIK token dan tgl token, kemudian buat jegatan perhari maksimal request token
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		//print_r($data_post['REGISTRASI']['nik']);
		if($data_post['UBAH_PROFIL']["NIK"] == "" ){
			$hasil = "ADA YANG KOSONG";
		}else{
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK" =>$data_post['UBAH_PROFIL']["NIK"])));
			if($numRecords == 0){
				//$hasil = "Tidak ditemukan";
				$hasil=2;
			}else{								
				$data_post['UPDATE']['NO_KK'] = ($data_post['UBAH_PROFIL']["NO_KK"]);
				$data_post['UPDATE']['ALAMAT'] = ($data_post['UBAH_PROFIL']["ALAMAT"]);
				$data_post['UPDATE']['EMAIL'] = ($data_post['UBAH_PROFIL']["EMAIL"]);
				$data_post['UPDATE']['NO_HP'] = ($data_post['UBAH_PROFIL']["NO_HP"]);
				$recUser=User_sitepak_model::get_criteria(array("NIK" =>$data_post['UBAH_PROFIL']["NIK"]));
				$affected_rows=$recUser[0]->update_attributes($data_post['UPDATE']);	
				
				if(!$affected_rows){
					$hasil=0;
					
				}else{
					
					$hasil=1;
				}
			}
		}
		 $this->output->set_content_type('application/json')
            ->set_output($hasil);
    }
}