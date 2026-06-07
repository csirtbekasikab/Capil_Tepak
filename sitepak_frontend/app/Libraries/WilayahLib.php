<?
namespace App\Libraries;
use App\Models\SetupPropModel;
use App\Models\SetupKabModel;
use App\Models\SetupKecModel;
use App\Models\SetupKelModel;
use App\Models\ALembagaModel;
use App\Models\ParameterLembagaModel;
use App\Models\MstMetodeLembagaModel;
class WilayahLib {
    protected $idProp;
    protected $idKab;
    protected $idKec;
    protected $idKel;
    protected $auth=false;
    protected $value=["no_prop"=>null,"no_kab"=>null,'no_kec'=>null,'no_kel'=>null];
	
    public function __construct(array $attributes = []){
        if(isset($attributes["prov"])){
            $this->idProp=$attributes["prov"];
        }
        if(isset($attributes["kab"])){
            $this->idKab=$attributes["kab"];
        }
        if(isset($attributes["kec"])){
            $this->idKec=$attributes["kec"];
        }
        if(isset($attributes["kel"])){
            $this->idKel=$attributes["kel"];
        }        	
		$this->session=service("session");
        $this->curl=service("curlrequest");
        $config=config("Config_app");
        $this->url=$config->url_api;
        if(isset($attributes["value"])){
            $this->value=$attributes["value"];
        }
    }
	
    public function showProv($name,$param=[]){
        $resCurl=$this->curl->get($this->url."/wilayah/getProp");
        $dataProp;
        if($resCurl->getStatusCode()!=200){
            $dataProp=["prop"=>[]];
        }else{
            $dataProp=\json_decode($resCurl->getBody(),true);
        }        
        $listProp=[];
        $default=["0"=>"== Pilih Provinsi =="];
        if(isset($param["default"])){
            $default["0"]=$param["default"];
            unset($param["default"]);   
        }
        /*if(!$this->auth){
            $listProp=$default;
            $dataProp=$queryProp->get();
        }else{
			if($this->session->get('group_level')>2){
				$dataProp=$queryProp->where("no_prop",$this->session->get('no_prov'))->get();
			}else{
				$listProp=$default;
				$dataProp=$queryProp->get();
			}			
        }*/
		$listProp=$default;
        foreach($dataProp["prop"] as $prop){
            foreach($prop as $noProp=>$namaProp){
                $listProp[$noProp]=$namaProp;
            }            
        }
        $options="id='".$this->idProp."' ";
        if(isset($param["class"])){
            $options.="class='".$param["class"]."' ";
            unset($param["class"]);
        }
        $value=$this->value["no_prop"];        
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }
        if($this->idKab){
            $param=["prov"=>$this->idProp];
            $map=[];
            if($this->idKab){
                $map[$this->idKab]="kab";
				$options.="data-url='".site_url("wilayah/getKab")."' data-component='dropdownWilayah' data-param='".\json_encode($param)."' data-map='".\json_encode($map)."'";
            }            
        }
        return \form_dropdown($name,$listProp,$value,$options);
    }
	
    public function showKab($name,$param=[]){
        //$queryKab=SetupKabModel::orderBy("no_kab");
        $dataKab;
        $listKab=[];
        $default=["0"=>"== Pilih Kabupaten/Kota =="];
        if(isset($param["default"])){
            $default[0]=$param["default"];
            unset($param["default"]);    
        }
        $value=$this->value["no_kab"];        
        /* if(!$this->auth){
            $listKab=$default;
            if(!\is_array($this->value["no_prop"])){
                $dataKab=$queryKab->where("no_prop",$this->value["no_prop"])->get();
				foreach($dataKab as $kab){
					$listKab[$kab->no_kab]=$kab->no_kab." - ".$kab->nama_kab;
				}
            }
        }else{
			if($this->session->get('group_level')>4){
				 $dataKab=$queryKab->where("no_prop",$this->session->get('no_prov'))->where("no_kab",$this->session->get('no_kab'))->get();
				foreach($dataKab as $kab){
					$listKab[$kab->no_kab]=$kab->no_kab." - ".$kab->nama_kab;
				}
			}elseif($this->session->get('group_level')>1){
				$listKab=$default;
				$dataKab=$queryKab->where("no_prop",$this->session->get('no_prov'))->get();
				foreach($dataKab as $kab){
					$listKab[$kab->no_kab]=$kab->no_kab." - ".$kab->nama_kab;
				}
			}else{*/
				$listKab=$default;
                if(!is_null($this->value["no_prop"])){
                    $body=["prov"=>$this->value["no_prop"]];
                    $option=["body"=>\json_encode($body)]; 
                    $resCurl=$this->curl->post($this->url."/wilayah/getKab",$option);
                    if($resCurl->getStatusCode()!=200){
                        $dataKab=["kab"=>[]];
                    }else{
                        $dataKab=\json_decode($resCurl->getBody(),true);
                    }
                    foreach($dataKab["kab"] as $kab){
                        foreach($kab as $noKab=>$namaKab){
                            $listKab[$noKab]=$namaKab;    
                        }
                    }
                }				
			/*}
           
        } */
        $options="id='".$this->idKab."' data-default='".json_encode($default)."' ";
        if(isset($param['class'])){
            $options.="class='".$param['class']."' ";
            unset($param["class"]);
        }
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }  
        if($this->idKec){
            $param=["prov"=>$this->idProp,"kab"=>$this->idKab];
            $map=[];
            if($this->idKec){
                $map[$this->idKec]="kec";
				$options.="data-url='".site_url("wilayah/getKec")."' data-component='dropdownWilayah' data-param='".\json_encode($param)."' data-map='".\json_encode($map)."'";
            }
            
        }
        return \form_dropdown($name,$listKab,$value,$options);
    }
	
	public function showKec($name,$param=[]){
        //$queryKec=SetupKecModel::orderBy("no_kec");
        $dataKec;
        $listKec=[];
        $default=["0"=>"== Pilih Kecamatan =="];
        if(isset($param["default"])){
            $default[0]=$param["default"];
            unset($param["default"]);    
        }
        $nilai=$this->value["no_kec"];        
        /* if(!$this->auth){
            $listKec=$default;
            if(!\is_array($this->value["no_prop"]) && !\is_array($this->value["no_kab"])){
                $dataKec=$queryKec->where("no_prop",$this->value["no_prop"])->where("no_kab",$this->value["no_kab"])->get();
				foreach($dataKec as $kec){
					$listKec[$kec->no_kec]=$kec->no_kec." - ".$kec->nama_kec;
				}
            }
        }else{
            $dataKec=$queryKec->where("no_prop",$this->session->get('no_prov'))->where("no_kab",$this->session->get('no_kab'))->where("no_kec",$this->session->get('no_kec'))->get();
            foreach($dataKec as $kec){
                $listKec[$kec->no_kec]=$kec->no_kec." - ".$kec->nama_kec;
            }
        } */
        $listKec=$default;
        if(!is_null($this->value["no_kab"])){
           
            $body=["prov"=>$this->value["no_prop"],
                "kab"=>$this->value["no_kab"]];
            $option=["body"=>\json_encode($body)];    
            $resCurl=$this->curl->post($this->url."/wilayah/getKec",$option);
            if($resCurl->getStatusCode()!=200){
                $dataKec=["kec"=>[]];
            }else{
                $dataKec=\json_decode($resCurl->getBody(),true);
                foreach($dataKec["kec"] as $kec){
                    foreach($kec as $noKec=>$namaKec){
                        $listKec[$noKec]=$namaKec;
                    }                    
                }
            }
        }
        $options="id='".$this->idKec."' data-default='".json_encode($default)."' ";
        if(isset($param['class'])){
            $options.="class='".$param['class']."' ";
            unset($param["class"]);
        }
        if(isset($param["url"])){
            $options.="data-url='".$param['url']."' ";
        }else{
            $options.="data-url='wilayah/getKel' ";
        }
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }  
        if($this->idKel){
            $param=[];
            if($this->idProp){
                $param["prov"]=$this->idProp;
            }
            if($this->idKab){
                $param["kab"]=$this->idKab;
            }
            if($this->idKec){
                $param["kec"]=$this->idKec;
            }                        
            $map=[];
            if($this->idKel){
                $map[$this->idKel]="kel";
            }            
            $options.="data-component='dropdownWilayah' data-field='fieldWilayah' data-param='".\json_encode($param)."' data-map='".\json_encode($map)."'";
        }
        return \form_dropdown($name,$listKec,$nilai,$options);
    }
	
	public function showKel($name,$param=[]){
        //$queryKel=SetupKelModel::orderBy("no_kel");
        $dataKel;
        $listKel=[];
        $default=["0"=>"== Pilih Kelurahan / Desa =="];
        if(isset($param["default"])){
            $default[0]=$param["default"];
            unset($param["default"]);    
        }
        $nilai=$this->value["no_kel"];        
        /* if(!$this->auth){
            $listKel=$default;
            if(!\is_array($this->value["no_prop"]) && !\is_array($this->value["no_kab"]) && !\is_array($this->value["no_kec"])){
                $dataKel=$queryKel->where("no_prop",$this->value["no_prop"])->where("no_kab",$this->value["no_kab"])->where("no_kec",$this->value["no_kec"])->get();
				foreach($dataKel as $kel){
					$listKel[$kel->no_kel]=$kel->no_kel." - ".$kel->nama_kel;
				}
            }
        }else{
            $dataKel=$queryKel->where("no_prop",$this->session->get('no_prov'))->where("no_kab",$abthis->session->get('no_prov'))->where("no_kec",$this->session->get('no_kec'))->get();
            foreach($dataKel as $kel){
                $listKel[$kel->no_kel]=$kel->no_kel." - ".$kel->nama_kel;
            }
        } */
        $listKel=$default;
        if(!is_null($this->value["no_kec"])){
            $body=["prov"=>$this->value["no_prop"],
                "kab"=>$this->value["no_kab"],
                "kec"=>$this->value["no_kec"]
            ];
            $option=["body"=>\json_encode($body)];    
            $resCurl=$this->curl->post($this->url."/wilayah/getKel",$option);
            if($resCurl->getStatusCode()!=200){
                $dataKec=["kec"=>[]];
            }else{
                $dataKec=\json_decode($resCurl->getBody(),true);
                foreach($dataKec["kel"] as $kec){
                    foreach($kec as $noKel=>$namaKel){
                        $listKel[$noKel]=$namaKel;
                    }                    
                }
            }
        }
        $options="id='".$this->idKel."' data-default='".json_encode($default)."' ";
        if(isset($param['class'])){
            $options.="class='".$param['class']."' ";
            unset($param["class"]);
        }
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }  
       
        return \form_dropdown($name,$listKel,$nilai,$options);
    }	
	
    public function getKab($prop){
        $body=["prov"=>$prop];
        $option=["body"=>\json_encode($body)]; 
        $resCurl=$this->curl->post($this->url."/wilayah/getKab",$option);
        if($resCurl->getStatusCode()!=200){
            $dataKab=["kab"=>[]];
        }else{
            $dataKab=\json_decode($resCurl->getBody(),true);
        }
        $listKab=$dataKab["kab"];        
        return $listKab;
    }
	
	public function getKec($prop,$kab){
        $body=["prov"=>$prop,
            "kab"=>$kab
        ];
        $option=["body"=>\json_encode($body)]; 
        $resCurl=$this->curl->post($this->url."/wilayah/getKec",$option);
        if($resCurl->getStatusCode()!=200){
            $dataKab=["kec"=>[]];
        }else{
            $dataKab=\json_decode($resCurl->getBody(),true);
        }
        $listKec=$dataKab["kec"];        
        return $listKec;
    }
	
	public function getKel($prop,$kab,$kec){
        $body=["prov"=>$prop,
            "kab"=>$kab,
            "kec"=>$kec
        ];
        $option=["body"=>\json_encode($body)]; 
        $resCurl=$this->curl->post($this->url."/wilayah/getKel",$option);
        if($resCurl->getStatusCode()!=200){
            $dataKab=["kel"=>[]];
        }else{
            $dataKab=\json_decode($resCurl->getBody(),true);
        }
        $listKel=$dataKab["kel"];
        return $listKel;
    }	
}