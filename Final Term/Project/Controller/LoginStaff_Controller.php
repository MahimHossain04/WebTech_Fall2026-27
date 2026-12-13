<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

$Username = "";
$UsernameError = "";
$PasswordError = "";
$LoginError = "";
$LoginMessage = $_SESSION["staff_registration_message"] ?? "";
unset($_SESSION["staff_registration_message"]);
$RememberUsername = isset($_COOKIE["remember_staff_username"])
    && is_string($_COOKIE["remember_staff_username"]);

if ($RememberUsername) {
    $Username = $_COOKIE["remember_staff_username"];
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Username = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $RememberUsername = isset($_POST["remember"]);

    if ($Username == "") {
        $UsernameError = "Username Is Required";
    }
    if ($Password == "") {
        $PasswordError = "Password Is Required";
    }

    if ($UsernameError == "" && $PasswordError == "") {
        $db = new Database();
        $Staff = $db->loginUser($Username, $Password);

        if ($Staff) {
            session_regenerate_id(true);
            unset($_SESSION["staff_accounts"]);
            $_SESSION["staff_logged_in"] = true;
            $_SESSION["staff_id"] = $Staff["ID"];
            $_SESSION["staff_username"] = $Staff["Username"];

            $cookieOptions = [
                "expires" => $RememberUsername ? time() + (86400 * 3) : time() - 3600,
                "path" => "/",
                "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                "httponly" => true,
                "samesite" => "Lax",
            ];
            setcookie(
                "remember_staff_username",
                $RememberUsername ? $Username : "",
                $cookieOptions
            );

            header("Location: Dashboard_staff.html");
            exit();
        }

        $LoginError = "Username or password is incorrect.";
    }
}
?>
