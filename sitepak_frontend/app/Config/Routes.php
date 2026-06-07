<?php namespace Config;
use App\Models\LogPentesModel;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php'))
{
	require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override(function(){
	$request = \Config\Services::request();
	$uri=$request->getUri();
	$absolutePath=$uri->getScheme()."://";
	if(!empty($uri->getUserInfo())){
		$absolutePath.=	$uri->getUserInfo()."@";
	}
	$absolutePath.=$uri->getHost();
	if(!empty($uri->getPort())){
		$absolutePath.=":".$uri->getPort();
	}
	$absolutePath.="/".$uri->getPath();
	$ip=$request->getIPAddress();
	$query=$uri->getQuery();
	if(!empty($query)){
		$query=\substr($query,0,200);
	}
	$body=$request->getBody();
	if(!empty($body)){
		$body=\substr($body,0,1000);
	}
	$method=$request->getMethod();
	\Config\Services::eloquent();
	$log=new LogPentesModel();
	$log->fill(['path'=>$absolutePath,
		'ip_address'=>$ip,
		'query_param'=>$query,
		'body_request'=>$body,
		'method'=>$method,
		'tipe'=>2]);
	$log->save();
	return view("404",["host"=>$uri->getHost(),"port"=>$uri->getPort()]);
});
$routes->setAutoRoute(true);

/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');

/**
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php'))
{
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
