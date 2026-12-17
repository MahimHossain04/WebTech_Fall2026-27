<?php
session_start();

if (isset($_GET["logout"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: ../View/Page/Login_Staff.php");
    exit();
}

if (
    empty($_SESSION["staff_logged_in"]) ||
    !isset($_SESSION["staff_username"]) ||
    !is_string($_SESSION["staff_username"])
) {
    header("Location: Login_Staff.php");
    exit();
}

$ReportedPosts = [
    [
        "image" => "../images/biology-book.jpg",
        "imageAlt" => "Used Biology Book",
        "title" => "Used Biology Book",
        "category" => "Books",
        "reportedBy" => "Mahin",
        "reason" => "Misleading description",
    ],
    [
        "image" => "../images/calculator.jpg",
        "imageAlt" => "Scientific Calculator",
        "title" => "Scientific Calculator",
        "category" => "Electronics",
        "reportedBy" => "Fabiha",
        "reason" => "Wrong price",
    ],
    [
        "image" => "../images/study-desk.jpg",
        "imageAlt" => "Study Desk",
        "title" => "Study Desk",
        "category" => "Furniture",
        "reportedBy" => "Rikti",
        "reason" => "Post is no longer available",
    ],
];

$ReportedPostStatuses = ["Pending", "Reviewed", "Rejected"];
$ReportedPostActions = ["Review post", "Keep post", "Remove post"];

$ExchangeRequests = [
    [
        "image" => "../images/physics-notes.jpg",
        "imageAlt" => "Physics Notes",
        "title" => "Physics Notes",
        "type" => "Exchange",
        "requestedBy" => "Mahsan",
        "offer" => "Biology Notes",
        "date" => "Yesterday",
    ],
    [
        "image" => "../images/WirelessEarbuds.jpg",
        "imageAlt" => "Wireless Earbuds",
        "title" => "Wireless Earbuds",
        "type" => "Buy",
        "requestedBy" => "Nusrat",
        "offer" => "Tk 1,200",
        "date" => "Today",
    ],
    [
        "image" => "../images/Cycle Helmet.jpg",
        "imageAlt" => "Cycle Helmet",
        "title" => "Cycle Helmet",
        "type" => "Exchange",
        "requestedBy" => "Samin",
        "offer" => "Sports Bag",
        "date" => "2 days ago",
    ],
];

$ExchangeRequestStatuses = ["Pending", "Accepted", "Declined", "Completed"];
$ExchangeRequestActions = ["View request", "Contact student"];

function validateMarketplaceChoice($value, $allowedValues, $requiredMessage)
{
    if ($value == "") {
        return $requiredMessage;
    }
    if (!in_array($value, $allowedValues, true)) {
        return "Select a valid option";
    }
    return "";
}

$MarketplaceSelections = $_SESSION["marketplace_management"] ?? null;
if (!is_array($MarketplaceSelections)) {
    $_SESSION["marketplace_management"] = [];
    $MarketplaceSelections = $_SESSION["marketplace_management"];
}
if (!isset($MarketplaceSelections["reported_post"]) || !is_array($MarketplaceSelections["reported_post"])) {
    $MarketplaceSelections["reported_post"] = [];
}
if (!isset($MarketplaceSelections["exchange_request"]) || !is_array($MarketplaceSelections["exchange_request"])) {
    $MarketplaceSelections["exchange_request"] = [];
}
$_SESSION["marketplace_management"] = $MarketplaceSelections;
$MarketplaceFormErrors = [];
$MarketplaceMessage = $_SESSION["marketplace_management_message"] ?? "";
$MarketplaceMessageClass = "marketplaceMessage";
unset($_SESSION["marketplace_management_message"]);

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $RecordType = $_POST["record_type"] ?? "";
    $RecordId = filter_var($_POST["record_id"] ?? "", FILTER_VALIDATE_INT);
    $Command = $_POST["command"] ?? "";

    $RecordCounts = [
        "reported_post" => count($ReportedPosts),
        "exchange_request" => count($ExchangeRequests),
    ];

    if (
        !is_string($RecordType) ||
        !isset($RecordCounts[$RecordType]) ||
        $RecordId === false ||
        $RecordId < 1 ||
        $RecordId > $RecordCounts[$RecordType]
    ) {
        $MarketplaceMessage = "Invalid marketplace item.";
        $MarketplaceMessageClass = "marketplaceError";
    } elseif ($Command === "reset") {
        unset($_SESSION["marketplace_management"][$RecordType][$RecordId]);
        if (empty($_SESSION["marketplace_management"][$RecordType])) {
            unset($_SESSION["marketplace_management"][$RecordType]);
        }
        $_SESSION["marketplace_management_message"] = "Selections reset.";
        header("Location: Marketplace_Management_staff.php");
        exit();
    } elseif ($Command === "save") {
        $StatusOptions = $RecordType === "reported_post"
            ? $ReportedPostStatuses
            : $ExchangeRequestStatuses;
        $ActionOptions = $RecordType === "reported_post"
            ? $ReportedPostActions
            : $ExchangeRequestActions;
        $Status = $_POST["status"] ?? "";
        $Action = $_POST["action"] ?? "";
        $Status = is_string($Status) ? $Status : "";
        $Action = is_string($Action) ? $Action : "";

        $StatusError = validateMarketplaceChoice($Status, $StatusOptions, "Please select a status");
        $ActionError = validateMarketplaceChoice($Action, $ActionOptions, "Please select an action");
        $MarketplaceSelections[$RecordType][$RecordId] = [
            "status" => $Status,
            "action" => $Action,
        ];
        $MarketplaceFormErrors[$RecordType][$RecordId] = [
            "status" => $StatusError,
            "action" => $ActionError,
        ];

        if ($StatusError == "" && $ActionError == "") {
            $_SESSION["marketplace_management"][$RecordType][$RecordId] = [
                "status" => $Status,
                "action" => $Action,
            ];
            $_SESSION["marketplace_management_message"] = "Update saved for this session.";
            header("Location: Marketplace_Management_staff.php");
            exit();
        }
    } else {
        $MarketplaceMessage = "Invalid marketplace action.";
        $MarketplaceMessageClass = "marketplaceError";
    }
}
?>
