<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

function validateStaffName($name)
{
    if ($name == "") {
        return "Name Is Required";
    }
    if (strlen($name) > 50) {
        return "Name Must be at most 50 characters";
    }
    return "";
}

function validateStaffUsername($username)
{
    if ($username == "") {
        return "Username Is Required";
    }
    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $username)) {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
    }
    return "";
}

function validateStaffPhone($phone)
{
    if ($phone == "") {
        return "Phone Is Required";
    }
    if (!preg_match('/^\+?[0-9\s()-]{10,20}$/', $phone)) {
        return "Enter a Valid Phone Number";
    }
    return "";
}

function validateStaffEmail($email)
{
    if ($email == "") {
        return "Email Is Required";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 50) {
        return "Enter a Valid Email Address (maximum 50 characters)";
    }
    return "";
}

function validateStaffGender($gender)
{
    if (!in_array($gender, ["female", "male", "other", "prefer-not-to-say"], true)) {
        return "Select a Gender";
    }
    return "";
}

function validateStaffSupportAreas($supportAreas)
{
    if (empty($supportAreas)) {
        return "Select at least one Support Area";
    }
    return "";
}

function validateStaffPassword($password)
{
    if ($password == "") {
        return "Password Is Required";
    }
    if (strlen($password) < 8) {
        return "Password Must be at least 8 characters";
    }
    return "";
}

function validateStaffConfirmPassword($password, $confirmPassword)
{
    if ($confirmPassword == "") {
        return "Confirm Your Password";
    }
    if ($password != $confirmPassword) {
        return "Passwords Do Not Match";
    }
    return "";
}

$FirstName = "";
$LastName = "";
$Username = "";
$WorkEmail = "";
$Phone = "";
$Gender = "";
$SupportAreas = [];
$Password = "";
$ConfirmPassword = "";

$FirstNameError = "";
$LastNameError = "";
$UsernameError = "";
$WorkEmailError = "";
$PhoneError = "";
$GenderError = "";
$SupportAreasError = "";
$PasswordError = "";
$ConfirmPasswordError = "";
$RegistrationError = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $FirstName = trim($_POST["first_name"] ?? "");
    $LastName = trim($_POST["last_name"] ?? "");
    $Username = trim($_POST["username"] ?? "");
    $WorkEmail = strtolower(trim($_POST["work_email"] ?? ""));
    $Phone = trim($_POST["phone"] ?? "");
    $Gender = $_POST["gender"] ?? "";
    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirm_password"] ?? "";

    $AllowedSupportAreas = [
        "customer-complaints",
        "listing-review",
        "delivery-support",
        "general-support",
    ];
    $PostedSupportAreas = $_POST["support_areas"] ?? [];
    if (is_array($PostedSupportAreas)) {
        foreach ($PostedSupportAreas as $area) {
            if (is_string($area) && in_array($area, $AllowedSupportAreas, true)) {
                $SupportAreas[] = $area;
            }
        }
    }

    $FirstNameError = validateStaffName($FirstName);
    $LastNameError = validateStaffName($LastName);
    $UsernameError = validateStaffUsername($Username);
    $WorkEmailError = validateStaffEmail($WorkEmail);
    $PhoneError = validateStaffPhone($Phone);
    $GenderError = validateStaffGender($Gender);
    $SupportAreasError = validateStaffSupportAreas($SupportAreas);
    $PasswordError = validateStaffPassword($Password);
    $ConfirmPasswordError = validateStaffConfirmPassword($Password, $ConfirmPassword);

    if (
        $FirstNameError == "" && $LastNameError == "" &&
        $UsernameError == "" && $WorkEmailError == "" &&
        $PhoneError == "" && $GenderError == "" &&
        $SupportAreasError == "" && $PasswordError == "" &&
        $ConfirmPasswordError == ""
    ) {
        try {
            $db = new Database();
            if ($db->userExist($Username)) {
                $UsernameError = "Username Already Exists";
            } elseif ($db->createUser(
                $FirstName,
                $LastName,
                $Username,
                $WorkEmail,
                $Phone,
                $Gender,
                $SupportAreas,
                $Password
            )) {
                $_SESSION["staff_registration_message"] = "Registration complete. You can now log in.";
                header("Location: Login_Staff.php");
                exit();
            } else {
                $RegistrationError = "Registration Failed";
            }
        } catch (mysqli_sql_exception $error) {
            error_log($error->getMessage());
            $RegistrationError = "Database error. Please try again.";
        }
    }
}
?>
