<?php
function validateName($Name)
{
    if ($Name == "") {
        return "Name is required";
    }
    if (!preg_match("/^[a-zA-Z ]*$/", $Name)) {
        return "Only letters and whitespace allowed";
    }
    return "";
}

function validateEmail($Email)
{
    if ($Email == "") {
        return "Email is required";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format";
    }
    return "";
}

function validateWebsite($Website)
{
    if ($Website == "") {
        return "";
    }
    if (!filter_var($Website, FILTER_VALIDATE_URL)) {
        return "Invalid URL";
    }
    return "";
}

function validateGender($Gender)
{
    if ($Gender == "") {
        return "Gender is required";
    }
    return "";
}

$Name = "";
$Email = "";
$Website = "";
$Comment = "";
$Gender = "";

$NameError = "";
$EmailError = "";
$WebsiteError = "";
$GenderError = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Name = trim($_POST["Name"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Website = trim($_POST["Website"] ?? "");
    $Comment = trim($_POST["Comment"] ?? "");
    $Gender = trim($_POST["Gender"] ?? "");

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $WebsiteError = validateWebsite($Website);
    $GenderError = validateGender($Gender);
}

$GenderFemaleChecked = $Gender === "Female" ? "checked" : "";
$GenderMaleChecked = $Gender === "Male" ? "checked" : "";
$GenderOtherChecked = $Gender === "Other" ? "checked" : "";
?>
