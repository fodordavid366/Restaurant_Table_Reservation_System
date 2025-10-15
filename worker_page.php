<?php
session_start();
require_once 'config.php'; // Include the configuration file
require_once 'functions_def.php'; // Include the functions file
require_once 'Database.php'; // Include the database class

$db = new Database();

// Ensure the user is logged in and has a valid rank
if (!isset($_SESSION['worker_id'])) {
    header('Location: login.php');
    exit();
}

$worker_id = $_SESSION['worker_id'];
$rank = checkWorkerRank($_SESSION['worker_id']); // 0 for Worker, 1 for Admin

// Initialize variables to retain form inputs
$reservationToken = $_POST['reservation_token'] ?? '';
$comments = $_POST['comments'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Worker/Admin Page</title>
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo ($rank == 1) ? 'Admin' : 'Worker'; ?></h2>

    <!-- Worker Functionality: Check Reservation -->
    <?php if ($rank == 0): ?>
        <form action='worker_page.php' method='post' style='display:inline;'>
            <input type='hidden' name='action' value='logout'>
            <button type='submit'>Logout</button>
        </form>
        <h3>Record Guest Arrival and Add Comment</h3>
        <form action="worker_page.php" method="post">
            <input type="hidden" name="action" value="check_reservation">
            <label for="reservation_token">Reservation Token:</label>
            <!-- Retain reservation_token value -->
            <input type="text" name="reservation_token" value="<?= htmlspecialchars($reservationToken) ?>" required>
            <button type="submit">Check Reservation</button>
        </form>

        <?php
        // Process Worker actions
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] == 'check_reservation') {
            $reservationToken = $_POST['reservation_token'];

            // Fetch all reservations with the same token
            $reservations = $db->fetchAll("SELECT * FROM reservations WHERE token = ?", [$reservationToken]);

            if ($reservations) {
                // Get the user ID from the first reservation and fetch user information
                $userId = $reservations[0]['user_id'];
                $user = $db->fetch("SELECT first_name, last_name FROM users WHERE user_id = ?", [$userId]);

                // Combine all table IDs with commas
                $tableIds = array_column($reservations, 'table_id');
                $tableIdsString = implode(', ', $tableIds);

                // Display reservation information
                echo "<h4>Reservation Found</h4>";
                echo "<p>Guest Name: {$user['first_name']} {$user['last_name']}</p>";
                echo "<p>Table ID(s): $tableIdsString</p>";
                echo "<p>Reservation Date: {$reservations[0]['reservation_date']}</p>";
                echo "<p>Reservation Time: {$reservations[0]['reservation_time']}</p>";
                echo "<p>Duration: {$reservations[0]['duration']} hours</p>"; // Displaying duration from the first reservation row

                // Check if the guest has already arrived
                if ($reservations[0]['arrived'] == 0) {
                    // Arrival not recorded yet
                    echo '<form action="worker_page.php" method="post">';
                    echo '<input type="hidden" name="action" value="record_arrival">';
                    echo '<input type="hidden" name="reservation_token" value="' . htmlspecialchars($reservationToken) . '">'; // Retain token
                    echo '<button type="submit">Record Arrival</button>';
                    echo '</form>';
                } else {
                    echo "<p>Guest has already arrived.</p>";
                }

                // Form to add or modify a comment
                echo '<form action="worker_page.php" method="post">';
                echo '<input type="hidden" name="action" value="add_comment">';
                echo '<input type="hidden" name="reservation_token" value="' . htmlspecialchars($reservationToken) . '">'; // Retain token
                echo '<label for="comments">Comments:</label>';
                echo '<input type="text" name="comments" value="' . htmlspecialchars($reservations[0]['comment']) . '">'; // Retain comment
                echo '<button type="submit">Save Comment</button>';
                echo '</form>';
            } else {
                echo "<p>No reservation found with the provided token.</p>";
            }
        }

        // Record Arrival Action
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] == 'record_arrival') {
            $reservationToken = $_POST['reservation_token'];

            // Update the 'arrived' status to 1 for all reservations with the same token
            $db->execute("UPDATE reservations SET arrived = 1 WHERE token = ?", [$reservationToken]);
            echo "<p>Arrival recorded for reservation token: $reservationToken</p>";
        }

        // Add or Modify Comment Action
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] == 'add_comment') {
            $reservationToken = $_POST['reservation_token'];
            $comments = $_POST['comments'];

            // Update the comment for all reservations with the same token
            $db->execute("UPDATE reservations SET comment = ? WHERE token = ?", [$comments, $reservationToken]);
            echo "<p>Comment updated for reservation token: $reservationToken</p>";
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] == 'logout') {
            session_abort();
            redirection('worker-login.php');
            exit;
        }

        ?>
    <?php endif; ?>

    <!-- Admin Functionality -->
    <?php if ($rank == 1): ?>
        <form action='worker_page.php' method='post' style='display:inline;'>
            <input type='hidden' name='action' value='logout'>
            <button type='submit'>Logout</button>
        </form>
        <?php
        // Handle Admin Actions
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $rank == 1) {
            $action = $_POST['action'];

            switch ($action) {
                case 'add_table':
                    // Add Table Logic
                    $seating = $_POST['seating'];
                    $smoking = $_POST['smoking'];
                    $description = $_POST['description'];
                    $db->execute("INSERT INTO tables (seating, smoking, description) VALUES (?, ?, ?)", [$seating, $smoking, $description]);
                    echo "<p>Table added successfully.</p>";
                    break;
                case 'edit_table':
                    // Edit Table Logic
                    $tableId = $_POST['table_id'];
                    $seating = $_POST['seating'] ?? null;
                    $smoking = $_POST['smoking'] ?? null;
                    $description = $_POST['description'] ?? null;

                    $query = "UPDATE tables SET";
                    $params = [];

                    if ($seating !== null) {
                        $query .= " seating = ?,";
                        $params[] = $seating;
                    }
                    if ($smoking !== null) {
                        $query .= " smoking = ?,";
                        $params[] = $smoking;
                    }
                    if ($description !== null) {
                        $query .= " description = ?,";
                        $params[] = $description;
                    }
                    $query = rtrim($query, ',');
                    $query .= " WHERE table_id = ?";
                    $params[] = $tableId;

                    $db->execute($query, $params);
                    echo "<p>Table updated successfully.</p>";
                    break;
                case 'delete_table':
                    // Delete Table Logic
                    $tableId = $_POST['table_id'];
                    $db->execute("DELETE FROM tables WHERE table_id = ?", [$tableId]);
                    // Find the maximum table_id
                    $maxId = $db->query("SELECT MAX(table_id) AS max_id FROM tables")->fetchColumn();
                    // Set the auto-increment value to max_id + 1
                    if ($maxId !== false) {
                        $maxId++;
                        $db->execute("ALTER TABLE tables AUTO_INCREMENT = $maxId");
                    }

                    echo "<p>Table deleted successfully.</p>";
                    break;
                case 'add_worker':
                    // Add Worker Logic
                    $workerFirstName = $_POST['worker_fname'];
                    $workerLastName = $_POST['worker_lname'];
                    $workerEmail = $_POST['worker_email'];
                    $workerPassword = password_hash($_POST['worker_password'], PASSWORD_BCRYPT); // Hash the password
                    $workerPhone = $_POST['worker_phone'];
                    $workerBirth = $_POST['worker_birth'];
                    $workerRank = $_POST['worker_rank'];
                    $db->execute("INSERT INTO worker (first_name, last_name, email, password, phone_number, birth_date, rank) VALUES (?, ?, ?, ?, ?, ?, ?)", [$workerFirstName, $workerLastName, $workerEmail, $workerPassword, $workerPhone, $workerBirth, $workerRank]);
                    echo "<p>Worker added successfully.</p>";
                    break;
                case 'edit_worker':
                    // Edit Worker Logic
                    $workerId = $_POST['worker_id'];
                    $workerFirstName = $_POST['worker_fname'] ?? null;
                    $workerLastName = $_POST['worker_lname'] ?? null;
                    $workerEmail = $_POST['worker_email'] ?? null;
                    $workerPassword = strlen($_POST['worker_password'])>1 ? password_hash($_POST['worker_password'], PASSWORD_BCRYPT) : null; // Hash if provided
                    $workerPhone = $_POST['worker_phone'] ?? null;
                    $workerRank = $_POST['worker_rank'] ?? null;

                    $query = "UPDATE worker SET";
                    $params = [];

                    if ($workerFirstName !== null) {
                        $query .= " first_name = ?,";
                        $params[] = $workerFirstName;
                    }
                    if ($workerLastName !== null) {
                        $query .= " last_name = ?,";
                        $params[] = $workerLastName;
                    }
                    if ($workerEmail !== null) {
                        $query .= " email = ?,";
                        $params[] = $workerEmail;
                    }
                    if ($workerPassword !== null) {
                        $query .= " password = ?,";
                        $params[] = $workerPassword;
                    }
                    if ($workerPhone !== null) {
                        $query .= " phone_number = ?,";
                        $params[] = $workerPhone;
                    }
                    if ($workerRank !== null) {
                        $query .= " rank = ?,";
                        $params[] = $workerRank;
                    }
                    $query = rtrim($query, ',');
                    $query .= " WHERE worker_id = ?";
                    $params[] = $workerId;
                    $result = $db->execute($query, $params);

// Check result
                    if ($result !== false) {
                        echo "<p>Worker updated successfully.</p>";
                    } else {
                        echo "<p>Error occurred while updating worker.</p>";
                    }
                    break;
                case 'delete_worker':
                    // Delete Worker Logic
                    $workerId = $_POST['worker_id'];
                    $db->execute("DELETE FROM worker WHERE worker_id = ?", [$workerId]);
                    echo "<p>Worker deleted successfully.</p>";
                    break;
                case 'view_reservations_by_date':
                    // View Reservations by Date Logic
                    $reservationDate = $_POST['reservation_date'];
                    $reservationsByDate = $db->fetchAll("SELECT * FROM reservations WHERE reservation_date = ?", [$reservationDate]);
                    if ($reservationsByDate) {
                        echo "<table><tr><th>Reservation ID</th><th>Token</th><th>User ID</th><th>Table ID</th><th>Time</th><th>Duration</th><th>Comment</th><th>Arrived</th></tr>";
                        foreach ($reservationsByDate as $reservation) {
                            echo "<tr>
                                    <td>{$reservation['reservation_id']}</td>
                                    <td>{$reservation['token']}</td>
                                    <td>{$reservation['user_id']}</td>
                                    <td>{$reservation['table_id']}</td>
                                    <td>{$reservation['reservation_time']}</td>
                                    <td>{$reservation['duration']}</td>
                                    <td>{$reservation['comment']}</td>
                                    <td>" . ($reservation['arrived'] ? 'Yes' : 'No') . "</td>
                                  </tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<p>No reservations found for the selected date.</p>";
                    }
                    break;
                case 'logout':
                    session_abort();
                    redirection('worker-login.php');
                    break;
            }
        }
        ?>


    <h3>Administrator Functions</h3>

    <!-- Manage Tables -->
    <h4>Manage Tables</h4>
    <form action="worker_page.php" method="post">
        <input type="hidden" name="action" value="add_table">
        <label for="seating">Seating:</label>
        <input type="number" name="seating" required>
        <label for="smoking">Smoking (1 for Yes, 0 for No):</label>
        <input type="number" name="smoking" required>
        <label for="description">Description:</label>
        <input type="text" name="description">
        <button type="submit">Add Table</button>
    </form>

        <!-- Display Existing Tables -->
        <h4>Existing Tables</h4>
        <?php
        $tables = $db->fetchAll("SELECT * FROM tables ORDER BY table_id");
        if ($tables) {
            echo "<table><tr><th>Table ID</th><th>Seating</th><th>Smoking</th><th>Description</th><th>Actions</th></tr>";
            foreach ($tables as $table) {
                echo "<tr>
                        <td>{$table['table_id']}</td>
                        <td>{$table['seating']}</td>
                        <td>" . ($table['smoking'] ? 'Yes' : 'No') . "</td>
                        <td>{$table['description']}</td>
                        <td>
                            <form action='worker_page.php' method='post' style='display:inline;'>
                                <input type='hidden' name='action' value='edit_table'>
                                <input type='hidden' name='table_id' value='{$table['table_id']}'>
                                <input type='number' name='seating' value='{$table['seating']}' required>
                                <input type='number' name='smoking' value='{$table['smoking']}' required>
                                <input type='text' name='description' value='{$table['description']}'>
                                <button type='submit'>Edit</button>
                            </form>
                            <form action='worker_page.php' method='post' style='display:inline;'>
                                <input type='hidden' name='action' value='delete_table'>
                                <input type='hidden' name='table_id' value='{$table['table_id']}'>
                                <button type='submit'>Delete</button>
                            </form>
                        </td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No tables available.</p>";
        }
        ?>





        <!-- Manage Workers -->
        <h4>Manage Workers</h4>
        <form action="worker_page.php" method="post">
            <input type="hidden" name="action" value="add_worker">
            <label for="worker_name">Worker Firstname:</label>
            <input type="text" name="worker_fname" required>
            <label for="worker_name">Worker Lastname:</label>
            <input type="text" name="worker_lname" required>
            <label for="worker_email">Email:</label>
            <input type="email" name="worker_email" required>
            <label for="worker_password">Password:</label>
            <input type="password" name="worker_password" required>
            <label for="worker_phone">Phone:</label>
            <input type="text" name="worker_phone">
            <label for="worker_birth">Birth:</label>
            <input type="date" name="worker_birth">
            <label for="worker_rank">Rank (0 for Worker, 1 for Admin):</label>
            <input type="number" name="worker_rank" required>
            <button type="submit">Add Worker</button>
        </form>

        <!-- Display Existing Workers -->
        <h4>Existing Workers</h4>
        <?php
        $workers = $db->fetchAll("SELECT * FROM worker ORDER BY worker_id");
        if ($workers) {
            echo "<table><tr><th>Worker ID</th><th>FirstName</th><th>LastName</th><th>Email</th><th>Phone</th><th>Rank</th><th>Actions</th></tr>";
            foreach ($workers as $worker) {
                echo "<tr>
                <td>{$worker['worker_id']}</td>
                <td>{$worker['first_name']}</td>
                <td>{$worker['last_name']}</td>
                <td>{$worker['email']}</td>
                <td>{$worker['phone_number']}</td>
                <td>" . ($worker['rank'] == 1 ? 'Admin' : 'Worker') . "</td>
                <td>
                    <form action='worker_page.php' method='post' style='display:inline;'>
                        <input type='hidden' name='action' value='edit_worker'>
                        <input type='hidden' name='worker_id' value='{$worker['worker_id']}'>
                        <input type='text' name='worker_fname' value='{$worker['first_name']}' required>
                        <input type='text' name='worker_lname' value='{$worker['last_name']}' required>
                        <input type='email' name='worker_email' value='{$worker['email']}' required>
                        <input type='password' name='worker_password' placeholder='********' value=''>
                        <input type='text' name='worker_phone' value='{$worker['phone_number']}'>
                        <input type='number' name='worker_rank' value='{$worker['rank']}' required>
                        <button type='submit'>Edit</button>
                    </form>
                    <form action='worker_page.php' method='post' style='display:inline;'>
                        <input type='hidden' name='action' value='delete_worker'>
                        <input type='hidden' name='worker_id' value='{$worker['worker_id']}'>
                        <button type='submit'>Delete</button>
                    </form>
                </td>
              </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No workers available.</p>";
        }
        ?>


        <!-- View Reservations by Date -->
        <h4>View Reservations by Date</h4>
        <form action="worker_page.php" method="post">
            <input type="hidden" name="action" value="view_reservations_by_date">
            <label for="reservation_date">Select Date:</label>
            <input type="date" name="reservation_date" required>
            <button type="submit">View Reservations</button>
        </form>



        <!-- View All Reservations -->
        <h4>View All Reservations</h4>
        <?php
        $allReservations = $db->fetchAll("SELECT * FROM reservations");
        if ($allReservations) {
            echo "<table><tr><th>Reservation ID</th><th>Token</th><th>User ID</th><th>Table ID</th><th>Date</th><th>Time</th><th>Duration</th><th>Comment</th><th>Arrived</th></tr>";
            foreach ($allReservations as $reservation) {
                echo "<tr>
                        <td>{$reservation['reservation_id']}</td>
                        <td>{$reservation['token']}</td>
                        <td>{$reservation['user_id']}</td>
                        <td>{$reservation['table_id']}</td>
                        <td>{$reservation['reservation_date']}</td>
                        <td>{$reservation['reservation_time']}</td>
                        <td>{$reservation['duration']}</td>
                        <td>{$reservation['comment']}</td>
                        <td>" . ($reservation['arrived'] ? 'Yes' : 'No') . "</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No reservations available.</p>";
        }
        ?>

    <?php endif; ?>
</div>
</body>
</html>

