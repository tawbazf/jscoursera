<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "pdo.php";
require_once "util.php";
checkLogin();
if (isset($_POST['first_name'])) {
    // Validate profile fields
    if (
        strlen($_POST['first_name']) < 1 ||
        strlen($_POST['last_name']) < 1 ||
        strlen($_POST['email']) < 1 ||
        strlen($_POST['headline']) < 1 ||
        strlen($_POST['summary']) < 1
    ) {
        $_SESSION['error'] = "All fields are required";
        header("Location: add.php");
        return;
    }
    if (strpos($_POST['email'], '@') === false) {
        $_SESSION['error'] = "Email address must contain @";
        header("Location: add.php");
        return;
    }

    // Insert profile
    $stmt = $pdo->prepare(
        "INSERT INTO profile
         (user_id, first_name, last_name, email, headline, summary)
         VALUES (:uid, :fn, :ln, :em, :he, :su)"
    );
    $stmt->execute(array(
        ':uid' => $_SESSION['user_id'],
        ':fn' => $_POST['first_name'],
        ':ln' => $_POST['last_name'],
        ':em' => $_POST['email'],
        ':he' => $_POST['headline'],
        ':su' => $_POST['summary']
    ));
    if ($stmt->rowCount() == 0) {
        $_SESSION['error'] = "Insert failed - no row added";
        header("Location: add.php");
        return;
    }
    $profile_id = $pdo->lastInsertId();

    // Insert education entries
    $edu_rank = 1;
    for ($i = 1; $i <= 9; $i++) {
        if (!isset($_POST['edu_year' . $i]) || !isset($_POST['edu_school' . $i]))
            continue;
        $year = trim($_POST['edu_year' . $i]);
        $school = trim($_POST['edu_school' . $i]);
        if (strlen($year) == 0 || strlen($school) == 0)
            continue;

        // Lookup institution
        $stmt = $pdo->prepare("SELECT institution_id FROM institution WHERE name = :name");
        $stmt->execute(array(':name' => $school));
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $institution_id = $row['institution_id'];
        } else {
            // Insert new institution
            $stmt = $pdo->prepare("INSERT INTO institution (name) VALUES (:name)");
            $stmt->execute(array(':name' => $school));
            $institution_id = $pdo->lastInsertId();
        }

        // Insert into education
        $stmt = $pdo->prepare('INSERT INTO education (profile_id, institution_id, sort_order, start_year) VALUES (:pid, :iid, :rank, :year)');
        $stmt->execute(array(
            ':pid' => $profile_id,
            ':iid' => $institution_id,
            ':rank' => $edu_rank,
            ':year' => $year
        ));
        $edu_rank++;
    }

    // Insert positions
    $rank = 1;
    for ($i = 1; $i <= 9; $i++) {
        if (!isset($_POST['year' . $i]) || !isset($_POST['desc' . $i]))
            continue;
        if (strlen($_POST['year' . $i]) == 0 || strlen($_POST['desc' . $i]) == 0)
            continue;

        $stmt = $pdo->prepare('INSERT INTO position (profile_id, sort_order, start_year, description) VALUES (:pid, :rank, :year, :desc)');
        $stmt->execute(array(
            ':pid' => $profile_id,
            ':rank' => $rank,
            ':year' => $_POST['year' . $i],
            ':desc' => $_POST['desc' . $i]
        ));
        $rank++;
    }

    $_SESSION['success'] = "Profile added successfully.";
    header("Location: index.php");
    return;
}
?>
<!DOCTYPE html>
<html>
<?php require_once "head.php"; ?>

<body>
    <div class="container">
        <div class="card p-4">
            <h1 class="mb-4 text-center">Add Profile</h1>
            <?php flashMessages(); ?>

            <form method="post">
                <div class="row mb-3">
                    <div class="col-md-6 text-center">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" name="first_name" id="first_name" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" name="last_name" id="last_name" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="text" name="email" id="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="headline" class="form-label">Headline</label>
                    <input type="text" name="headline" id="headline" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="summary" class="form-label">Summary</label>
                    <textarea name="summary" id="summary" class="form-control" rows="4"></textarea>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="h5 mb-0">Education</h3>
                        <button type="button" class="btn btn-sm btn-outline-primary"
                            onclick="addEducation();">+</button>
                    </div>
                    <div id="education_fields" class="border rounded p-3 bg-light">
                        <div id="education1" class="row g-2 mb-2 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label small">Year</label>
                                <input type="text" name="edu_year1" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-9">
                                <label class="form-label small">School</label>
                                <input type="text" name="edu_school1" class="form-control form-control-sm school">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="h5 mb-0">Positions</h3>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addPosition();">+</button>
                    </div>
                    <div id="position_fields" class="border rounded p-3 bg-light">
                        <!-- Dynamic fields will be added here -->
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="index.php" class="btn btn-outline-secondary me-md-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">Add Profile</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let countPos = 0;
        let countEdu = 1;

        function addPosition() {
            if (countPos >= 9) { alert("Maximum of nine positions allowed"); return; }
            countPos++;
            $('#position_fields').append(
                '<div id="position' + countPos + '" class="card mb-3 shadow-sm"> \
            <div class="card-body"> \
                <div class="d-flex justify-content-between mb-2"> \
                    <label class="form-label fw-bold">Position '+ countPos + '</label> \
                    <button type="button" class="btn-close" onclick="$(\'#position'+ countPos + '\').remove(); return false;"></button> \
                </div> \
                <div class="mb-2"> \
                    <label class="form-label small">Year</label> \
                    <input type="text" name="year'+ countPos + '" class="form-control form-control-sm"> \
                </div> \
                <div> \
                    <label class="form-label small">Description</label> \
                    <textarea name="desc'+ countPos + '" class="form-control form-control-sm" rows="3"></textarea> \
                </div> \
            </div> \
        </div>'
            );
        }

        function addEducation() {
            if (countEdu >= 9) { alert("Maximum of nine education entries allowed"); return; }
            countEdu++;
            $('#education_fields').append(
                '<div id="education' + countEdu + '" class="row g-2 mb-2 align-items-end"> \
            <div class="col-md-3"> \
                <input type="text" name="edu_year'+ countEdu + '" class="form-control form-control-sm" placeholder="Year"> \
            </div> \
            <div class="col-md-8"> \
                <input type="text" name="edu_school'+ countEdu + '" class="form-control form-control-sm school" placeholder="School"> \
            </div> \
            <div class="col-md-1"> \
                <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="$(\'#education'+ countEdu + '\').remove();return false;">-</button> \
            </div> \
        </div>'
            );
            $('.school').autocomplete({ source: "school.php" });
        }

        $(document).ready(function () {
            $('.school').autocomplete({ source: "school.php" });
        });
    </script>
</body>

</html>