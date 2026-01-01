<?php
require_once "pdo.php";
require_once "util.php";
checkLogin();

if ( isset($_POST['delete']) ) {
    $stmt = $pdo->prepare(
        "DELETE FROM Profile
         WHERE profile_id = :pid AND user_id = :uid"
    );
    $stmt->execute(array(
        ':pid' => $_POST['profile_id'],
        ':uid' => $_SESSION['user_id']
    ));

    $_SESSION['success'] = "Profile deleted";
    header("Location: index.php");
    return;
}

$stmt = $pdo->prepare(
    "SELECT first_name, last_name FROM Profile
     WHERE profile_id = :pid AND user_id = :uid"
);
$stmt->execute(array(
    ':pid' => $_GET['profile_id'],
    ':uid' => $_SESSION['user_id']
));
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ( $row === false ) {
    die("Access denied");
}
?>
<!DOCTYPE html>
<html>
<head><title>Your Name - Delete</title></head>
<body>
<h1>Confirm Delete</h1>
<p>
<?= htmlentities($row['first_name'].' '.$row['last_name']) ?>
</p>
<form method="post">
<input type="hidden" name="profile_id"
 value="<?= htmlentities($_GET['profile_id']) ?>">
<input type="submit" name="delete" value="Delete">
<a href="index.php">Cancel</a>
</form>
</body>
</html>
