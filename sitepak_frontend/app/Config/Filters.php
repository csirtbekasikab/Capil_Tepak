<?php namespace Config;

use CodeIgniter\Config\BaseConfig;

class Filters extends BaseConfig
{
	// Makes reading things below nicer,
	// and simpler to change out script that's used.
	public $aliases = [
		'csrf'     => \CodeIgniter\Filters\CSRF::class,
		'toolbar'  => \CodeIgniter\Filters\DebugToolbar::class,
		'honeypot' => \CodeIgniter\Filters\Honeypot::class,
		'login'		=> \App\Filters\LoginFilter::class,
		'ajax'		=> \App\Filters\AjaxFilter::class,
		'not_login'	=> \App\Filters\NotLoginFilter::class
	];

	// Always applied before every request
	public $globals = [
		'before' => [
			'login' => ['except' => ["/","home/index","home/login","home/showCaptcha","API/*","home/daftar","home/lupa_password","wilayah/*","home/simpanDaftar","home/renew_password","home/lapor","home/aktivasi","home/kedatangan","home/simpanKedatangan","home/aktivasi_kedatangan","home/pantau_kedatangan","home/list_pantau_kedatangan"]],
			'ajax'	=> ['except' =>["/","home/main","home/showCaptcha","home/showCaptchaTrans","Foto/*","cetak/*","BiodataWNI/WebService/*","API/*","home/renew_password","home/lapor","Beranda/Personal/simpanKk","Beranda/Personal/saveProfil","Beranda/Personal/saveFotoProfil","home/pantau_kedatangan","home/list_pantau_kedatangan"]]				
			//'honeypot'
			// 'csrf',
		],
		'after'  => [
			//'login' => ['except' => ["/","home/login","home/showCaptcha","BiodataWNI/WebService/*","API/*","home/kedatangan","home/list_pantau_kedatangan","home/pantau_kedatangan"]]
			//'honeypot'
		],
	];

	// Works on all of a particular HTTP method
	// (GET, POST, etc) as BEFORE filters only
	//     like: 'post' => ['CSRF', 'throttle'],
	public $methods = [];

	// List filter aliases and any before/after uri patterns
	// that they should run on, like:
	//    'isLoggedIn' => ['before' => ['account/*', 'profiles/*']],
	public $filters = [
		"not_login"	=> ['before'=>["/","home/index","home/login","API/*","home/daftar","home/lupa_password","home/renew_password","home/lapor","home/kedatangan","home/list_pantau_kedatangan","home/pantau_kedatangan"]]
	];
}
