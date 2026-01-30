<?php
session_start();
ob_start();

require_once "pdo.php";
require_once "util.php";

if (isset($_POST['cancel'])) {
    header("Location: index.php");
    die();
}

$salt = 'XyZzy12*_';

if (count($_POST) > 0) {
    if (!isset($_POST['name']) || !isset($_POST['email']) || !isset($_POST['password'])) {
        $_SESSION['error'] = "Missing form data";
        header("Location: register.php");
        die();
    }

    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    if (strlen($name) < 1 || strlen($email) < 1 || strlen($pass) < 1) {
        $_SESSION['error'] = "All fields are required";
        header("Location: register.php");
        die();
    }

    if (strpos($email, '@') === false) {
        $_SESSION['error'] = "Email address must contain @";
        header("Location: register.php");
        die();
    }

    $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = :em');
    $stmt->execute(array(':em' => $email));
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row !== false) {
        $_SESSION['error'] = "Email already registered";
        header("Location: register.php");
        die();
    }

    $hash = hash('md5', $salt . $pass);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (:nm, :em, :pw)');
    $stmt->execute(array(
        ':nm' => $name,
        ':em' => $email,
        ':pw' => $hash
    ));

    $_SESSION['success'] = "Account created for " . htmlentities($name) . ". Please log in.";
    header("Location: login.php");
    die();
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
                    <h1 class="text-center mb-4">Create Account</h1>
                    <?php flashMessages(); ?>
                    <form method="POST" action="register.php">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="John Doe"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control"
                                placeholder="email@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Register</button>
                            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <p>Already have an account? <a href="login.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>