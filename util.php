<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


function flashMessages()
{
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">' . htmlentities($_SESSION['error']) . "</div>\n";
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success">' . htmlentities($_SESSION['success']) . "</div>\n";
        unset($_SESSION['success']);
    }
}

function checkLogin()
{
    if (!isset($_SESSION['user_id'])) {
        die("ACCESS DENIED");
    }
}
function validatePos()
{
    for ($i = 1; $i <= 9; $i++) {
        if (!isset($_POST['year' . $i]))
            continue;
        if (!isset($_POST['desc' . $i]))
            continue;

        $year = $_POST['year' . $i];
        $desc = $_POST['desc' . $i];

        if (strlen($year) === 0 || strlen($desc) === 0) {
            return 'All fields are required for position';
        }

        if (!is_numeric($year)) {
            return 'Position year must be numeric';
        }
    }
    return true;
}

function validateEdu()
{
    for ($i = 1; $i <= 9; $i++) {
        if (!isset($_POST['edu_year' . $i]))
            continue;
        if (!isset($_POST['edu_school' . $i]))
            continue;

        $year = $_POST['edu_year' . $i];
        $school = $_POST['edu_school' . $i];

        if (strlen($year) === 0 || strlen($school) === 0) {
            return 'All fields are required for education';
        }

        if (!is_numeric($year)) {
            return 'Education year must be numeric';
        }
    }
    return true;
}
