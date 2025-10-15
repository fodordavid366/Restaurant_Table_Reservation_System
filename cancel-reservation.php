
<?php
session_start();
require 'config.php'; // Include your PDO configuration file

// Check if the user is logged in
if (!isset($_SESSION['id_user'])) {
    redirection("index.php?r=1"); // Redirect to login page if not logged in
    exit();
}

$user_id = $_SESSION['id_user']; // Assuming user_id is stored in the session

// Check if reservation_id is provided
if (!isset($_POST['reservation_id'])) {
    echo "Invalid request.";
    exit();
}

$reservation_id = $_POST['reservation_id'];

try {
    // Database connection using PDO
    $pdo = new PDO($dsn, PARAMS['USER'], PARAMS['PASS'], $pdoOptions);

    // Check if the reservation belongs to the user and can be canceled
    $query = "SELECT reservation_date, reservation_time FROM reservations WHERE reservation_id = :reservation_id AND user_id = :user_id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':reservation_id', $reservation_id, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
        echo "Reservation not found or you don't have permission to cancel it.";
        exit();
    }

    // Calculate the time difference between the current time and the reservation time
    $reservationDateTime = strtotime($result['reservation_date'] . ' ' . $result['reservation_time']);
    $currentDateTime = time();
    $timeDifference = ($reservationDateTime - $currentDateTime) / 3600; // Time difference in hours

    if ($timeDifference <= 4) {
        echo "You cannot cancel a reservation within 4 hours of the reservation time.";
        exit();
    }

    // Delete the reservation from the database
    $deleteQuery = "DELETE FROM reservations WHERE reservation_id = :reservation_id AND user_id = :user_id";
    $deleteStmt = $pdo->prepare($deleteQuery);
    $deleteStmt->bindParam(':reservation_id', $reservation_id, PDO::PARAM_INT);
    $deleteStmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $deleteStmt->execute();

    if ($deleteStmt->rowCount() > 0) {
        echo "Reservation canceled successfully.";
    } else {
        echo "Failed to cancel the reservation. Please try again.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
