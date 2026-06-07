<?php
namespace App\Services;
use Basemkhirat\Elasticsearch\Connection;
/**
 * 
 */
class ElasticsearchService
{
	public $query;
	public $connection;
	function __construct(){
        $configEs=config("Elasticsearch");

		$this->connection=$configEs->connection;
		$this->query = Connection::create($this->connection);
	}
	function newQuery(){
		return Connection::create($this->connection);
	} 
}