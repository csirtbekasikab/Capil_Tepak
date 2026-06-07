<?
namespace App\Libraries;
class SessionMemcachedLib{
    protected $memcached;
    protected $keyPrefix="ci_session:";
    public function __construct($ipAddress){
        $configApp=config("App");
        $arrServer=explode(",",$configApp->sessionSavePath);
        $this->memcached=new \Memcached();
        foreach($arrServer as $server){
            $configServer=explode(":",$server);
            $host=$configServer[0];
            $port=$configServer[1];
            $weight=0;
            if(count($configServer)==3){
                $weight=$configServer[2];
            }
            $this->memcached->addServer($host,$port,$weight);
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