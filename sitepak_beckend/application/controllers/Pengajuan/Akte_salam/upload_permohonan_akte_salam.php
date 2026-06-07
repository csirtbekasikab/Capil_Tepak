<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class upload_permohonan_akte_salam extends CI_Controller {
    function simpan_permohonan_akte_salam(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['SIMPANSALAM']["NO_KK"] =="" || $data_post['SIMPANSALAM']["KEC"] =="" || $data_post['SIMPANSALAM']["KEL"] =="" || $data_post['SIMPANSALAM']["DAFTARID"] =="" || $data_post['SIMPANSALAM']["AKUN"] =="" || $data_post['SIMPANSALAM']["NIK_JENAZAH"] =="" || $data_post['SIMPANSALAM']["NAMA_JENAZAH"] =="" /*|| $data_post['SIMPANSALAM']["TMPT_KEMATIAN"] ==""*/ || $data_post['SIMPANSALAM']["NO_PROP"] ==0 || $data_post['SIMPANSALAM']["NO_KAB"] ==0 || $data_post['SIMPANSALAM']["SEBAB_KEMATIAN"] =="" || $data_post['SIMPANSALAM']["MENERANGKAN_KEMATIAN"] =="" || $data_post['SIMPANSALAM']["DOC_F101"] =="" || $data_post['SIMPANSALAM']["DOC_F102"] =="" || $data_post['SIMPANSALAM']["DOC_F201"] =="" || $data_post['SIMPANSALAM']["DOC_SKM"] =="" || $data_post['SIMPANSALAM']["DOC_SPTJM_KEMATIAN"] =="" || $data_post['SIMPANSALAM']["DOC_KTPEL"] ==""  || $data_post['SIMPANSALAM']["PENGAMBILAN"] =="" || $data_post['SIMPANSALAM']["DOC_KTPEL2"] =="" /*|| $data_post['SIMPANSALAM']["DOC_KTPEL3"] =="" || $data_post['SIMPANSALAM']["DOC_KTPEL4"] ==""*/){
			$hasil=7;
		}else{
			$numRecords = count(Daftar_salam_model::get_criteria(array("DAFTARID"=>$data_post['SIMPANSALAM']["DAFTARID"])));
			$checkRecordAktif = Daftar_salam_model::get_criteria(array("NIK_JENAZAH"=>$data_post['SIMPANSALAM']["NIK_JENAZAH"],"STATUS"=>array(1,2)));
			if(count($checkRecordAktif) > 0){
				if($checkRecordAktif[0]->status == 1){
					$hasil=3;
				}elseif($checkRecordAktif[0]->status == 2){
					$hasil=4;
				}
			}else{
				if($numRecords==0){
					$checkProvAktif = Propinsi_model::get_criteria(array("NO_PROP"=>$data_post['SIMPANSALAM']["NO_PROP"]));
					if(count($checkProvAktif) > 0){
						$namaProv = "PROVINSI ".$checkProvAktif[0]->nama_prop;
						
						$checkKabKotaAktif = Kabupaten_model::get_criteria(array("NO_PROP"=>$data_post['SIMPANSALAM']["NO_PROP"],"NO_KAB"=>$data_post['SIMPANSALAM']["NO_KAB"]));
						if(count($checkKabKotaAktif) > 0){
							if($checkKabKotaAktif[0]->no_kab > 0 && $checkKabKotaAktif[0]->no_kab < 71){
								$namaKabKota = "KABUPATEN ".$checkKabKotaAktif[0]->nama_kab;
							}else{
								$namaKabKota = $checkKabKotaAktif[0]->nama_kab;
							}
							
							$data_ktp['SIMPANSALAM']['DAFTARID'] = $data_post['SIMPANSALAM']["DAFTARID"];
							$data_ktp['SIMPANSALAM']['NO_KK'] = $data_post['SIMPANSALAM']["NO_KK"];
							$data_ktp['SIMPANSALAM']['NO_KEC'] = $data_post['SIMPANSALAM']["KEC"];
							$data_ktp['SIMPANSALAM']['NO_KEL'] = $data_post['SIMPANSALAM']["KEL"];
							$data_ktp['SIMPANSALAM']['NIK_JENAZAH'] = $data_post['SIMPANSALAM']["NIK_JENAZAH"];
							$data_ktp['SIMPANSALAM']['NAMA_JENAZAH'] = $data_post['SIMPANSALAM']["NAMA_JENAZAH"];
							/*$data_ktp['SIMPANSALAM']['TMPT_KEMATIAN'] = $data_post['SIMPANSALAM']["TMPT_KEMATIAN"];*/
							$data_ktp['SIMPANSALAM']['TMPT_KEMATIAN'] = $namaProv.", ".$namaKabKota;
							$data_ktp['SIMPANSALAM']['SEBAB_KEMATIAN'] = $data_post['SIMPANSALAM']["SEBAB_KEMATIAN"];
							$data_ktp['SIMPANSALAM']['MENERANGKAN_KEMATIAN'] = $data_post['SIMPANSALAM']["MENERANGKAN_KEMATIAN"];
							$data_ktp['SIMPANSALAM']['FORMULIR_F101'] = 'upload/permohonan/akte_salam/'.$data_post['SIMPANSALAM']["DOC_F101"];
							$data_ktp['SIMPANSALAM']['FORMULIR_F102'] = 'upload/permohonan/akte_salam/'.$data_post['SIMPANSALAM']["DOC_F102"];
							$data_ktp['SIMPANSALAM']['FORMULIR_F201'] = 'upload/permohonan/akte_salam/'.$data_post['SIMPANSALAM']["DOC_F201"];
							$data_ktp['SIMPANSALAM']['BUKTI_SKM'] = 'upload/permohonan/akte_salam/'.$data_post['SIMPANSALAM']["DOC_SKM"];
							$data_ktp['SIMPANSALAM']['SPTJM_KEMATIAN'] = 'upload/permohonan/akte_salam/'.$data_post['SIMPANSALAM']["DOC_SPTJM_KEMATIAN"];
							$data_ktp['SIMPANSALAM']['BUKTI_KTPEL'] = 'upload/permohonan/akte_salam/'.$data_post['SIMPANSALAM']["DOC_KTPEL"];
							$data_ktp['SIMPANSALAM']['BUKTI_KTPEL_PELAPOR'] = 'upload/permohonan/akte_salam/'.$data_post['SIMPANSALAM']["DOC_KTPEL2"];
							/*
							$data_ktp['SIMPANSALAM']['BUKTI_KTPEL3'] = 'upload/permohonan/akte_salam/'.$data_post['SIMPANSALAM']["DOC_KTPEL3"];
							$data_ktp['SIMPANSALAM']['BUKTI_KTPEL4'] = 'upload/permohonan/akte_salam/'.$data_post['SIMPANSALAM']["DOC_KTPEL4"];
							*/
							$data_ktp['SIMPANSALAM']['AKUN'] = $data_post['SIMPANSALAM']["AKUN"];
							$data_ktp['SIMPANSALAM']['STATUS'] = 1;
							$data_ktp['SIMPANSALAM']['PENGAMBILAN'] = $data_post['SIMPANSALAM']["PENGAMBILAN"];
							$record=new Daftar_salam_model($data_ktp['SIMPANSALAM']);
							$affected_rows=$record->save();
							if(!$affected_rows){
								$hasil=0;
							}else{
								$hasil=1;
							}
						}else{
							$hasil=6;
						}
					}else{
						$hasil=5;
					}
				}else{
					$hasil = 2;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
}