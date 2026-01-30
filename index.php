<?php
session_start();
ob_start();
require_once "pdo.php";
require_once "util.php";
?>

<!DOCTYPE html>
<html lang="en">
<?php require_once "head.php"; ?>

<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Profile Database</h1>
            <?php if (isset($_SESSION['name'])): ?>
                <div class="user-info">
                    <span class="me-2 text-muted small">Logged in as <?php echo htmlentities($_SESSION['name']); ?></span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                </div>
            <?php endif; ?>
        </div>

        <?php flashMessages(); ?>

        <div class="card p-4">
            <?php
            if (isset($_SESSION['name'])) {
                echo '<div class="mb-3"><a href="add.php" class="btn btn-success">Add New Entry</a></div>';
            } else {
                echo '<div class="alert alert-info d-flex justify-content-between align-items-center">
                    <span>Please log in to add or edit profiles.</span>
                    <div>
                        <a href="login.php" class="btn btn-primary btn-sm me-2">Login</a>
                        <a href="register.php" class="btn btn-outline-primary btn-sm">Register</a>
                    </div>
                  </div>';
            }

            // Fetch profiles
            $stmt = $pdo->query("SELECT profile_id, first_name, last_name, headline FROM profile ORDER BY last_name, first_name");
            $profiles = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($profiles) > 0) {
                echo '<div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Headline</th>
                                ' . (isset($_SESSION['name']) ? '<th>Action</th>' : '') . '
                            </tr>
                        </thead>
                        <tbody>';

                foreach ($profiles as $row) {
                    echo "<tr><td>";
                    echo '<a href="view.php?profile_id=' . $row['profile_id'] . '" class="text-decoration-none fw-medium">';
                    echo htmlentities($row['first_name'] . ' ' . $row['last_name']);
                    echo '</a>';
                    echo "</td><td>";
                    echo htmlentities($row['headline']);
                    echo "</td>";

                    if (isset($_SESSION['name'])) {
                        echo "<td>";
                        echo '<a href="edit.php?profile_id=' . $row['profile_id'] . '" class="btn btn-sm btn-outline-primary me-2">Edit</a>';
                        echo '<a href="delete.php?profile_id=' . $row['profile_id'] . '" class="btn btn-sm btn-outline-danger">Delete</a>';
                        echo "</td>";
                    }
                    echo "</tr>\n";
                }
                echo '      </tbody>
                    </table>
                  </div>';
            } else {
                echo '<p class="text-center text-muted py-4">No profiles found.</p>';
            }
            ?>
        </div>
    </div>
</body>

</html>