<?php
session_start();
include_once("../db_connect.php");

class resident extends db_connect
{
    private $conn;
    private $tableName = "resident";

    public $resident_id;
    public $fname;
    public $lname;
    public $age;
    public $password;
    public $address;
    public $contact_number;
    public $status;

    public function __construct()
    {
        $db_connect = new db_connect();
        $this->conn = $db_connect->connect();
    }

    public function save()
    {
        try {
            $this->status = $this->status ?: 'active';

            $sql = "INSERT INTO {$this->tableName} (fname, lname, age, password, address, contact_number, status) 
                    VALUES (:fname, :lname, :age, :password, :address, :contact_number, :status)";
            $data = [
                ":fname" => $this->fname,
                ":lname" => $this->lname,
                ":age" => $this->age,
                ":password" => $this->password,
                ":address" => $this->address,
                ":contact_number" => $this->contact_number,
                ":status" => $this->status
            ];

            $prep = $this->conn->prepare($sql);
            $prep->execute($data);

        } catch (PDOException $ex) {
            error_log($ex->getMessage());
        }
    }

    public function contactNumberExists($contact_number)
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE contact_number = :contact_number";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":contact_number" => $contact_number]);
        return $stmt->rowCount() > 0;
    }
}

// Form handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $contacts = new resident();

    $contacts->fname = $_POST["fname"];
    $contacts->lname = $_POST["lname"];
    $contacts->age = $_POST["age"];
    $contacts->password = $_POST["password"];
    $contacts->address = $_POST["address"];
    $contacts->contact_number = $_POST["contact_number"];
    $contacts->status = 'active';

    if ($contacts->contactNumberExists($contacts->contact_number)) {
        $_SESSION["message"] = "<h5 class='text-danger'>Contact number already exists!</h5>";
    } elseif ($contacts->age < 16) {
        $_SESSION["message"] = "<h5 class='text-danger'>You must be at least 16 years old to register.</h5>";
    } else {
        $contacts->save();
        $_SESSION["message"] = "<h5 class='text-success'>Account created successfully!</h5>";
    }

    header("Location: ../register.php");
    exit();
}
?>
