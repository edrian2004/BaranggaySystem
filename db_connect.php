<?php
include_once("config.php");
class db_connect extends config
{
    public function connect()
    {
        try
        {
            return new PDO("mysql:host=$this->hostname;dbname=$this->database", $this->username, $this->password);
        }
        catch(PDOException $ex)
        {
            echo $ex->getMessage();
        }
    }
}
?>
