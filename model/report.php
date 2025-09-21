<?php
include_once("../db_connect.php");

class Complaints extends db_connect
{
    private $conn;
    private $tableName = "complaint";

    public $complaint_id;
    public $resident_id;
    public $complaint_type;
    public $details;
    public $date_filed;

    public function __construct()
    {
        $db_connect = new db_connect();
        $this->conn = $db_connect->connect();
    }

    public function save()
    {
        try {
            $sql = "INSERT INTO {$this->tableName} (resident_id, complaint_type, details, date_filed) 
                    VALUES (:resident_id, :complaint_type, :details, :date_filed)";
            
            $data = [
                ":resident_id" => $this->resident_id,
                ":complaint_type" => $this->complaint_type,
                ":details" => $this->details,
                ":date_filed" => $this->date_filed
            ];

            $prep = $this->conn->prepare($sql);
            $prep->execute($data);
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            echo "An error occurred while submitting the complaint.";
        }
    }
}

error_reporting(0);
$complaint = new Complaints();

$complaint->resident_id = $_POST["resident_id"] ?? null;
$complaint->complaint_type = $_POST["complaint_type"] ?? null;
$complaint->details = $_POST["details"] ?? null;
$complaint->date_filed = date("d/m/Y"); // Automatically sets current date

$complaint->save();


header("Location: ../complaint.php");
