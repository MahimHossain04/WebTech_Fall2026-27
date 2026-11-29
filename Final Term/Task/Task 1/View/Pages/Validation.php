<?php
include "../../Controller/ValidationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <title>PHP Form Validation Example</title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <h1>PHP Form Validation Example</h1>
        <p class="required-note"><span class="required">*</span> required field</p>

        <form method="post" action="">
            <label class="field-label" for="Name">Name</label>
            <input type="text" id="Name" name="Name">
            <span class="required">*</span>
            <span class="error"><?php echo $NameError; ?></span>
            <br><br>

            <label class="field-label" for="Email">E-mail</label>
            <input type="text" id="Email" name="Email">
            <span class="required">*</span>
            <span class="error"><?php echo $EmailError; ?></span>
            <br><br>

            <label class="field-label" for="Website">Website</label>
            <input type="text" id="Website" name="Website">
            <span class="error"><?php echo $WebsiteError; ?></span>
            <br><br>

            <label class="field-label" for="Comment">Comment</label>
            <textarea id="Comment" name="Comment"></textarea>
            <br><br>

            <span class="field-label">Gender</span>
            <label class="gender-option">
                <input type="radio" name="Gender" value="Female" <?php echo $GenderFemaleChecked; ?>>
                Female
            </label>
            <label class="gender-option">
                <input type="radio" name="Gender" value="Male" <?php echo $GenderMaleChecked; ?>>
                Male
            </label>
            <label class="gender-option">
                <input type="radio" name="Gender" value="Other" <?php echo $GenderOtherChecked; ?>>
                Other
            </label>
            <span class="required">*</span>
            <span class="error"><?php echo $GenderError; ?></span>
            <br><br>

            <input type="submit" id="submit" value="Submit">
        </form>
    </body>
</html>
