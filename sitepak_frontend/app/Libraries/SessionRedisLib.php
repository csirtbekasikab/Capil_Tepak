<?
namespace App\Libraries;
class SessionRedisLib{
    protected $redis;
    protected $keyPrefix="ci_session:";
    protected $savePath=[];
    public function __construct($ipAddress){
        $configApp=config("App");
        $server=$configApp->sessionSavePath;
        if (preg_match('#(?:tcp://)?([^:?]+)(?:\:(\d+))?(\?.+)?#', $server, $matches))
		{
			if (! isset($matches[3]))
			{
				$matches[3] = '';
			} // Just to avoid undefined index notices below

			$this->savePath = [
				'host'     => $matches[1],
				'port'     => empty($matches[2]) ? null : $matches[2],
				'password' => preg_match('#auth=([^\s&]+)#', $matches[3], $match) ? $match[1] : null,
				'database' => preg_match('#database=(\d+)#', $matches[3], $match) ? (int) $match[1] : null,
				'timeout'  => preg_match('#timeout=(\d+\.\d+)#', $matches[3], $match) ? (float) $match[1] : null,
			];

			preg_match('#prefix=([^\s&]+)#', $matches[3], $match) && $this->keyPrefix = $match[1];
		}
        $this->redis=new \Redis();
        $this->redis->connect($this->savePath['host'], $this->savePath['port'], $this->savePath['timeout']);
        if(isset($this->savePath['password'])){
            $this->redis->auth($this->savePath['password']);
        }
        if($configApp->sessionMatchIP){            
            $this->keyPrefix.=$ipAddress.":";
        }
        

    }
    public function getRedis(){
        return $this->redis;
    }
    public function getKeyPrefix(){
        return $this->keyPrefix;
    }
}