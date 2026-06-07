<?
$ipWhiteList=["192.168.105.5","192.168.105.12","192.168.109.25","172.16.158.5"];
if(isset($_SERVER["HTTP_X_FORWARDED_FOR"]) && $_SERVER["REMOTE_ADDR"]=="172.16.160.10"){
	if(!in_array($_SERVER["HTTP_X_FORWARDED_FOR"],$ipWhiteList)){
		http_response_code(404);
		include "../vendor/codeigniter4/framework/app/Views/errors/html/error_404.php";
		die();
	}
}elseif(!in_array($_SERVER["REMOTE_ADDR"],$ipWhiteList)){
	http_response_code(404);
	include "../vendor/codeigniter4/framework/app/Views/errors/html/error_404.php";
	die();
}
phpinfo()?>