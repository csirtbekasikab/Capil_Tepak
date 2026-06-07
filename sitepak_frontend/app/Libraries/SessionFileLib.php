<?
namespace App\Libraries;
class SessionFileLib{
    protected $filePath;
    public function __construct(){
        $configApp=config("App");
        $this->filePath=$configApp->sessionSavePath."/".$configApp->sessionCookieName;
    }
    public function getFilePath(){
        return $this->filePath;
    }    
}