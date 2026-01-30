<?php
session_start();
ob_start();

require_once "pdo.php";
require_once "util.php";

$salt = 'XyZzy12*_';

if (count($_POST) > 0) {
    if (isset($_POST['email']) && isset($_POST['pass'])) {
        if (strlen($_POST['email']) < 1 || strlen($_POST['pass']) < 1) {
            $_SESSION['error'] = "Both fields must be filled out";
            header("Location: login.php");
            die();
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
            $_SESSION['success'] = "Login successful. Welcome, " . $row['name'] . "!";
            header("Location: index.php");
            die();
        } else {
            $_SESSION['error'] = "Incorrect email or password";
            header("Location: login.php");
            die();
        }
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
                            <input type="email" name="email" id="email" class="form-control"
                                placeholder="email@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="pass" class="form-label">Password</label>
                            <input type="password" name="pass" id="pass" class="form-control" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Log In</button>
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
</body>

</html>