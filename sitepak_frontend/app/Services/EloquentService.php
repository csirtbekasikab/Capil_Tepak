<?php
namespace App\Services;
use Illuminate\Database\Capsule\Manager as Capsule;
use Yajra\Oci8\Connectors\OracleConnector;
use Yajra\Oci8\Oci8Connection;
//use App\Models\Observer\UserObserver;
//use App\Models\Observer\ActivityObserver;
use Illuminate\Events\Dispatcher;
/**
 * 
 */
class EloquentService
{  
    function __construct(){

        $capsule = new Capsule;
        $db_config = config('Database');
        // // DBDriver
        $manager = $capsule->getDatabaseManager();
        $manager->extend('oracle', function($config){
            $connector = new OracleConnector();
            $connection = $connector->connect($config);
            $db = new Oci8Connection($connection, $config["database"], $config["prefix"]);
            $sessionVars = [
                'NLS_TIME_FORMAT'         => 'HH24:MI:SS',
                'NLS_DATE_FORMAT'         => 'YYYY-MM-DD HH24:MI:SS',
                'NLS_TIMESTAMP_FORMAT'    => 'YYYY-MM-DD HH24:MI:SS',
                'NLS_TIMESTAMP_TZ_FORMAT' => 'YYYY-MM-DD HH24:MI:SS TZH:TZM',
                'NLS_NUMERIC_CHARACTERS'  => '.,',
            ];

            // Like Postgres, Oracle allows the concept of "schema"
            if (isset($config['schema'])){
                $sessionVars['CURRENT_SCHEMA'] = $config['schema'];
            }
            $db->setSessionVars($sessionVars);
            return $db;
        });
        $capsule->addConnection([
            'driver'    => $db_config->default['DBDriver'],
            'host'      => $db_config->default['hostname'],
			'port'     =>  $db_config->default['port'],
            'database'  => $db_config->default['database'],
            'service_name'=> $db_config->default['database'],
            'username'  => $db_config->default['username'],
            'password'  => $db_config->default['password'],
            'charset'   =>  $db_config->default['charset'],
            'collation' => $db_config->default['DBCollat'],
            'prefix'    => $db_config->default['DBPrefix'],
            'tns'       =>  $db_config->default['DSN']
        ]);       
        $capsule->setAsGlobal();
        $capsule->bootEloquent();        
        //$capsule->setEventDispatcher(new Dispatcher());
    }
}    