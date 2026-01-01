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
<head>
    <title>MLLE ZEHAF TAWBA - Viewing Profile</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
</head>
<body style="padding: 20px;">
<div class="container">
    <h1>Profile</h1>

    <p><strong>First Name:</strong> <?= htmlentities($profile['first_name']) ?></p>
    <p><strong>Last Name:</strong> <?= htmlentities($profile['last_name']) ?></p>
    <p><strong>Email:</strong> <?= htmlentities($profile['email']) ?></p>
    <p><strong>Headline:</strong><br> <?= htmlentities($profile['headline']) ?></p>
    <p><strong>Summary:</strong><br> <?= htmlentities($profile['summary']) ?></p>

    <?php if (count($educations) > 0): ?>
        <p><strong>Education</strong></p>
        <ul>
            <?php foreach ($educations as $edu): ?>
                <li><?= htmlentities($edu['year']) ?>: <?= htmlentities($edu['school']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (count($positions) > 0): ?>
        <p><strong>Positions</strong></p>
        <ul>
            <?php foreach ($positions as $pos): ?>
                <li><?= htmlentities($pos['year']) ?>: <?= htmlentities($pos['description']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <p><a href="index.php">Back to Resumes</a></p>
</div>
</body>
</html>