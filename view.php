<?php
require_once "pdo.php";
require_once "util.php";
session_start();  // Good to have

if (!isset($_GET['profile_id'])) {
    $_SESSION['error'] = "Missing profile_id";
    header("Location: index.php");
    return;
}

// Load the profile itself
$stmt = $pdo->prepare("
    SELECT first_name, last_name, email, headline, summary
    FROM Profile
    WHERE profile_id = :pid
");
$stmt->execute(array(':pid' => $_GET['profile_id']));
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

if ($profile === false) {
    $_SESSION['error'] = "Could not load profile";
    header("Location: index.php");
    return;
}

// Load positions
$stmt = $pdo->prepare("
    SELECT year, description
    FROM Position
    WHERE profile_id = :pid
    ORDER BY rank
");
$stmt->execute(array(':pid' => $_GET['profile_id']));
$positions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Load education with institution names
$stmt = $pdo->prepare("
    SELECT Education.year, Institution.name AS school
    FROM Education
    JOIN Institution ON Education.institution_id = Institution.institution_id
    WHERE Education.profile_id = :pid
    ORDER BY Education.rank
");
$stmt->execute(array(':pid' => $_GET['profile_id']));
$educations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<?php require_once "head.php"; ?>

<body>
    <div class="container">
        <div class="card p-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0">Profile Information</h1>
                <a href="index.php" class="btn btn-outline-primary">Back to Resumes</a>
            </div>

            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label class="text-muted small d-block">First Name</label>
                    <span class="h5"><?= htmlentities($profile['first_name']) ?></span>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small d-block">Last Name</label>
                    <span class="h5"><?= htmlentities($profile['last_name']) ?></span>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="text-muted small d-block">Email Address</label>
                    <span class="h5"><?= htmlentities($profile['email']) ?></span>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="text-muted small d-block">Headline</label>
                    <p class="h6"><?= htmlentities($profile['headline']) ?></p>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="text-muted small d-block">Summary</label>
                    <div class="p-3 bg-light border rounded">
                        <?= nl2br(htmlentities($profile['summary'])) ?>
                    </div>
                </div>
            </div>

            <?php if (count($educations) > 0): ?>
                <div class="mb-4">
                    <h3 class="h4 border-bottom pb-2">Education</h3>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($educations as $edu): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><?= htmlentities($edu['school']) ?></span>
                                <span class="badge bg-primary rounded-pill"><?= htmlentities($edu['year']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (count($positions) > 0): ?>
                <div class="mb-4">
                    <h3 class="h4 border-bottom pb-2">Positions</h3>
                    <div class="timeline">
                        <?php foreach ($positions as $pos): ?>
                            <div class="mb-3 p-3 border-start border-4 border-primary bg-light rounded">
                                <div class="fw-bold mb-1"><?= htmlentities($pos['year']) ?></div>
                                <p class="mb-0"><?= htmlentities($pos['description']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>