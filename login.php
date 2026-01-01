<?php
ob_start();
require_once "pdo.php";
require_once "util.php";

$salt = 'XyZzy12*_';

if ( isset($_POST['email']) && isset($_POST['pass']) ) {
    if ( strlen($_POST['email']) < 1 || strlen($_POST['pass']) < 1 ) {
        $_SESSION['error'] = "Both fields must be filled out";
        header("Location: login.php");
        return;
    }

    $check = hash('md5', $salt.$_POST['pass']);
    $stmt = $pdo->prepare(
        "SELECT user_id, name FROM users
         WHERE email = :em AND password = :pw"
    );
    $stmt->execute(array(
        ':em' => $_POST['email'],
        ':pw' => $check
    ));
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ( $row !== false ) {
        $_SESSION['name'] = $row['name'];
        $_SESSION['user_id'] = $row['user_id'];
        header("Location: index.php");
        return;
    } else {
        $_SESSION['error'] = "Incorrect password";
        header("Location: login.php");
        return;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Your Name - Login</title>
<script>
function doValidate() {
    try {
        email = document.getElementById('email').value;
        pw = document.getElementById('pass').value;
        if (email == "" || pw == "") {
            alert("Both fields must be filled out");
            return false;
        }
        if ( email.indexOf('@') == -1 ) {
            alert("Email address must contain @");
            return false;
        }
        return true;
    } catch(e) {
        return false;
    }
}
</script>
</head>
<body>
<h1>Please Log In</h1>
<?php flashMessages(); ?>

<form method="post">
<p>Email: <input type="text" name="email" id="email"></p>
<p>Password: <input type="password" name="pass" id="pass"></p>
<p>
<input type="submit" onclick="return doValidate();" value="Log In">
<a href="index.php">Cancel</a>
</p>
</form>
</body>
</html>
