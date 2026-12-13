<?php
class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "pabekothay";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("Database Connection failed" . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function userExist($username)
    {
        $sql = "SELECT ID FROM registration WHERE Username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();

        return $exist;
    }

    public function createUser($firstName, $lastName, $username, $email, $phone, $gender, $areas, $password)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $area = implode(", ", $areas);
        $sql = "INSERT INTO registration (FirstName, LastName, Username, Email, Phone, Gender, Area, Password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssssss",
            $firstName,
            $lastName,
            $username,
            $email,
            $phone,
            $gender,
            $area,
            $passwordHash
        );
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function loginUser($username, $password)
    {
        $sql = "SELECT ID, FirstName, LastName, Username, Password
                FROM registration WHERE Username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($id, $firstName, $lastName, $storedUsername, $passwordHash);

        $user = null;
        if ($stmt->fetch() && password_verify($password, $passwordHash)) {
            $user = [
                "ID" => $id,
                "FirstName" => $firstName,
                "LastName" => $lastName,
                "Username" => $storedUsername,
            ];
        }
        $stmt->close();

        return $user;
    }
}
?>
