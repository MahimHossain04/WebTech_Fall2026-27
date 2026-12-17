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
        $stmt->bind_param("ssssssss",$firstName,$lastName,$username,$email,$phone,$gender,$area,$passwordHash);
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
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user["Password"])) {
            return [
                "ID" => $user["ID"],
                "FirstName" => $user["FirstName"],
                "LastName" => $user["LastName"],
                "Username" => $user["Username"],
            ];
        }

        return null;
    }

    public function getDashboardSummary()
    {
        $sql = "SELECT
                    COUNT(CASE WHEN request_type = 'complaint' AND status = 'open' THEN 1 END) AS open_complaints,
                    COUNT(CASE WHEN request_type = 'complaint' AND status = 'in_progress' THEN 1 END) AS in_progress,
                    COUNT(CASE WHEN request_type = 'complaint' AND status = 'resolved' THEN 1 END) AS resolved
                FROM support_requests";
        $result = $this->conn->query($sql);
        $summary = $result->fetch_assoc();
        $result->free();

        return $summary;
    }

    public function getComplaintRequests()
    {
        $sql = "SELECT id, student_name, title, details, status, updated_at
                FROM support_requests
                WHERE request_type = 'complaint'
                ORDER BY id ASC";
        $result = $this->conn->query($sql);
        if (!$result) {
            error_log("Unable to load complaint requests: " . $this->conn->error);
            return false;
        }

        $requests = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        return $requests;
    }

    public function updateComplaintStatus($requestId, $status)
    {
        $sql = "UPDATE support_requests
                SET status = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ? AND request_type = 'complaint'";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Unable to prepare complaint status update: " . $this->conn->error);
            return false;
        }

        $stmt->bind_param("si", $status, $requestId);
        $success = $stmt->execute();
        if (!$success) {
            error_log("Unable to update complaint status: " . $stmt->error);
        }
        $stmt->close();

        return $success;
    }

    public function createAccessRequest($submittedBy, $requestType, $staffIdentifier, $reason)
    {
        $sql = "INSERT INTO access_requests (submitted_by, request_type, staff_identifier, reason)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Unable to prepare access request insert: " . $this->conn->error);
            return false;
        }

        $stmt->bind_param("ssss", $submittedBy, $requestType, $staffIdentifier, $reason);
        $success = $stmt->execute();
        if (!$success) {
            error_log("Unable to create access request: " . $stmt->error);
        }
        $stmt->close();

        return $success;
    }

    public function getAccessRequests($submittedBy)
    {
        $sql = "SELECT request_type, staff_identifier, reason, status, submitted_at
                FROM access_requests
                WHERE submitted_by = ?
                ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Unable to prepare access request query: " . $this->conn->error);
            return false;
        }

        $stmt->bind_param("s", $submittedBy);
        if (!$stmt->execute()) {
            error_log("Unable to load access requests: " . $stmt->error);
            $stmt->close();
            return false;
        }

        $requests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $requests;
    }

    public function getRecentSupportRequests()
    {
        $sql = "SELECT request_type, title, status, updated_at
                FROM support_requests
                ORDER BY updated_at DESC, id DESC
                LIMIT 5";
        $result = $this->conn->query($sql);
        $requests = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        return $requests;
    }
}
?>
