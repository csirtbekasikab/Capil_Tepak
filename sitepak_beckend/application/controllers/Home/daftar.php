<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class daftar extends CI_Controller {
    function registrasi(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['REGISTRASI']["NIK"] =="" || $data_post['REGISTRASI']["NO_KK"] =="" || $data_post['REGISTRASI']["NAMA"] =="" || $data_post['REGISTRASI']["ALAMAT"] =="" || $data_post['REGISTRASI']["KEC"] =="" || $data_post['REGISTRASI']["KEL"] =="" || $data_post['REGISTRASI']["NO_HP"] =="" || $data_post['REGISTRASI']["EMAIL"] =="" || $data_post['REGISTRASI']["PASSWORD"] ==""){
			$hasil = 5;
		}else{
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK" =>$data_post['REGISTRASI']["NIK"])));
			if($numRecords >0){
				$hasil=2;
			}else{
				$numRecordsEmail = count(User_sitepak_model::get_criteria(array("EMAIL" =>$data_post['REGISTRASI']["EMAIL"])));
				if($numRecordsEmail > 0){
					$hasil = 3;
				}else{
					$numRecordsHp = count(User_sitepak_model::get_criteria(array("NO_HP" =>$data_post['REGISTRASI']["NO_HP"])));
					if($numRecordsHp > 0){
						$hasil = 4;
					}else{
						$timestamp = time()-86400;
						$date = strtotime("+7 day", $timestamp);
						$exp = date('d-m-Y', $date);
						
						$data_post['REGISTRASI']['EXP_AKTIVASI'] = $exp;
						$data_post['REGISTRASI']['PASSWORD'] = md5($data_post['REGISTRASI']["PASSWORD"]);
						$data_post['REGISTRASI']['STATUS'] = 0;
						$record=new User_sitepak_model($data_post['REGISTRASI']);
						$affected_rows=$record->save();				
						if(!$affected_rows){
							$hasil=0;
						}else{
							$hasil=1;
						}
					}
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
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
	
	function generateRandomStringPassword() {
		$length = 16;
	    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	    $randomString = '';
	    for ($i = 0; $i < $length; $i++) {
	        $randomString .= $characters[rand(0, strlen($characters) - 1)];
	    }
	    return $randomString;
	}
	
	function lupa_password(){
		$input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['LUPA_PASS']["NIK"] =="" || $data_post['LUPA_PASS']["EMAIL"] ==""){
			$hasil = 3;
		}else{
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK" =>$data_post['LUPA_PASS']["NIK"],"EMAIL" =>$data_post['LUPA_PASS']["EMAIL"])));
			if($numRecords == 0){
				$hasil=2;
			}else{				
				$_EXISTED = TRUE;
				while($_EXISTED){
					$_NUM = $this->generateRandomString();
					$cekNUM = count(User_sitepak_model::get_criteria(array('TOKEN'=>$_NUM)));
					if($cekNUM == 0){
						$TOKEN = $_NUM;
						$_EXISTED = FALSE;
					}
				}
				$newPass = $this->generateRandomStringPassword();
				$passDecrypt = md5($newPass);
				$date = date('d-m-Y H:i:s');
				//$data_post['LUPA_PASS']['PASSWORD'] = $passDecrypt;
				$data_post['LUPA_PASS']['TGL_TOKEN'] = $date;
				$data_post['LUPA_PASS']['TOKEN'] = $TOKEN;
				$recUser=User_sitepak_model::get_criteria(array("NIK" =>$data_post['LUPA_PASS']["NIK"],"EMAIL" =>$data_post['LUPA_PASS']["EMAIL"]));
				$affected_rows=$recUser[0]->update_attributes($data_post['LUPA_PASS']);	
				
				if(!$affected_rows){
					$hasil=0;
				}else{
					$pesan = nl2br("<h3>SITEPAK<br>SISTEM INFORMASI TERPADU PELAYANAN ADMINISTRASI KEPENDUDUKAN<br>DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL<br>KABUPATEN BEKASI</h3><br><br>Permintaan pembaharuan password pada ".$date."<br>Token untuk memperbaharui password login aplikasi SITEPAK anda adalah : <b>".$TOKEN."</b><br><br>Silahkan masuk ke link https://sitepak.bekasikab.go.id/sitepak/public/?act=renew_password untuk memperbaharui password login aplikasi SITEPAK.<br><br>Apabila Anda tidak merasa pernah melakukan permintaan pembaharuan password, silahkan laporkan pada link https://sitepak.bekasikab.go.id/sitepak/public/?act=lapor", false);
					$configEmail = $this->config->item('email');
					$this->email->initialize($configEmail);
					$this->email->from($configEmail['smtp_user']);
					$this->email->to($recUser[0]->email);
					$this->email->subject('PEMBAHARUAN PASSWORD ('.$date.')');
					$this->email->message($pesan);
					if(!$this->email->send()){
						echo $this->email->print_debugger();
					}
					$hasil=1;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
	
	function renew_password(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['RENEW_PASS']["TOKEN"] =="" || $data_post['RENEW_PASS']["NIK"] =="" || $data_post['RENEW_PASS']["NEW_PASSWORD"] ==""){
			$hasil = 3;
		}else{
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK"=>$data_post['RENEW_PASS']["NIK"],"TOKEN"=>$data_post['RENEW_PASS']["TOKEN"])));
			if($numRecords == 0){
				$hasil=2;
			}else{								
				$data_post['RESET']['PASSWORD'] = md5($data_post['RENEW_PASS']["NEW_PASSWORD"]);
				$recUser=User_sitepak_model::get_criteria(array("NIK"=>$data_post['RENEW_PASS']["NIK"],"TOKEN"=>$data_post['RENEW_PASS']["TOKEN"]));
				$affected_rows=$recUser[0]->update_attributes($data_post['RESET']);
				if(!$affected_rows){
					$hasil=0;
				}else{
					$hasil=1;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
	
	function aktivasi(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['AKTIVASI']["NIK"] =="" || $data_post['AKTIVASI']["NO_KK"] =="" || $data_post['AKTIVASI']["EMAIL"] =="" || $data_post['AKTIVASI']["KODE_AKTIVASI"] ==""){
			$hasil = 3;
		}else{
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK" =>$data_post['AKTIVASI']["NIK"],"KODE_AKTIVASI"=>$data_post['AKTIVASI']["KODE_AKTIVASI"], "NO_KK"=>$data_post['AKTIVASI']["NO_KK"],"EMAIL"=>$data_post['AKTIVASI']["EMAIL"])));
			if($numRecords == 0){
				$hasil=2;
			}else{
				$date = date('d-m-Y H:i:s');
				$data_post['UPDATE']['TGL_AKTIVASI'] = $date;
				$data_post['UPDATE']['STATUS'] = 1;
				$recUser=User_sitepak_model::get_criteria(array("NIK" =>$data_post['AKTIVASI']["NIK"],"KODE_AKTIVASI"=>$data_post['AKTIVASI']["KODE_AKTIVASI"], "NO_KK"=>$data_post['AKTIVASI']["NO_KK"],"EMAIL"=>$data_post['AKTIVASI']["EMAIL"]));
				$affected_rows=$recUser[0]->update_attributes($data_post['UPDATE']);	
				if(!$affected_rows){
					$hasil=4;
				}else{
					$hasil=1;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
	
	function update_password(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['LUPA_PASS']["NIK"] =="" || $data_post['LUPA_PASS']["OLD_PASSWORD"] ==""){
			$hasil = 3;
		}else{
			$oldPassword = md5($data_post['LUPA_PASS']["OLD_PASSWORD"]);
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK" =>$data_post['LUPA_PASS']["NIK"],"PASSWORD" =>$oldPassword)));
			if($numRecords == 0){
				$hasil=2;
			}else{								
				$data_post['RESET']['PASSWORD'] = md5($data_post['LUPA_PASS']["RENEW_PASSWORD"]);
				$recUser=User_sitepak_model::get_criteria(array("NIK" =>$data_post['LUPA_PASS']["NIK"],"PASSWORD" =>$oldPassword));
				$affected_rows=$recUser[0]->update_attributes($data_post['RESET']);	
				
				if(!$affected_rows){
					$hasil=0;
				}else{
					$hasil=1;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }

	function update_email(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['LUPA_EMAIL']["NIK"] =="" || $data_post['LUPA_EMAIL']["OLD_EMAIL"] ==""){
			$hasil = "ada yg kosong";
		}else{
			$oldEmail = ($data_post['LUPA_EMAIL']["OLD_EMAIL"]);
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK" =>$data_post['LUPA_EMAIL']["NIK"],"EMAIL" =>$oldEmail)));
			if($numRecords == 0){
				$hasil=2;
			}else{								
				$data_post['RESET']['EMAIL'] = ($data_post['LUPA_EMAIL']["RENEW_EMAIL"]);
				$recUser=User_sitepak_model::get_criteria(array("NIK" =>$data_post['LUPA_EMAIL']["NIK"],"EMAIL" =>$oldEmail));
				$affected_rows=$recUser[0]->update_attributes($data_post['RESET']);	
				if(!$affected_rows){
					$hasil=0;
				}else{
					$hasil=1;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }

	function update_no_hp(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['LUPA_NO_HP']["NIK"] =="" || $data_post['LUPA_NO_HP']["OLD_NO_HP"] ==""){
			$hasil = "ada yg kosong";
		}else{
			$oldNohp = ($data_post['LUPA_NO_HP']["OLD_NO_HP"]);
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK" =>$data_post['LUPA_NO_HP']["NIK"],"NO_HP" =>$oldNohp)));
			if($numRecords > 0){
				$hasil=2;
			}else{								
				$data_post['RESET']['NO_HP'] = ($data_post['LUPA_NO_HP']["RENEW_NO_HP"]);
				$recUser=User_sitepak_model::get_criteria(array("NIK" =>$data_post['LUPA_NO_HP']["NIK"],"NO_HP" =>$oldNohp));
				$affected_rows=$recUser[0]->update_attributes($data_post['RESET']);
				if(!$affected_rows){
					$hasil=0;
				}else{
					$hasil=1;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
}