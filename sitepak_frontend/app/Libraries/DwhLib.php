<?
namespace App\Libraries;
use App\Models\ALembagaModel;
use App\Models\AUserModel;
use App\Models\SeqnLembagaModel;
use App\Models\AReferensiModel;
use App\Models\SetupPropModel;
use App\Models\SetupKabModel;
use App\Models\MstWilayahModel;
use App\Models\VStatusMetodeLembagaModel;
use App\Models\VStatusMetodeLembagaOkModel;
class DwhLib{
	protected $idLembaga;
	protected $KategoriLembaga;
    protected $auth=false;
    protected $value=["no_prop"=>[],"no_kab"=>[],"lembaga"=>[]];
	
	public function __construct(array $attributes = []){
		if(isset($attributes["lembaga"])){
			$this->idLembaga=$attributes["lembaga"];
		}
		if(isset($attributes["auth"])){
			$this->auth=$attributes["auth"];
		}
		if(isset($attributes["val_lembaga"])){
			$this->value["lembaga"]=$attributes["val_lembaga"];
		}
		helper("form");
    }
	
	function LembagaList(){
		$queryLembaga = ALembagaModel::select("kode_lembaga","nama_lembaga_pengguna","nama_dashboard")->orderBy("nama_dashboard");
		$listLembaga=[];
		$default=["0"=>"== Pilih Nama Lembaga Pengguna =="];
		
		$dataLembaga=$queryLembaga->get();
		$listLembaga=$default;
		foreach($dataLembaga as $lembaga){
			$listLembaga[$lembaga->kode_lembaga]=$lembaga->kode_lembaga." - ".$lembaga->nama_dashboard;
		}
		//print_r($listLembaga);
		return $listLembaga; 
	}
	
	function LembagaListNull(){
		$queryLembaga = ALembagaModel::select("kode_lembaga","nama_lembaga_pengguna","nama_dashboard")->where("id_dwh","=",NULL)->orderBy("nama_lembaga_pengguna");
		$listLembaga=[];
		$default=["0"=>"== Pilih Nama Lembaga Pengguna =="];
		
		$dataLembaga=$queryLembaga->get();
		$listLembaga=$default;
		foreach($dataLembaga as $lembaga){
			$listLembaga[$lembaga->kode_lembaga]=$lembaga->nama_lembaga_pengguna;
		}
		//print_r($listLembaga);
		return $listLembaga; 
	}
	
	function LembagaListIdDwh(){
		$queryLembaga = ALembagaModel::select("id_dwh","nama_lembaga_pengguna","nama_dashboard")->where("id_dwh","!=",NULL)->orderBy("nama_lembaga_pengguna");
		$listLembaga=[];
		$default=["0"=>"== Pilih ID / Nama Lembaga Pengguna =="];
		
		$dataLembaga=$queryLembaga->get();
		$listLembaga=$default;
		foreach($dataLembaga as $lembaga){
			$listLembaga[$lembaga->id_dwh]=$lembaga->nama_lembaga_pengguna;
		}
		//print_r($listLembaga);
		return $listLembaga; 
	}
	
	function LembagaListIdDwhDashboard(){
		$queryLembaga = ALembagaModel::select("id_dwh","nama_lembaga_pengguna","nama_dashboard")->where("id_dwh","!=",NULL)->orderBy("nama_dashboard");
		$listLembaga=[];
		$default=["0"=>"== Pilih ID / Nama Lembaga Pengguna =="];
		
		$dataLembaga=$queryLembaga->get();
		$listLembaga=$default;
		foreach($dataLembaga as $lembaga){
			$listLembaga[$lembaga->id_dwh]=$lembaga->id_dwh." - ".$lembaga->nama_dashboard;
		}
		//print_r($listLembaga);
		return $listLembaga; 
	}
	
	public function showReferensi($kode,$param,$name){
		$queryLembaga=AReferensiModel::select("no","deskripsi")->where("sect","=",$kode)->orderBy("no");
		$listLembaga=[];
		$default=["0"=>"== Pilihan =="];
		
		$dataLembaga=$queryLembaga->get();
		$listLembaga=$default;
		foreach($dataLembaga as $lembaga){
			$listLembaga[$lembaga->no]=$lembaga->deskripsi;
		}
		
		
		return \form_dropdown($name,$listLembaga,"",$param); 
	}
	
	public function showReferensi2($namaDropDown,$kode,$param,$name){
		$queryLembaga=AReferensiModel::select("no","deskripsi")->where("sect","=",$kode)->orderBy("no");
		$listLembaga=[];
		$default=["0"=>$namaDropDown];
		
		$dataLembaga=$queryLembaga->get();
		$listLembaga=$default;
		foreach($dataLembaga as $lembaga){
			$listLembaga[$lembaga->no]=$lembaga->deskripsi;
		}
		
		
		return \form_dropdown($name,$listLembaga,"",$param); 
	}
	
	public function showReferensiTranslate($kode,$param,$name){
		$queryLembaga=AReferensiModel::select("no","deskripsi")->where("sect","=",$kode)->orderBy("no");
		$listLembaga=[];
		$default=["0"=>"== Pilihan =="];
		
		$dataLembaga=$queryLembaga->get();
		$listLembaga=$default;
		foreach($dataLembaga as $lembaga){
			$listLembaga[$lembaga->deskripsi]=$lembaga->deskripsi;
		}
		
		
		return \form_dropdown($name,$listLembaga,"",$param); 
	}
	
	public function showAgamaTranslate($kode,$param,$name){
		$queryLembaga=AReferensiModel::select("no","deskripsi")->where("sect","=",$kode)->orderBy("no");
		$listLembaga=[];
		$default=["0"=>"== Agama =="];
		
		$dataLembaga=$queryLembaga->get();
		$listLembaga=$default;
		foreach($dataLembaga as $lembaga){
			$listLembaga[$lembaga->deskripsi]=$lembaga->deskripsi;
		}
		
		
		return \form_dropdown($name,$listLembaga,"",$param); 
	}
	
	public function showStatusKawinTranslate($kode,$param,$name){
		$queryLembaga=AReferensiModel::select("no","deskripsi")->where("sect","=",$kode)->orderBy("no");
		$listLembaga=[];
		$default=["0"=>"== Status Perkawinan =="];
		
		$dataLembaga=$queryLembaga->get();
		$listLembaga=$default;
		foreach($dataLembaga as $lembaga){
			$listLembaga[$lembaga->deskripsi]=$lembaga->deskripsi;
		}
		
		
		return \form_dropdown($name,$listLembaga,"",$param); 
	}
	
	public function showPekerjaanTranslate($kode,$param,$name){
		$queryLembaga=AReferensiModel::select("no","deskripsi")->where("sect","=",$kode)->orderBy("no");
		$listLembaga=[];
		$default=["0"=>"== Jenis Pekerjaan =="];
		
		$dataLembaga=$queryLembaga->get();
		$listLembaga=$default;
		foreach($dataLembaga as $lembaga){
			$listLembaga[$lembaga->deskripsi]=$lembaga->deskripsi;
		}
		
		
		return \form_dropdown($name,$listLembaga,"",$param); 
	}
	
	function namaProvinsi($noProp){
		$result = SetupPropModel::select("nama_prop")->where("no_prop","=",$noProp)->get();
		$namaProp =$result[0]->nama_prop;
		return $namaProp;
	}
	function namaKabupaten($noProp,$noKab){
		$result = SetupKabModel::select("nama_kab")->where("no_prop","=",$noProp)->where("no_kab","=",$noKab)->get();
		$namaKab =$result[0]->nama_kab;
		return $namaKab;
	}
	
	function namaWilayah($noProp,$noKab){
		$result = MstWilayahModel::select("nama_wilayah")->where("no_prop","=",$noProp)->where("no_kab","=",$noKab)->get();
		$namaWil =$result[0]->nama_wilayah;
		return $namaWil;
	}
	
	function namaLembaga($idDwh){
		if(substr($idDwh,0,-5)=="DISDUKCAPIL"){
			$nama = $idDwh;
		}else{
			$result = ALembagaModel::select("id_dwh")->where("id_dwh","=",$idDwh)->get();
			$nama =$result[0]->id_dwh;
		}
		
		return $nama;
	}
	
	function namaLembagaTranslate($idDwh){
		if(substr($idDwh,0,-5)=="DISDUKCAPIL"){
			$nama = $idDwh;
		}else{
			$result = ALembagaModel::select("nama_dashboard")->where("id_dwh","=",$idDwh)->get();
			if(count($result)==0){
				$nama = $idDwh;
			}else{
				$nama =$result[0]->nama_dashboard;
			}
			
		}
		
		return $nama;
	}
	
	function getStatusWs($idDwh){
		$result = VStatusMetodeLembagaModel::select("status_metode_akses_ws")->where("id_dwh","=",$idDwh)->get();
		if(count($result)==0){
			$nama = "-";
		}else{
			$nama = (int)$result[0]->status_metode_akses_ws;
		}
		
		return $nama;
	}
	
	function getStatusPortal($idDwh){
		$result = VStatusMetodeLembagaModel::select("status_metode_akses_wp")->where("id_dwh","=",$idDwh)->get();
		if(count($result)==0){
			$nama = "-";
		}else{
			$nama = (int)$result[0]->status_metode_akses_wp;
		}
		
		return $nama;
	}
	
	function getStatusWsByKode($kodeLembaga){
		$result = VStatusMetodeLembagaModel::select("status_metode_akses_ws")->where("kode_lembaga","=",$kodeLembaga)->get();
		if(count($result)==0){
			$nama = "-";
		}else{
			$nama = (int)$result[0]->status_metode_akses_ws;
		}
		
		return $nama;
	}
	
	function getStatusPortalByKode($kodeLembaga){
		$result = VStatusMetodeLembagaModel::select("status_metode_akses_wp")->where("kode_lembaga","=",$kodeLembaga)->get();
		if(count($result)==0){
			$nama = "-";
		}else{
			$nama = (int)$result[0]->status_metode_akses_wp;
		}
		
		return $nama;
	}
	
	function getStatusWsByKodeTanggal($kodeLembaga,$tgl){
		$result = VStatusMetodeLembagaOkModel::select("status_metode_akses_ws")->where("kode_lembaga","=",$kodeLembaga)->where("tanggal","=",$tgl)->get();
		if(count($result)==0){
			$nama = "-";
		}else{
			$nama = (int)$result[0]->status_metode_akses_ws;
		}
		
		return $nama;
	}
	
	function getStatusPortalByKodeTanggal($kodeLembaga,$tgl){
		$result = VStatusMetodeLembagaOkModel::select("status_metode_akses_wp")->where("kode_lembaga","=",$kodeLembaga)->where("tanggal","=",$tgl)->get();
		if(count($result)==0){
			$nama = "-";
		}else{
			$nama = (int)$result[0]->status_metode_akses_wp;
		}
		
		return $nama;
	}
	
	function getReferensi($id,$parentId){
		$result = AReferensiModel::select("deskripsi")->where("no","=",$id)->where("sect","=",$parentId)->get();
		$hasil =$result[0]->deskripsi;
		return $hasil;
	}
	
	function genKodeLembaga($tingkat,$pengguna,$kategori,$tgl){
		
		$keyResult = "";
		$key="LMBG".$tingkat.
					$pengguna.
						str_pad($kategori,2,"0",STR_PAD_LEFT).$tgl;
		$mapValue = array();
		$mapValue["sequence_name"] = $key;
		//$result = SeqnLembagaModel::get_criteria(array('conditions'=>array('SEQUENCE_NAME = ?',$key)));
		$result = SeqnLembagaModel::find($key);
		if(!$result){
			$mapValue["curr_val"] = 1;
			$record = new SeqnLembagaModel();
			$record->fill($mapValue);
			$record->save();
			$keyResult = $key.str_pad($mapValue["curr_val"],4,"0",STR_PAD_LEFT);
		}else{
			$mapValue["curr_val"] = $result->curr_val + 1;	
			SeqnLembagaModel::where('sequence_name',$key)->update(["curr_val"=>$mapValue["curr_val"]]);
			$keyResult = $key.str_pad((string)($mapValue["curr_val"]),4,"0",STR_PAD_LEFT);
		}
		return substr($keyResult,4);
	}
	
	function UserList(){
		$queryUser = AUserModel::select("user_id","nama_lgkp")->orderBy("nama_lgkp");
		$listUser=[];
		$default=["0"=>"== Pilih ID User / Nama Lengkap =="];
		
		$dataUser=$queryUser->get();
		$listUser=$default;
		foreach($dataUser as $user){
			$listUser[$user->user_id]=$user->user_id." - ".$user->nama_lgkp;
		}
		//print_r($listLembaga);
		return $listUser; 
	}
	
	function namaLembagaPengguna($idDwh){
		$result = ALembagaModel::select("nama_lembaga_pengguna")->where("id_dwh","=",$idDwh)->get();
		if(count($result)==0){
			$nama="-";
		}else{
			$nama =$result[0]->nama_lembaga_pengguna;
		}
		return $nama;
	}
	
	function getKodeLembagaPengguna($idDwh){
		$result = ALembagaModel::select("kode_lembaga")->where("id_dwh","=",$idDwh)->get();
		if(count($result)==0){
			$nama="-";
		}else{
			$nama =$result[0]->kode_lembaga;
		}
		return $nama;
	}
	
	function namaLembagaPenggunaByKode($kode){
		$result = ALembagaModel::select("nama_lembaga_pengguna")->where("kode_lembaga","=",$kode)->get();
		if(count($result)==0){
			$nama="-";
		}else{
			$nama =$result[0]->nama_lembaga_pengguna;
		}
		return $nama;
	}

	function namaPksLembagaPenggunaByIdDwh($idDwh){
		$result = ALembagaModel::select("nama_lembaga_pengguna")->where("id_dwh","=",$idDwh)->get();
		if(count($result)==0){
			$nama="-";
		}else{
			$nama =$result[0]->nama_lembaga_pengguna;
		}
		return $nama;
	}

	function namaPksLembagaPenggunaByKode($kode){
		$result = ALembagaModel::select("nama_lembaga_pengguna")->where("kode_lembaga","=",$kode)->get();
		if(count($result)==0){
			$nama="-";
		}else{
			$nama =$result[0]->nama_lembaga_pengguna;
		}
		return $nama;
	}

	function namaDashboardLembagaPenggunaByIdDwh($idDwh){
		$result = ALembagaModel::select("nama_dashboard")->where("id_dwh","=",$idDwh)->get();
		if(count($result)==0){
			$nama="-";
		}else{
			$nama =$result[0]->nama_dashboard;
		}
		return $nama;
	}

	function namaDashboardLembagaPenggunaByKode($kode){
		$result = ALembagaModel::select("nama_dashboard")->where("kode_lembaga","=",$kode)->get();
		if(count($result)==0){
			$nama="-";
		}else{
			$nama =$result[0]->nama_dashboard;
		}
		return $nama;
	}

	function kuotaLembagaPenggunaByIdDwh($idDwh){
		$result = ALembagaModel::select("kuota")->where("id_dwh","=",$idDwh)->get();
		if(count($result)==0){
			$kuota="Kuota Belum Diinputkan";
		}else{
			$kuota =$result[0]->kuota;
		}
		return $kuota;
	}
	
	function namaTingkatan($idTingkatan){
		if($idTingkatan==1){
			$namaTingkatan = "PUSAT";
		}elseif($idTingkatan==2){
			$namaTingkatan = "PROVINSI";
		}else{
			$namaTingkatan = "KABUPATEN/KOTA";
		}
		
		return $namaTingkatan;
	}
	
	function getStatusAktivasi($id){
		if($id==1){
			$namaStatus = "<span class='text-theme-6'>Aktif</span>";
		}else{
			$namaStatus = "<span class='text-theme-4'>Tidak Aktif</span>";
		}
		
		return $namaStatus;
	}
	
	function getStatusAkses($id){
		if($id==1){
			$namaStatus = "AKTIF";
		}elseif($id==2){
			$namaStatus = "TIDAK AKTIF";
		}elseif($id==7){
			$namaStatus = "TIDAK TERDAFTAR";
		}else{
			$namaStatus = "-";
		}
		
		return $namaStatus;
	}
	
	function getBiodata($nik){
		$config = new \Config\Config_app();
		$url = $config->urlBiodata;
		
		$curl = curl_init();
		curl_setopt_array($curl, array(
		CURLOPT_URL => $url,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
		"nik" :'.$nik.',
		"kode_lembaga" : "TEST"
		}',
		CURLOPT_HTTPHEADER => array(
		'Content-Type: application/json'
		),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		echo $response;
	}
}