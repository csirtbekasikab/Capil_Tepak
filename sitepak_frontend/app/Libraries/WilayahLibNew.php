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
    protected $idLembaga;
    protected $kodeLembaga;
	protected $paramLembaga;
	protected $paramMetode;
    protected $auth=false;
    protected $value=["no_prop"=>[],"no_kab"=>[],'no_kec'=>[],'no_kel'=>[],"kode_lembaga"=>[],"id_dwh"=>[],"nama_metode"=>[]];
	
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
        if(isset($attributes["lembaga"])){
            $this->idLembaga=$attributes["lembaga"];
        }
		if(isset($attributes["lembaga2"])){
            $this->kodeLembaga=$attributes["lembaga2"];
        }
		if(isset($attributes["nama_metode"])){
            $this->paramMetode=$attributes["nama_metode"];
        }
        if(isset($attributes["auth"])){
            $this->auth=$attributes["auth"];
        }
        if(isset($attributes["val_prop"])){
            $this->value["no_prop"]=$attributes["val_prop"];
        }
        if(isset($attributes["val_kab"])){
            $this->value["no_kab"]=$attributes["val_kab"];
        }
		if(isset($attributes["val_kec"])){
            $this->value["no_kec"]=$attributes["val_kec"];
        }
		if(isset($attributes["val_kel"])){
            $this->value["no_kel"]=$attributes["val_kel"];
        }
        if(isset($attributes["val_lembaga"])){
            $this->value["lembaga"]=$attributes["val_lembaga"];
        }
		if(isset($attributes["val_lembaga2"])){
            $this->value["lembaga2"]=$attributes["val_lembaga2"];
        }
		if(isset($attributes["val_nama_metode"])){
            $this->value["nama_metode"]=$attributes["val_nama_metode"];
        }
        helper("form");
		$this->session=service("session");
    }
	
    public function showProv($name,$param=[]){
        $queryProp=SetupPropModel::orderBy("no_prop");
        $dataProp;
        $listProp=[];
        $default=["0"=>"== Pilih Provinsi =="];
        if(isset($param["default"])){
            $default["0"]=$param["default"];
            unset($param["default"]);   
        }
        if(!$this->auth){
            $listProp=$default;
            $dataProp=$queryProp->get();
        }else{
			if($this->session->get('group_level')>2){
				$dataProp=$queryProp->where("no_prop",$this->session->get('no_prov'))->get();
			}else{
				$listProp=$default;
				$dataProp=$queryProp->get();
			}
			//print_r($dataProp);
        }        
        foreach($dataProp as $prop){
            $listProp[$prop->no_prop]=$prop->no_prop." - ".$prop->nama_prop;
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
		if($this->idKab || $this->idLembaga){
            $param=["prov"=>$this->idProp];
            $map=[];
            if($this->idKab){
                $map[$this->idKab]="kab";
				$options.="data-url='".site_url("wilayah/getKab")."' data-component='dropdownWilayah' data-param='".\json_encode($param)."' data-map='".\json_encode($map)."'";
            }
            if($this->idLembaga){
                $map[$this->idLembaga]="lembaga";
				$options.="data-url='".site_url("wilayah/getLembaga")."' data-component='dropdownWilayah' data-param='".\json_encode($param)."' data-map='".\json_encode($map)."'";
            }
        }
        return \form_dropdown($name,$listProp,$value,$options);
    }
	
    public function showKab($name,$param=[]){
        $queryKab=SetupKabModel::orderBy("no_kab");
        $dataKab;
        $listKab=[];
        $default=["0"=>"== Pilih Kabupaten =="];
        if(isset($param["default"])){
            $default[0]=$param["default"];
            unset($param["default"]);    
        }
        $value=$this->value["no_kab"];        
        if(!$this->auth){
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
			}else{
				$listKab=$default;
				$dataKab=$queryKab->where("no_prop",$this->value["no_prop"])->get();
				foreach($dataKab as $kab){
					$listKab[$kab->no_kab]=$kab->no_kab." - ".$kab->nama_kab;
				}
			}
           
        }
        $options="id='".$this->idKab."' data-default='".json_encode($default)."' ";
        if(isset($param['class'])){
            $options.="class='".$param['class']."' ";
            unset($param["class"]);
        }
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }  
        if($this->idLembaga || $this->idKec){
            $param=["prov"=>$this->idProp,"kab"=>$this->idKab];
            $map=[];
            if($this->idLembaga){
                $map[$this->idLembaga]="lembaga";
				
				$options.="data-url='".site_url("wilayah/getLembaga")."' data-component='dropdownWilayah' data-field='fieldWilayah' data-param='".\json_encode($param)."' data-map='".\json_encode($map)."'";
            }
			 if($this->idKec){
                $map[$this->idKec]="kec";
				$options.="data-url='".site_url("wilayah/getKec")."' data-component='dropdownWilayah' data-param='".\json_encode($param)."' data-map='".\json_encode($map)."'";
            }
            
        }
        return \form_dropdown($name,$listKab,$value,$options);
    }
	
	public function showKec($name,$param=[]){
        $queryKec=SetupKecModel::orderBy("no_kec");
        $dataKec;
        $listKec=[];
        $default=["0"=>"== Pilih Kecamatan =="];
        if(isset($param["default"])){
            $default[0]=$param["default"];
            unset($param["default"]);    
        }
        $value=$this->value["no_kec"];        
        if(!$this->auth){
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
        }
        $options="id='".$this->idKec."' data-default='".json_encode($default)."' ";
        if(isset($param['class'])){
            $options.="class='".$param['class']."' ";
            unset($param["class"]);
        }
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }  
        if($this->idKel){
            $param=["prov"=>$this->idProp,"kab"=>$this->idKab,"kec"=>$this->idKec];
            $map=[];
            if($this->idKel){
                $map[$this->idKel]="kel";
            }
            $options.="data-url='".site_url("wilayah/getKel")."' data-component='dropdownWilayah' data-field='fieldWilayah' data-param='".\json_encode($param)."' data-map='".\json_encode($map)."'";
        }
        return \form_dropdown($name,$listKec,$value,$options);
    }
	
	public function showKel($name,$param=[]){
        $queryKel=SetupKelModel::orderBy("no_kel");
        $dataKel;
        $listKel=[];
        $default=["0"=>"== Pilih Kelurahan / Desa =="];
        if(isset($param["default"])){
            $default[0]=$param["default"];
            unset($param["default"]);    
        }
        $value=$this->value["no_kel"];        
        if(!$this->auth){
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
        }
        $options="id='".$this->idKel."' data-default='".json_encode($default)."' ";
        if(isset($param['class'])){
            $options.="class='".$param['class']."' ";
            unset($param["class"]);
        }
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }  
       
        return \form_dropdown($name,$listKel,$value,$options);
    }
	
	public function showLembaga($name,$param=[]){
        $queryLembaga=ALembagaModel::where("id_dwh","!=",NULL)->orderBy("nama_lembaga_pengguna");
		$dataLembaga;
		$listLembaga=[];
        $default=["0"=>"== Pilih Pengguna =="];
        if(isset($param["default"])){
            $default[0]=$param["default"];
            unset($param["default"]);    
        }
        $value=$this->value["kode_lembaga"];        
        if(!$this->auth){
            $listLembaga=$default;
            if(!\is_array($this->value["no_prop"])){
                $dataLembaga=$queryLembaga->where("no_prop",$this->value["no_prop"])->where("tipe",2)->get();
				foreach($dataLembaga as $lembaga){
					if($lembaga->no_prop==0&&$lembaga->no_kab==0){
						$wil = "";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
						$wil = "(".$lembaga->no_prop.") - ";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
						if($lembaga->no_kab<10){
							$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
						}elseif($lembaga->no_kab>=10){
							$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
						}
					}
					$listLembaga[$lembaga->kode_lembaga]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
				}
            }
			if(!\is_array($this->value["no_kab"])){
                $dataLembaga=$queryLembaga->where("no_prop",$this->value["no_prop"])->where("no_kab",$this->value["no_kab"])->where("tipe",3)->get();
				foreach($dataLembaga as $lembaga){
					if($lembaga->no_prop==0&&$lembaga->no_kab==0){
						$wil = "";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
						$wil = "(".$lembaga->no_prop.") - ";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
						if($lembaga->no_kab<10){
							$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
						}elseif($lembaga->no_kab>=10){
							$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
						}
					}
					$listLembaga[$lembaga->kode_lembaga]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
				}
            }
			if(is_array($this->value["no_prop"]) && is_array($this->value["no_kab"])){
				$dataLembaga=$queryLembaga->where("tipe","=",1)->get();
				foreach($dataLembaga as $lembaga){
					if($lembaga->no_prop==0&&$lembaga->no_kab==0){
						$wil = "";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
						$wil = "(".$lembaga->no_prop.") - ";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
						if($lembaga->no_kab<10){
							$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
						}elseif($lembaga->no_kab>=10){
							$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
						}
					}
					$listLembaga[$lembaga->kode_lembaga]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
				}
			}
        }else{
			if(in_array($this->session->get("group_level"),["2","4","6"])){
				$dataLembaga=$queryLembaga->where("id_dwh",$this->session->get("id_dwh"))->get();
			}elseif($this->session->get("group_level")>2){
				$listLembaga=$default;
				$dataLembaga=$queryLembaga->where("no_prop",$this->session->get("no_prov"))->where("tipe",2)->get();
			}elseif($this->session->get("group_level")>4){
				$listLembaga=$default;
				$dataLembaga=$queryLembaga->where("no_prop",$this->session->get("no_prov"))->where("no_kab",$this->session->get("no_kab"))->where("tipe",3)->get();
			}else{
				$listLembaga=$default;
				$dataLembaga=$queryLembaga->where("tipe","=",1)->get();
			}
            foreach($dataLembaga as $lembaga){
				if($lembaga->no_prop==0&&$lembaga->no_kab==0){
					$wil = "";
				}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
					$wil = "(".$lembaga->no_prop.") - ";
				}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
					if($lembaga->no_kab<10){
						$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
					}elseif($lembaga->no_kab>=10){
						$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
					}
				}
				$listLembaga[$lembaga->kode_lembaga]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
			}
        }
        $options="id='".$this->idLembaga."' data-default='".json_encode($default)."' ";
        if(isset($param['class'])){
            $options.="class='".$param['class']."' ";
            unset($param["class"]);
        }
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }
        return \form_dropdown($name,$listLembaga,$value,$options);
    }
	
	public function showLembagaWithIdDwhOk($name,$param=[]){
        $queryLembaga=ALembagaModel::where("id_dwh","!=",NULL)->orderBy("nama_lembaga_pengguna");
		$dataLembaga;
		$listLembaga=[];
        $default=["0"=>"== Pilih Pengguna =="];
        if(isset($param["default"])){
            $default[0]=$param["default"];
            unset($param["default"]);    
        }
        $value=$this->value["id_dwh"];        
        if(!$this->auth){
            $listLembaga=$default;
			if(!\is_array($this->value["no_prop"])){
                $dataLembaga=$queryLembaga->where("no_prop",$this->value["no_prop"])->where("tipe",2)->get();
				foreach($dataLembaga as $lembaga){
					if($lembaga->no_prop==0&&$lembaga->no_kab==0){
						$wil = "";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
						$wil = "(".$lembaga->no_prop.") - ";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
						if($lembaga->no_kab<10){
							$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
						}elseif($lembaga->no_kab>=10){
							$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
						}
					}
					$listLembaga[$lembaga->id_dwh]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
				}
            }
            if(!\is_array($this->value["no_kab"])){
                $dataLembaga=$queryLembaga->where("no_prop",$this->value["no_prop"])->where("no_kab",$this->value["no_kab"])->where("tipe",3)->get();
				foreach($dataLembaga as $lembaga){
					if($lembaga->no_prop==0&&$lembaga->no_kab==0){
						$wil = "";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
						$wil = "(".$lembaga->no_prop.") - ";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
						if($lembaga->no_kab<10){
							$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
						}elseif($lembaga->no_kab>=10){
							$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
						}
					}
					$listLembaga[$lembaga->id_dwh]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
				}
            }
			if(is_array($this->value["no_prop"]) && is_array($this->value["no_kab"])){
				$dataLembaga=$queryLembaga->where("tipe","=",1)->get();
				foreach($dataLembaga as $lembaga){
					if($lembaga->no_prop==0&&$lembaga->no_kab==0){
						$wil = "";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
						$wil = "(".$lembaga->no_prop.") - ";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
						if($lembaga->no_kab<10){
							$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
						}elseif($lembaga->no_kab>=10){
							$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
						}
					}
					$listLembaga[$lembaga->id_dwh]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
				}
			}
        }else{
			if(in_array($this->session->get("group_level"),["2","4","6"])){
				$dataLembaga=$queryLembaga->where("id_dwh",$this->session->get("id_dwh"))->get();
			}elseif($this->session->get("group_level")>4){
				$listLembaga=$default;
				$dataLembaga=$queryLembaga->where("no_prop",$this->session->get("no_prov"))->where("no_kab",$this->session->get("no_kab"))->where("tipe",3)->get();
			}elseif($this->session->get("group_level")>2){
				$listLembaga=$default;
				$dataLembaga=$queryLembaga->where("no_prop",$this->session->get("no_prov"))->where("tipe",2)->get();
			}else{
				$listLembaga=$default;
				$dataLembaga=$queryLembaga->get();
			}
            foreach($dataLembaga as $lembaga){
				if($lembaga->no_prop==0&&$lembaga->no_kab==0){
					$wil = "";
				}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
					$wil = "(".$lembaga->no_prop.") - ";
				}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
					if($lembaga->no_kab<10){
						$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
					}elseif($lembaga->no_kab>=10){
						$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
					}
				}
				$listLembaga[$lembaga->id_dwh]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
			}
        }
        $options="id='".$this->idLembaga."' data-default='".json_encode($default)."' ";
        if(isset($param['class'])){
            $options.="class='".$param['class']."' ";
            unset($param["class"]);
        }
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }
        return \form_dropdown($name,$listLembaga,$value,$options);
    }
	
	public function showLembagaWithKodeLembagaOk($name,$param=[]){
        $queryLembaga=ALembagaModel::where("id_dwh","!=",NULL)->orderBy("nama_lembaga_pengguna");
		$dataLembaga;
		$listLembagaComplete=[];
        $default=["0"=>"== Pilih Pengguna =="];
        if(isset($param["default"])){
            $default[0]=$param["default"];
            unset($param["default"]);    
        }
        $value=$this->value["kode_lembaga"];        
        if(!$this->auth){
            $listLembagaComplete=$default;
            if(is_array($this->value["no_prop"]) && is_array($this->value["no_kab"])){
				$dataLembaga=$queryLembaga->where("tipe","=",1)->get();
				foreach($dataLembaga as $lembaga){
					if($lembaga->no_prop==0&&$lembaga->no_kab==0){
						$wil = "";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
						$wil = "(".$lembaga->no_prop.") - ";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
						if($lembaga->no_kab<10){
							$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
						}elseif($lembaga->no_kab>=10){
							$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
						}
					}
					$listLembagaComplete[$lembaga->kode_lembaga]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
				}
			}
			if(!\is_array($this->value["no_prop"])){
                $dataLembaga=$queryLembaga->where("no_prop",$this->value["no_prop"])->where("tipe",2)->get();
				foreach($dataLembaga as $lembaga){
					if($lembaga->no_prop==0&&$lembaga->no_kab==0){
						$wil = "";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
						$wil = "(".$lembaga->no_prop.") - ";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
						if($lembaga->no_kab<10){
							$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
						}elseif($lembaga->no_kab>=10){
							$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
						}
					}
					$listLembagaComplete[$lembaga->kode_lembaga]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
				}
            }
			if(!\is_array($this->value["no_kab"])){
                $dataLembaga=$queryLembaga->where("no_prop",$this->value["no_prop"])->where("no_kab",$this->value["no_kab"])->where("tipe",3)->get();
				foreach($dataLembaga as $lembaga){
					if($lembaga->no_prop==0&&$lembaga->no_kab==0){
						$wil = "";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
						$wil = "(".$lembaga->no_prop.") - ";
					}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
						if($lembaga->no_kab<10){
							$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
						}elseif($lembaga->no_kab>=10){
							$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
						}
					}
					$listLembagaComplete[$lembaga->kode_lembaga]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
				}
            }
        }else{
			if(in_array($this->session->get("group_level"),["2","4","6"])){
				$dataLembaga=$queryLembaga->where("id_dwh",$this->session->get("id_dwh"))->get();
			}elseif($this->session->get("group_level")>4){
				$listLembagaComplete=$default;
				$dataLembaga=$queryLembaga->where("no_prop",$this->session->get("no_prov"))->where("no_kab",$this->session->get("no_kab"))->where("tipe",3)->get();
			}elseif($this->session->get("group_level")>2){
				$listLembagaComplete=$default;
				$dataLembaga=$queryLembaga->where("no_prop",$this->session->get("no_prov"))->where("tipe",2)->get();
			}else{
				$listLembagaComplete=$default;
				$dataLembaga=$queryLembaga->get();
			}
            foreach($dataLembaga as $lembaga){
				if($lembaga->no_prop==0&&$lembaga->no_kab==0){
					$wil = "";
				}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
					$wil = "(".$lembaga->no_prop.") - ";
				}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
					if($lembaga->no_kab<10){
						$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
					}elseif($lembaga->no_kab>=10){
						$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
					}
				}
				$listLembagaComplete[$lembaga->kode_lembaga]=$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna;
			}
        }
        $options="id='".$this->idLembaga."' data-default='".json_encode($default)."' ";
        if(isset($param['class'])){
            $options.="class='".$param['class']."' ";
            unset($param["class"]);
        }
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }
        return \form_dropdown($name,$listLembagaComplete,$value,$options);
    }
	
    public function getKab($prop){
        $queryKab=SetupKabModel::orderBy("no_kab")->where("no_prop",$prop);
        $dataKab=$queryKab->get();
        $listKab=[];
        foreach($dataKab as $kab){
            $listKab[]=[$kab->no_kab=>$kab->no_kab." - ".$kab->nama_kab];
        }
        return $listKab;
    }
	
	public function getKec($prop,$kab){
        $queryKec=SetupKecModel::orderBy("no_kec")->where("no_prop",$prop)->where("no_kab",$kab);
        $dataKec=$queryKec->get();
        $listKec=[];
        foreach($dataKec as $kec){
            $listKec[]=[$kec->no_kec=>$kec->no_kec." - ".$kec->nama_kec];
        }
        return $listKec;
    }
	
	public function getKel($prop,$kab,$kec){
        $queryKel=SetupKelModel::orderBy("no_kel")->where("no_prop",$prop)->where("no_kab",$kab)->where("no_kec",$kec);
        $dataKel=$queryKel->get();
        $listKel=[];
        foreach($dataKel as $kel){
            $listKel[]=[$kel->no_kel=>$kel->no_kel." - ".$kel->nama_kel];
        }
        return $listKel;
    }
	
	public function getLembaga($prop,$kab){
        $queryLembaga=ALembagaModel::where("id_dwh","not like","DISDUKCAPIL%")->orderBy("nama_lembaga_pengguna");
		if(in_array($this->session->get("group_level"),["2","4","6"])){
			$queryLembaga->where("id_dwh",$this->session->get("id_dwh"));
		}else{
			if($prop==0 && $kab==0){
				$queryLembaga->where("no_prop",0)->where("no_kab",0);
			}
			if($prop!=0 && $kab==0){
				$queryLembaga->where("no_prop",$prop)->where("no_kab",0);
				
			}
			if($prop!=0 && $kab!=0){
				$queryLembaga->where("no_prop",$prop)->where("no_kab",$kab);
			}
		}
		
        $dataLembaga=$queryLembaga->get();
        $listLembagaComplete=[];
        foreach($dataLembaga as $lembaga){
			if($lembaga->no_prop==0&&$lembaga->no_kab==0){
				$wil = "";
			}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
				$wil = "(".$lembaga->no_prop.") - ";
			}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
				if($lembaga->no_kab<10){
					$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
				}elseif($lembaga->no_kab>=10){
					$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
				}
			}
            $listLembagaComplete[]=[$lembaga->kode_lembaga=>$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna];
        }
        return $listLembagaComplete;
    }
	
	public function getLembagaComplete($prop,$kab){
        $queryLembaga=ALembagaModel::orderBy("nama_lembaga_pengguna");
		if(in_array($this->session->get("group_level"),["2","4","6"])){
			$queryLembaga->where("id_dwh",$this->session->get("id_dwh"));
		}else{
			if($prop==0 && $kab==0){
				$queryLembaga->where("no_prop",0)->where("no_kab",0);
			}
			if($prop!=0 && $kab==0){
				$queryLembaga->where("no_prop",$prop)->where("no_kab",0);
				
			}
			if($prop!=0 && $kab!=0){
				$queryLembaga->where("no_prop",$prop)->where("no_kab",$kab);
			}
		}
		
        $dataLembaga=$queryLembaga->get();
        $listLembaga=[];
        foreach($dataLembaga as $lembaga){
			if($lembaga->no_prop==0&&$lembaga->no_kab==0){
				$wil = "";
			}elseif($lembaga->no_prop>0&&$lembaga->no_kab==0){
				$wil = "(".$lembaga->no_prop.") - ";
			}elseif($lembaga->no_prop>0&&$lembaga->no_kab>0){
				if($lembaga->no_kab<10){
					$wil = "(".$lembaga->no_prop."0".$lembaga->no_kab.") - ";
				}elseif($lembaga->no_kab>=10){
					$wil = "(".$lembaga->no_prop.$lembaga->no_kab.") - ";
				}
			}
            $listLembaga[]=[$lembaga->kode_lembaga=>$wil.$lembaga->nama_dashboard." - ".$lembaga->nama_lembaga_pengguna];
        }
        return $listLembaga;
    }
	
	public function showLembagaId($name,$param=[]){
        $queryLembaga=ALembagaModel::where("id_dwh","!=",NULL)->orderBy("nama_lembaga_pengguna");
        $dataLembaga;
        $listLembaga=[];
        $default=["0"=>"== Pilih Lembaga Pengguna =="];
        if(isset($param["default"])){
            $default["0"]=$param["default"];
            unset($param["default"]);   
        }
        if(!$this->auth){
            $listLembaga=$default;
            $dataLembaga=$queryLembaga->get();
        }else{
            $dataLembaga=$queryLembaga->where("id_dwh",$this->session->get('id_dwh'))->get();
        }        
        foreach($dataLembaga as $idDwh){
            $listLembaga[$idDwh->id_dwh]=$idDwh->kode_lembaga." - ".$idDwh->nama_lembaga_pengguna;
        }
        $options="id='".$this->idLembaga."' ";
        if(isset($param["class"])){
            $options.="class='".$param["class"]."' ";
            unset($param["class"]);
        }
        $value=$this->value["id_dwh"];        
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }
        if($this->paramMetode){
            $param=["id_dwh"=>$this->idLembaga];
            $map=[];
            
            if($this->paramMetode){
                $map[$this->paramMetode]="nama_metode";
				$options.="data-url='".site_url("wilayah/getMetode")."' data-component='dropdownWilayah' data-param='".\json_encode($param)."' data-map='".\json_encode($map)."'";
            }
        }
        return \form_dropdown($name,$listLembaga,$value,$options);
    }
	
	public function showMetode($name,$param=[]){
        $queryMetode=MstMetodeLembagaModel::orderBy("nama_metode");
        $dataMetode;
        $listMetode=[];
        $default=["0"=>"== Pilih Metode =="];
        if(isset($param["default"])){
            $default[0]=$param["default"];
            unset($param["default"]);    
        }
        $value=$this->value["nama_metode"];        
        if(!$this->auth){
            $listMetode=$default;
            if(!\is_array($this->value["id_dwh"])){
                $dataMetode=$queryMetode->where("id_dwh",$this->value["id_dwh"])->get();
				foreach($dataMetode as $metode){
					$listMetode[$metode->nama_metode]=$metode->nama_metode;
				}
            }
        }else{
            $dataMetode=$queryMetode->where("id_dwh",$this->value["id_dwh"])->get();
            foreach($dataMetode as $metode){
                $listMetode[$metode->nama_metode]=$metode->nama_metode;
            }
        }
        $options="id='".$this->paramMetode."' data-default='".json_encode($default)."' ";
        if(isset($param['class'])){
            $options.="class='".$param['class']."' ";
            unset($param["class"]);
        }
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }  
       
        return \form_dropdown($name,$listMetode,$value,$options);
    }
	
	public function getMetode($idDwh){
        $queryKab=MstMetodeLembagaModel::orderBy("nama_metode")->where("id_dwh",$idDwh)->where("nama_metode","not like","CALL_PORTAL%");
        $dataKab=$queryKab->get();
		//print_r($dataKab);
        $listKab=[];
        foreach($dataKab as $kab){
            $listKab[]=[$kab->nama_metode=>$kab->nama_metode];
			
        }
        return $listKab;
    }
	
	public function showLembagaWithId($name,$param=[]){
        $queryLembaga=ALembagaModel::where("id_dwh","!=",NULL)->orderBy("nama_lembaga_pengguna");
		$dataLembaga;
		$listLembaga=[];
        $default=["0"=>"== Pilih Lembaga Pengguna =="];
        if(isset($param["default"])){
            $default[0]=$param["default"];
            unset($param["default"]);    
        }
        $value=$this->value["id_dwh"];        
        if(!$this->auth){
            $listLembaga=$default;
            if(!\is_array($this->value["no_prop"])){
                $dataLembaga=$queryLembaga->where("no_prop",$this->value["no_prop"])->where("tipe",2)->get();
				foreach($dataLembaga as $lembaga){
					$listLembaga[$lembaga->id_dwh]=$lembaga->kode_lembaga." - ".$lembaga->nama_lembaga_pengguna;
				}
            }
			if(!\is_array($this->value["no_kab"])){
                $dataLembaga=$queryLembaga->where("no_prop",$this->value["no_prop"])->where("no_kab",$this->value["no_kab"])->where("tipe",3)->get();
				foreach($dataLembaga as $lembaga){
					$listLembaga[$lembaga->id_dwh]=$lembaga->kode_lembaga." - ".$lembaga->nama_lembaga_pengguna;
				}
            }
			if(is_array($this->value["no_prop"]) && is_array($this->value["no_kab"])){
				$dataLembaga=$queryLembaga->where("tipe","=",1)->get();
				foreach($dataLembaga as $lembaga){
					$listLembaga[$lembaga->id_dwh]=$lembaga->kode_lembaga." - ".$lembaga->nama_lembaga_pengguna;
				}
			}
        }else{
			if(in_array($this->session->get("group_level"),["2","4","6"])){
				$dataLembaga=$queryLembaga->where("id_dwh",$this->session->get("id_dwh"))->get();
			}elseif($this->session->get("group_level")>2){
				$listLembaga=$default;
				$dataLembaga=$queryLembaga->where("no_prop",$this->value["no_prop"])->where("tipe",2)->get();
			}elseif($this->session->get("group_level")>4){
				$listLembaga=$default;
				$dataLembaga=$queryLembaga->where("no_prop",$this->value["no_prop"])->where("no_kab",$this->value["no_kab"])->where("tipe",3)->get();
			}else{
				$listLembaga=$default;
				$dataLembaga=$queryLembaga->where("tipe","=",1)->get();
			}
            foreach($dataLembaga as $lembaga){
				$listLembaga[$lembaga->id_dwh]=$lembaga->kode_lembaga." - ".$lembaga->nama_lembaga_pengguna;
			}
        }
        $options="id='".$this->kodeLembaga."' data-default='".json_encode($default)."' ";
        if(isset($param['class'])){
            $options.="class='".$param['class']."' ";
            unset($param["class"]);
        }
        foreach($param as $keyData=>$value){
            $options.="data-".$keyData."='".$value."' ";
        }
        return \form_dropdown($name,$listLembaga,$value,$options);
    }
	
}