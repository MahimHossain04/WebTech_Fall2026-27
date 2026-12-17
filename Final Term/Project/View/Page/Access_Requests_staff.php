<?php require_once __DIR__ . "/../../Controller/AccessRequestsStaff_Controller.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Requests | PabeKothay</title>
    <link rel="stylesheet" href="../Design/style.css">
</head>
<body class="dashboardPage accessRequestsPage">
    <header class="topBar">
        <a class="brand" href="../../index.html">
            <img class="brandLogo" src="../icons/pabekothay_icon_only.svg" alt="">
            <p class="brandName">PabeKothay</p>
        </a>
        <p class="portalName">Customer Support Officer Portal</p>
    </header>

    <nav aria-label="Main navigation">
        <a href="../Page/Dashboard_staff.php">Dashboard</a>
        <a href="../Page/Marketplace_Management_staff.php">Marketplace Management</a>
        <a href="../Page/Complaints_Issues_staff.php">Complaints &amp; Issues</a>
        <a class="selected" href="../Page/Access_Requests_staff.php">Access Requests</a>
        <a class="logoutButton" href="../../Controller/AccessRequestsStaff_Controller.php?logout=1">Log out</a>
    </nav>

    <div>
        <h1>Access Requests</h1>
        <p>Request a staff account or permission change. An Admin must approve requests before they take effect.</p>
        <?php if ($AccessMessage != "") { ?>
            <p class="<?php echo $AccessMessageClass; ?>"><?php echo htmlspecialchars($AccessMessage, ENT_QUOTES, "UTF-8"); ?></p>
        <?php } ?>

        <section class="activityTable">
            <h2 id="requestHeading">Submit a request</h2>
            <form method="post" action="">
                <fieldset>
                    <legend>Request details</legend>
                    <div>
                        <label for="requestType">Request type</label><br>
                        <select id="requestType" name="request_type">
                            <option value="">Select a request</option>
                            <?php for ($index = 0; $index < count($AccessRequestTypes); $index++) {
                                $RequestTypeValue = array_keys($AccessRequestTypes)[$index];
                                ?>
                                <option value="<?php echo htmlspecialchars($RequestTypeValue, ENT_QUOTES, "UTF-8"); ?>" <?php echo $RequestType === $RequestTypeValue ? "selected" : ""; ?>><?php echo htmlspecialchars($AccessRequestTypes[$RequestTypeValue], ENT_QUOTES, "UTF-8"); ?></option>
                            <?php } ?>
                        </select>
                        <p class="fieldError"><?php echo htmlspecialchars($RequestErrors["type"], ENT_QUOTES, "UTF-8"); ?></p>
                    </div>
                    <div>
                        <label for="staffIdentifier">Staff name or work email</label><br>
                        <input type="text" id="staffIdentifier" name="staff_identifier" value="<?php echo htmlspecialchars($StaffIdentifier, ENT_QUOTES, "UTF-8"); ?>">
                        <p class="fieldError"><?php echo htmlspecialchars($RequestErrors["staff"], ENT_QUOTES, "UTF-8"); ?></p>
                    </div>
                    <div>
                        <label for="requestReason">Reason for request</label><br>
                        <textarea id="requestReason" name="reason" rows="4"><?php echo htmlspecialchars($RequestReason, ENT_QUOTES, "UTF-8"); ?></textarea>
                        <p class="fieldError"><?php echo htmlspecialchars($RequestErrors["reason"], ENT_QUOTES, "UTF-8"); ?></p>
                    </div>
                    <button type="submit" name="command" value="submit">Submit for Admin approval</button>
                    <button type="submit" class="resetButton" name="command" value="reset">Reset</button>
                </fieldset>
            </form>
        </section>

        <section class="activityTable">
            <h2 id="myRequestsHeading">My requests</h2>
            <table>
                <thead>
                    <tr>
                        <th scope="col">Request</th>
                        <th scope="col">Staff</th>
                        <th scope="col">Submitted</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($AccessRequests) == 0) { ?>
                        <tr>
                            <td colspan="4">No request submitted</td>
                        </tr>
                    <?php } else { ?>
                        <?php for ($index = 0; $index < count($AccessRequests); $index++) {
                            $Request = $AccessRequests[$index];
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($AccessRequestTypes[$Request["request_type"]] ?? "Access request", ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($Request["staff_identifier"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars(date("M j, Y", strtotime($Request["submitted_at"])), ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($Request["status"], ENT_QUOTES, "UTF-8"); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </div>

    <footer class="pageFooter">
        <p>&copy; 2026 PabeKothay. All rights reserved.</p>
        <p>Find what you need, share what you have.</p>
    </footer>
</body>
</html>
