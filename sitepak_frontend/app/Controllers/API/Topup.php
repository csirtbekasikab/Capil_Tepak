<?php namespace App\Controllers\API;
use App\Controllers\BaseController;
use App\Models\ALembagaModel;
use App\Models\LogTopupModel;
use App\Libraries\DwhLib;
use Illuminate\Database\Query\Expression;

class Topup extends BaseController
{
	
	function Kuota(){
		$idTransaksi=$this->request->getJsonVar('id_transaksi',true);
		$checkLembaga=$this->request->getJsonVar('kode_lembaga',true);
		$checkJenisTopup=$this->request->getJsonVar('jenis_topup',true);
		$jumlahTopup = $this->request->getJsonVar('jumlah_topup',true);
		$jumlahTotal = 1000 + $jumlahTopup;
		$data=ALembagaModel::find($checkLembaga);
		if(!$data){
            return $this->response->setStatusCode("404")->setJSON(["message"=>"Lembaga Tidak Ditemukan"]);
        }
		if($checkJenisTopup == 1){
			$dataSimpan=LogTopupModel::select('call dev_dwh.log_topup_portal()',array($idTransaksi,$checkLembaga,$jumlahTopup,$jumlahTotal));
			 print_r(json_encode($dataSimpan));
		}elseif($checkJenisTopup == 2){
			echo "top up Web Service";
		}else{
			echo "Jenis Topup Tidak Valid";
		}
	}
	
	
	
}