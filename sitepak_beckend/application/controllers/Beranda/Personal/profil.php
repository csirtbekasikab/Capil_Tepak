<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class profil extends CI_Controller {
    function cek_session(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		$numRecords = count(User_sitepak_model::get_criteria(array("NIK"=>$data_post['CEK_SESS']["NIK"])));
		if($numRecords>0){
			$dataUser = User_sitepak_model::get_criteria(["where"=>["NIK" => $data_post['CEK_SESS']["NIK"]],]);
			
			if($dataUser[0]->nik != $data_post['CEK_SESS']["NIK"] || $dataUser[0]->nama != $data_post['CEK_SESS']["NAMA"] || $dataUser[0]->no_kk != $data_post['CEK_SESS']["NO_KK"] || $dataUser[0]->kec != $data_post['CEK_SESS']["KEC"] || $dataUser[0]->kel != $data_post['CEK_SESS']["KEL"] || $dataUser[0]->no_hp != $data_post['CEK_SESS']["NO_HP"] || $dataUser[0]->email != $data_post['CEK_SESS']["EMAIL"]){
				$hasil = 2;
			}else{
				$hasil = 1;
			}
		}else{
			$hasil = 2;
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
	
	function simpan_kk(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['SIMPANDOC']["PATH_KK"] == ""){
			$hasil = 2;
		}else{
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK"=>$data_post['SIMPANDOC']["NIK"])));
			if($numRecords>0){
				$data_post['SIMPANDOC']['PATH_KK'] = 'upload/kk/'.$data_post['SIMPANDOC']["PATH_KK"];
				$recUser=User_sitepak_model::find([$data_post['SIMPANDOC']["NIK"]]);	
				$affected_rows=$recUser->update_attributes($data_post['SIMPANDOC']);
				if(!$affected_rows){
					$hasil=0;
				}else{
					$hasil=1;
				}
			}else{
				$hasil = 3;
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
	
	function cek_profil(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		$numRecords = count(User_sitepak_model::get_criteria(array("NIK"=>$data_post['CEK_DATA_PROFIL']["NIK"])));
		if($numRecords>0){
			$dataUser = User_sitepak_model::get_criteria(["where"=>["NIK" => $data_post['CEK_DATA_PROFIL']["NIK"]],]);
			$hasil = $dataUser[0];
			$this->output->set_content_type('application/json')->set_output($hasil->to_json());
		}else{
			$hasil = "";
		}
    }
	
	function cek_tgl_libur(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		$numRecords = count(Tgl_libur_model::get_criteria(array("TANGGAL"=>MY_model::create_date($data_post['CEK_TGL_LIBUR']["TANGGAL"]))));
		if($numRecords>0){
			$dataTanggal = Tgl_libur_model::get_criteria(["where"=>["TANGGAL" => MY_model::create_date($data_post['CEK_TGL_LIBUR']["TANGGAL"])],]);
			$hasil = $dataTanggal[0];
			$this->output->set_content_type('application/json')->set_output($hasil->to_json());
		}else{
			$hasil = "";
		}
    }
	
	function simpan_ubah_profil(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['SIMPANUBAHPROFIL']["NO_KK"] == "" || $data_post['SIMPANUBAHPROFIL']["ALAMAT"] == "" /*|| $data_post['SIMPANUBAHPROFIL']["NO_HP"] == "" || $data_post['SIMPANUBAHPROFIL']["EMAIL"] == ""*/ || $data_post['SIMPANUBAHPROFIL']["KEC"] == "" || $data_post['SIMPANUBAHPROFIL']["KEL"] == ""){
			$hasil = 6;
		}else{
			$numRecords = count(User_sitepak_history_ubah_model::get_criteria(array("HISTORYID"=>$data_post['SIMPANUBAHPROFIL']["HISTORYID"])));
			$checkRecordAktif = User_sitepak_history_ubah_model::get_criteria(array("NIK"=>$data_post['SIMPANUBAHPROFIL']["NIK"],"STATUS"=>array(1,2)));
			if(count($checkRecordAktif) > 0){
				if($checkRecordAktif[0]->status == 1){
					$hasil=3;
				}elseif($checkRecordAktif[0]->status == 2){
					$hasil=4;
				}
			}else{
				if($numRecords==0){
					$recUser=User_sitepak_model::find([$data_post['SIMPANUBAHPROFIL']["NIK"]]);
					if($recUser->no_kk != $data_post['SIMPANUBAHPROFIL']["NO_KK"] || $recUser->alamat != $data_post['SIMPANUBAHPROFIL']["ALAMAT"] || $recUser->kec != $data_post['SIMPANUBAHPROFIL']["KEC"] || $recUser->kel != $data_post['SIMPANUBAHPROFIL']["KEL"]){
						//$data_post['SIMPANUBAHPROFIL']['HISTORYID'] = $data_post['SIMPANUBAHPROFIL']["HISTORYID"];
						//$data_post['SIMPANUBAHPROFIL']['NIK'] = $data_post['SIMPANUBAHPROFIL']["NIK"];
						//$data_post['SIMPANUBAHPROFIL']['NO_KK'] = $data_post['SIMPANUBAHPROFIL']["NO_KK"];
						//$data_post['SIMPANUBAHPROFIL']['NAMA'] = $data_post['SIMPANUBAHPROFIL']["NAMA"];
						//$data_post['SIMPANUBAHPROFIL']['NO_KEC'] = $data_post['SIMPANUBAHPROFIL']["KEC"];
						//$data_post['SIMPANUBAHPROFIL']['NO_KEL'] = $data_post['SIMPANUBAHPROFIL']["KEL"];
						//$data_post['SIMPANUBAHPROFIL']['ALAMAT'] = $data_post['SIMPANUBAHPROFIL']["ALAMAT"];
						//$data_post['SIMPANUBAHPROFIL']['NO_HP'] = $data_post['SIMPANUBAHPROFIL']["NO_HP"];
						//$data_post['SIMPANUBAHPROFIL']['EMAIL'] = $data_post['SIMPANUBAHPROFIL']["EMAIL"];
						//$data_post['SIMPANUBAHPROFIL']['FOTO'] = 'upload/permohonan/ubah_profil/'.$data_post['SIMPANUBAHPROFIL']["FOTO"];
						//$data_post['SIMPANUBAHPROFIL']['PATH_KK'] = 'upload/permohonan/ubah_profil/'.$data_post['SIMPANUBAHPROFIL']["PATH_KK"];
						//$data_post['SIMPANUBAHPROFIL']['AKUN'] = $data_post['SIMPANUBAHPROFIL']["AKUN"];
						//$data_post['SIMPANUBAHPROFIL']['STATUS'] = 1;
						$record=new User_sitepak_history_ubah_model($data_post['SIMPANUBAHPROFIL']);
						$affected_rows=$record->save();
						if(!$affected_rows){
							$hasil=0;
						}else{
							$hasil=1;
						}
					}else{
						if($data_post['SIMPANUBAHPROFIL']["PATH_KK"] == ""){
							$hasil=5;
						}else{
							$record=new User_sitepak_history_ubah_model($data_post['SIMPANUBAHPROFIL']);
							$affected_rows=$record->save();
							if(!$affected_rows){
								$hasil=0;
							}else{
								$hasil=1;
							}
						}
					}
				}else{
					$hasil = 2;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
	
	function simpan_ubah_foto_profil(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['SIMPANSRCPROFIL']["FOTO"] == ""){
			$hasil = array('status' => 3);
		}else{
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK"=>$data_post['SIMPANSRCPROFIL']["NIK"])));
			if($numRecords>0){
				$data_post['SIMPANSRCPROFIL']['FOTO'] = $data_post['SIMPANSRCPROFIL']["FOTO"];
				$recUser = User_sitepak_model::find([$data_post['SIMPANSRCPROFIL']["NIK"]]);
				$pathFotoLama = $recUser->foto;
				$affected_rows=$recUser->update_attributes($data_post['SIMPANSRCPROFIL']);
				if(!$affected_rows){
					$hasil = array('status' => 0);
				}else{
					$hasil = array('status' => 1, 'pathFotoLama'=>$pathFotoLama);
				}
			}else{
				$hasil = array('status' => 2);
			}
		}
		$this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }
	
	function update_password(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['LUPA_PASS']["NIK"] == "" || $data_post['LUPA_PASS']["OLD_PASSWORD"] == "" || $data_post['LUPA_PASS']["NEW_PASSWORD"] == "" || $data_post['LUPA_PASS']["RENEW_PASSWORD"] == ""){
			$hasil = 3;
		}else{
			$oldPassword = md5($data_post['LUPA_PASS']["OLD_PASSWORD"]);
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK"=>$data_post['LUPA_PASS']["NIK"],"PASSWORD"=>$oldPassword)));
			if($numRecords == 0){
				$hasil=2;
			}else{								
				$data_post['UBAH']['PASSWORD'] = md5($data_post['LUPA_PASS']["NEW_PASSWORD"]);
				$recUser=User_sitepak_model::get_criteria(array("NIK"=>$data_post['LUPA_PASS']["NIK"],"PASSWORD"=>$oldPassword));
				$affected_rows=$recUser[0]->update_attributes($data_post['UBAH']);	
				
				if(!$affected_rows){
					$hasil=0;
				}else{
					$hasil=1;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
	
	function generateRandomStringToken() {
		$length = 20;
	    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	    $randomString = '';
	    for ($i = 0; $i < $length; $i++) {
	        $randomString .= $characters[rand(0, strlen($characters) - 1)];
	    }
	    return $randomString;
	}
	
	function token_update_no_hp(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['UBAH_NO_HP']["NIK"] == "" || $data_post['UBAH_NO_HP']["OLD_NO_HP"] == "" || $data_post['UBAH_NO_HP']["NEW_NO_HP"] == "" || $data_post['UBAH_NO_HP']["RENEW_NO_HP"] == ""){
			$hasil = 3;
		}else{
			$oldNoHp = $data_post['UBAH_NO_HP']["OLD_NO_HP"];
			$newNoHp = $data_post['UBAH_NO_HP']["NEW_NO_HP"];
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK"=>$data_post['UBAH_NO_HP']["NIK"],"NO_HP"=>$oldNoHp)));
			if($numRecords == 0){
				$hasil=2;
			}else{
				$cekNoHpWajibUnik = count(User_sitepak_model::get_criteria(array("NO_HP"=>$newNoHp)));
				if($cekNoHpWajibUnik == 0){
					$_EXISTED = TRUE;
					while($_EXISTED){
						$_NUM = $this->generateRandomStringToken();
						$cekNUM = count(User_sitepak_model::get_criteria(array('TOKEN'=>$_NUM)));
						if($cekNUM == 0){
							$TOKEN = $_NUM;
							$_EXISTED = FALSE;
						}
					}
					
					$date = date('d-m-Y H:i:s');
					$expToken = date('d-m-Y H:i:s', strtotime("+60 min"));
					$data_post['UBAH']['TGL_TOKEN'] = $date;
					$data_post['UBAH']['EXP_TOKEN'] = $expToken;
					$data_post['UBAH']['TOKEN'] = $TOKEN;
					$data_post['UBAH']['NO_HP_BARU'] = $data_post['UBAH_NO_HP']["NEW_NO_HP"];
					$recUser=User_sitepak_model::get_criteria(array("NIK"=>$data_post['UBAH_NO_HP']["NIK"],"NO_HP"=>$oldNoHp));
					$affected_rows=$recUser[0]->update_attributes($data_post['UBAH']);
					if(!$affected_rows){
						$hasil=0;
					}else{
						$pesan = nl2br("<h3>SITEPAK<br>SISTEM INFORMASI TERPADU PELAYANAN ADMINISTRASI KEPENDUDUKAN<br>DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL<br>KABUPATEN BEKASI</h3><br><br>Permintaan perubahan nomor handphone pada ".$date."<br>Token untuk perubahan nomor handphone anda adalah : <b>".$TOKEN."</b><br>Token tersebut berlaku sampai ".$expToken.".<br><br>Silahkan masukkan token tersebut pada halaman Aktivasi Perubahan Nomor Handphone. Untuk menuju halaman Aktivasi Perubahan Nomor Handphone, silahkan anda masuk kembali ke halaman Ubah Nomor Handphone, dan klik menu Aktivasi Perubahan Nomor Handphone.<br><br>Apabila Anda tidak merasa pernah melakukan permintaan perubahan nomor handphone, silahkan laporkan pada link https://sitepak.bekasikab.go.id/sitepak/public/?act=lapor", false);
						$configEmail = $this->config->item('email');
						$this->email->initialize($configEmail);
						$this->email->from($configEmail['smtp_user']);
						$this->email->to($recUser[0]->email);
						$this->email->subject('PEMBAHARUAN NOMOR HANDPHONE ('.$date.')');
						$this->email->message($pesan);
						if(!$this->email->send()){
							//echo $this->email->print_debugger();
							$hasil=4;
						}
						$hasil=1;
					}
				}else{
					$hasil=5;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
	
	function aktivasi_token_update_no_hp(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['AKTIVASI_NO_HP']["NIK"] == "" || $data_post['AKTIVASI_NO_HP']["TOKEN"] == "" || $data_post['AKTIVASI_NO_HP']["OLD_NO_HP"] == "" || $data_post['AKTIVASI_NO_HP']["NEW_NO_HP"] == ""){
			$hasil = 3;
		}else{
			$nik = $data_post['AKTIVASI_NO_HP']["NIK"];
			$oldNoHp = $data_post['AKTIVASI_NO_HP']["OLD_NO_HP"];
			$token = $data_post['AKTIVASI_NO_HP']["TOKEN"];
			$newNoHp = $data_post['AKTIVASI_NO_HP']["NEW_NO_HP"];
			
			$checkRecordAktif = User_sitepak_model::get_criteria(array("NIK"=>$nik,"NO_HP"=>$oldNoHp,"TOKEN"=>$token));
			if(count($checkRecordAktif) > 0){
				if($checkRecordAktif[0]->no_hp_baru == ""){
					$hasil = 6;
				}else{
					if($checkRecordAktif[0]->no_hp_baru == $newNoHp){
						$date = date('d-m-Y H:i:s');
						if($checkRecordAktif[0]->exp_token <= $date){
							$hasil = 5;
						}else{
							$data_post['AKTIVASI']['NO_HP'] = $checkRecordAktif[0]->no_hp_baru;
							$data_post['AKTIVASI']['NO_HP_BARU'] = "";
							$recUser=User_sitepak_model::get_criteria(array("NIK"=>$nik,"NO_HP"=>$oldNoHp,"TOKEN"=>$token,"NO_HP_BARU"=>$newNoHp));
							$affected_rows=$recUser[0]->update_attributes($data_post['AKTIVASI']);
							if(!$affected_rows){
								$hasil = 0;
							}else{
								$pesan = nl2br("<h3>SITEPAK<br>SISTEM INFORMASI TERPADU PELAYANAN ADMINISTRASI KEPENDUDUKAN<br>DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL<br>KABUPATEN BEKASI</h3><br><br>Nomor handphone anda berhasil diperbaharui pada ".$date.".<br><br>Apabila Anda tidak merasa pernah melakukan permintaan perubahan nomor handphone, silahkan laporkan pada link https://sitepak.bekasikab.go.id/sitepak/public/?act=lapor", false);
								$configEmail = $this->config->item('email');
								$this->email->initialize($configEmail);
								$this->email->from($configEmail['smtp_user']);
								$this->email->to($recUser[0]->email);
								$this->email->subject('PEMBAHARUAN NOMOR HANDPHONE ('.$date.')');
								$this->email->message($pesan);
								if(!$this->email->send()){
									//echo $this->email->print_debugger();
									$hasil=4;
								}
								$hasil=1;
							}
						}
					}else{
						$hasil = 7;
					}
				}
			}else{
				$hasil = 2;
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
	
	function token_update_email(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['UBAH_EMAIL']["NIK"] == "" || $data_post['UBAH_EMAIL']["OLD_EMAIL"] == "" || $data_post['UBAH_EMAIL']["NEW_EMAIL"] == "" || $data_post['UBAH_EMAIL']["RENEW_EMAIL"] == ""){
			$hasil = 3;
		}else{
			$oldEmail = $data_post['UBAH_EMAIL']["OLD_EMAIL"];
			$newEmail = $data_post['UBAH_EMAIL']["NEW_EMAIL"];
			$numRecords = count(User_sitepak_model::get_criteria(array("NIK"=>$data_post['UBAH_EMAIL']["NIK"],"EMAIL"=>$oldEmail)));
			if($numRecords == 0){
				$hasil = 2;
			}else{
				$cekEmailWajibUnik = count(User_sitepak_model::get_criteria(array("EMAIL"=>$newEmail)));
				if($cekEmailWajibUnik == 0){
					$_EXISTED = TRUE;
					while($_EXISTED){
						$_NUM = $this->generateRandomStringToken();
						$cekNUM = count(User_sitepak_model::get_criteria(array('TOKEN'=>$_NUM)));
						if($cekNUM == 0){
							$TOKEN = $_NUM;
							$_EXISTED = FALSE;
						}
					}
					
					$date = date('d-m-Y H:i:s');
					$expToken = date('d-m-Y H:i:s', strtotime("+60 min"));
					$data_post['UBAH']['TGL_TOKEN'] = $date;
					$data_post['UBAH']['EXP_TOKEN'] = $expToken;
					$data_post['UBAH']['TOKEN'] = $TOKEN;
					$data_post['UBAH']['EMAIL_BARU'] = $data_post['UBAH_EMAIL']["NEW_EMAIL"];
					$recUser=User_sitepak_model::get_criteria(array("NIK"=>$data_post['UBAH_EMAIL']["NIK"],"EMAIL"=>$oldEmail));
					$affected_rows=$recUser[0]->update_attributes($data_post['UBAH']);
					if(!$affected_rows){
						$hasil = 0;
					}else{
						$pesan = nl2br("<h3>SITEPAK<br>SISTEM INFORMASI TERPADU PELAYANAN ADMINISTRASI KEPENDUDUKAN<br>DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL<br>KABUPATEN BEKASI</h3><br><br>Permintaan perubahan e-mail pada ".$date."<br>Token untuk perubahan e-mail anda adalah : <b>".$TOKEN."</b><br>Token tersebut berlaku sampai ".$expToken.".<br><br>Silahkan masukkan token tersebut pada halaman Aktivasi Perubahan E-Mail. Untuk menuju halaman Aktivasi Perubahan E-Mail, silahkan anda masuk kembali ke halaman Ubah E-Mail, dan klik menu Aktivasi Perubahan E-Mail.<br><br>Apabila Anda tidak merasa pernah melakukan permintaan perubahan e-mail, silahkan laporkan pada link https://sitepak.bekasikab.go.id/sitepak/public/?act=lapor", false);
						$configEmail = $this->config->item('email');
						$this->email->initialize($configEmail);
						$this->email->from($configEmail['smtp_user']);
						$this->email->to($data_post['UBAH_EMAIL']["NEW_EMAIL"]);
						$this->email->subject('PEMBAHARUAN E-MAIL ('.$date.')');
						$this->email->message($pesan);
						if(!$this->email->send()){
							//echo $this->email->print_debugger();
							$hasil=4;
						}
						$hasil = 1;
					}
				}else{
					$hasil = 5;
				}
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
	
	function aktivasi_token_update_email(){
        $input_data =file_get_contents('php://input');
		$data_post=json_decode($input_data, true);
		$hasil=[];
		if($data_post['AKTIVASI_EMAIL']["NIK"] == "" || $data_post['AKTIVASI_EMAIL']["TOKEN"] == "" || $data_post['AKTIVASI_EMAIL']["OLD_EMAIL"] == "" || $data_post['AKTIVASI_EMAIL']["NEW_EMAIL"] == ""){
			$hasil = 3;
		}else{
			$nik = $data_post['AKTIVASI_EMAIL']["NIK"];
			$oldEmail = $data_post['AKTIVASI_EMAIL']["OLD_EMAIL"];
			$token = $data_post['AKTIVASI_EMAIL']["TOKEN"];
			$newEmail = $data_post['AKTIVASI_EMAIL']["NEW_EMAIL"];
			
			$checkRecordAktif = User_sitepak_model::get_criteria(array("NIK"=>$nik,"EMAIL"=>$oldEmail,"TOKEN"=>$token));
			if(count($checkRecordAktif) > 0){
				if($checkRecordAktif[0]->email_baru == ""){
					$hasil = 6;
				}else{
					if($checkRecordAktif[0]->email_baru == $newEmail){
						$date = date('d-m-Y H:i:s');
						if($checkRecordAktif[0]->exp_token <= $date){
							$hasil = 5;
						}else{
							$data_post['AKTIVASI']['EMAIL'] = $checkRecordAktif[0]->email_baru;
							$data_post['AKTIVASI']['EMAIL_BARU'] = "";
							$recUser=User_sitepak_model::get_criteria(array("NIK"=>$nik,"EMAIL"=>$oldEmail,"TOKEN"=>$token,"EMAIL_BARU"=>$newEmail));
							$affected_rows=$recUser[0]->update_attributes($data_post['AKTIVASI']);
							if(!$affected_rows){
								$hasil = 0;
							}else{
								$pesan = nl2br("<h3>SITEPAK<br>SISTEM INFORMASI TERPADU PELAYANAN ADMINISTRASI KEPENDUDUKAN<br>DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL<br>KABUPATEN BEKASI</h3><br><br>E-mail anda berhasil diperbaharui pada ".$date.".<br><br>Apabila Anda tidak merasa pernah melakukan permintaan perubahan e-mail, silahkan laporkan pada link https://sitepak.bekasikab.go.id/sitepak/public/?act=lapor", false);
								$configEmail = $this->config->item('email');
								$this->email->initialize($configEmail);
								$this->email->from($configEmail['smtp_user']);
								$this->email->to($recUser[0]->email);
								$this->email->subject('PEMBAHARUAN E-MAIL ('.$date.')');
								$this->email->message($pesan);
								if(!$this->email->send()){
									//echo $this->email->print_debugger();
									$hasil=4;
								}
								$hasil=1;
							}
						}
					}else{
						$hasil = 7;
					}
				}
			}else{
				$hasil = 2;
			}
		}
		$this->output->set_content_type('application/json')->set_output($hasil);
    }
}