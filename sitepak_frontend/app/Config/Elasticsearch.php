<?php
namespace Config;
use Basemkhirat\Elasticsearch\Connection;
use CodeIgniter\Config\BaseConfig;
/**
 * 
 */

class Elasticsearch extends BaseConfig
{
	public $connection;
	function __construct(){
		$configPath=config("Paths");
		$this->connection=[
			'servers' => [
				[
					"host" => '172.16.3.199',
					"port" => 9200,
					'user' => '',
					'pass' => '',
					'scheme' => 'http',
				],
			],
			'logging' => [
				'enabled'   => false,
				'level'     => "error",
				'location'  => $configPath->writableDirectory."/logs/es-".date("Y-m-d").".log"
			], 
		];
	} 
}