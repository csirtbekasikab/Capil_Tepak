<?php
if (! function_exists('get_nama_url'))
{
	
	function get_nama_url(): string
	{
	
		$router=service('router');
		$controllerName=substr($router->controllerName(),17);
		$arrController=explode("\\",$controllerName);
		$arrPathController=[];
		for($i=0;$i<count($arrController);$i++){
			if($i<count($arrController)-1){
				$arrPathController[]=strtolower($arrController[$i]);
			}else{
				$arrPathController[]=lcfirst($arrController[$i]);
			}
		}
		$pathController=implode("/",$arrPathController);
		$namaUrl=$pathController."/".$router->methodName();
		//$namaUrl=\str_replace("\\","/",$namaUrl);
		//$namaUrl=strtolower($namaUrl);
		return (string) $namaUrl;
	}
}
if (! function_exists('get_nama_path'))
{
	
	function get_nama_path(): string
	{
        $router=service('router');
        $controllerName=substr($router->controllerName(),17);
		$namaPath=$controllerName."/".$router->methodName();
		$namaPath=\str_replace("\\","/",$namaPath);
        return (string) $namaPath;
	}
}
if (! function_exists('env'))
{
	
	function env($key,$default): string
	{
        $value = getenv($key);
		if($value===false){
			return value($default);
		}
		return $value;
	}
}
if (! function_exists('in_ip_cidr'))
{
	
	function in_ip_cidr($ip,$cidr): string
	{
        $hasil=false;
		$cidr = explode('/', $cidr);
  		$range1 = (ip2long($cidr[0])) & ((-1 << (32 - (int)$cidr[1])));
  		$range2 = (ip2long($range[0])) + pow(2, (32 - (int)$cidr[1])) - 1;
		$ipLong=ip2long($ip);
		if($range1<=$ipLong && $ipLong<=$range2){
			$hasil=true;
		}
		return $hasil;
	}
}