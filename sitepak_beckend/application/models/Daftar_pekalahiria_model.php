<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Daftar_pekalahiria_model extends MY_Model {	
	static $table_name='daftar_pekalahiria';
	static $primary_key=array('daftarid');
	static $before_create=array("sebelum_insert");
	
	function sebelum_insert(){
		$this->tgl_permohonan=ActiveRecord\DateTime::createFromFormat(ActiveRecord\DateTime::$DEFAULT_FORMAT,date(ActiveRecord\DateTime::$DEFAULT_FORMAT));
		$this->tgl_update=ActiveRecord\DateTime::createFromFormat(ActiveRecord\DateTime::$DEFAULT_FORMAT,date(ActiveRecord\DateTime::$DEFAULT_FORMAT));
	}
	
	function sebelum_update(){
		
	}
}