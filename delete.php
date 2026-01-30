<?php
ob_start();
require_once "pdo.php";
require_once "util.php";
checkLogin();

if (isset($_POST['delete'])) {
    $stmt = $pdo->prepare(
        "DELETE FROM profile
         WHERE profile_id = :pid AND user_id = :uid"
    );
    $stmt->execute(array(
        ':pid' => $_POST['profile_id'],
        ':uid' => $_SESSION['user_id']
    ));

    $_SESSION['success'] = "Profile deleted successfully.";
    header("Location: index.php");
    return;
}

$stmt = $pdo->prepare(
    "SELECT first_name, last_name FROM profile
     WHERE profile_id = :pid AND user_id = :uid"
);
$stmt->execute(array(
    ':pid' => $_GET['profile_id'],
    ':uid' => $_SESSION['user_id']
));
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row === false) {
    die("Access denied");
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
                    <h1 class="text-danger text-center">Confirm Delete</h1>
                    <p class="text-center h5 mb-4">
                        Are you sure you want to delete the profile for:<br>
                        <span class="fw-bold"><?= htmlentities($row['first_name'] . ' ' . $row['last_name']) ?></span>?
                    </p>

                    <form method="post">
                        <input type="hidden" name="profile_id" value="<?= htmlentities($_GET['profile_id']) ?>">
                        <div class="d-grid gap-2">
                            <button type="submit" name="delete" class="btn btn-danger">Delete</button>
                            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>