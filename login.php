<?php
ob_start();
require_once "pdo.php";
require_once "util.php";

$salt = 'XyZzy12*_';

if (isset($_POST['email']) && isset($_POST['pass'])) {
    if (strlen($_POST['email']) < 1 || strlen($_POST['pass']) < 1) {
        $_SESSION['error'] = "Both fields must be filled out";
        header("Location: login.php");
        return;
    }

    $check = hash('md5', $salt . $_POST['pass']);
    $stmt = $pdo->prepare(
        "SELECT user_id, name FROM users
         WHERE email = :em AND password = :pw"
    );
    $stmt->execute(array(
        ':em' => $_POST['email'],
        ':pw' => $check
    ));
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row !== false) {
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
<?php require_once "head.php"; ?>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4 mt-5">
                    <h1 class="text-center mb-4">Login</h1>
                    <?php flashMessages(); ?>
                    <form method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="text" name="email" id="email" class="form-control"
                                placeholder="email@example.com">
                        </div>
                        <div class="mb-3">
                            <label for="pass" class="form-label">Password</label>
                            <input type="password" name="pass" id="pass" class="form-control">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" onclick="return doValidate();" class="btn btn-primary">Log In</button>
                            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <p>Don't have an account? <a href="register.php">Register here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function doValidate() {
            try {
                email = document.getElementById('email').value;
                pw = document.getElementById('pass').value;
                if (email == "" || pw == "") {
                    alert("Both fields must be filled out");
                    return false;
                }
                if (email.indexOf('@') == -1) {
                    alert("Email address must contain @");
                    return false;
                }
                return true;
            } catch (e) {
                return false;
            }
        }
    </script>
</body>

</html>