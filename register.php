<?php
require_once "pdo.php";
require_once "util.php";

if (isset($_POST['cancel'])) {
    header("Location: index.php");
    return;
}

$salt = 'XyZzy12*_';

if ( isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password']) ) {
    if ( strlen($_POST['name']) < 1 || strlen($_POST['email']) < 1 || strlen($_POST['password']) < 1 ) {
        $_SESSION['error'] = "All fields are required";
        header("Location: register.php");
        return;
    }

    if ( strpos($_POST['email'], '@') === false ) {
        $_SESSION['error'] = "Email address must contain @";
        header("Location: register.php");
        return;
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = :em');
    $stmt->execute(array(':em' => $_POST['email']));
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row['COUNT(*)'] > 0) {
        $_SESSION['error'] = "Email already registered";
        header("Location: register.php");
        return;
    }

    $hash = hash('md5', $salt.$_POST['password']);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (:nm, :em, :pw)');
    $stmt->execute(array(
        ':nm' => $_POST['name'],
        ':em' => $_POST['email'],
        ':pw' => $hash
    ));

    $_SESSION['success'] = "Account created. You can now log in.";
    header("Location: login.php");
    return;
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
                    <form method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="John Doe">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="text" name="email" id="email" class="form-control"
                                placeholder="email@example.com">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Register</button>
                            <button type="submit" name="cancel" class="btn btn-outline-secondary">Cancel</button>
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