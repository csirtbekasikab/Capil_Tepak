<?
namespace App\Libraries;
class SessionMemcacheLib{
    protected $memcached;
    protected $keyPrefix="ci_session:";
    public function __construct($ipAddress){
        $configApp=config("App");
        $arrServer=explode(",",$configApp->sessionSavePath);
        $this->memcached=new \Memcache();
        foreach($arrServer as $server){
            $configServer=explode(":",$server);
            $host=$configServer[0];
            $port=$configServer[1];
            $weight=1;
            if(count($configServer)==3){
                $weight=$configServer[2];
            }
            $this->memcached->addServer($host,$port,false,$weight);
        }
        if($configApp->sessionMatchIP){            
            $this->keyPrefix.=$ipAddress.":";
        }
        

    }
    public function getMemcache(){
        return $this->memcached;
    }
    public function getKeyPrefix(){
        return $this->keyPrefix;
    }
}