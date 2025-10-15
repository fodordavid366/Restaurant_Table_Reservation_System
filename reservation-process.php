<?php
require 'config.php'; // Include the configuration file
require 'functions_def.php';
session_start();
if (!isset($_SESSION['username']) OR !isset($_SESSION['id_user']) OR !is_int($_SESSION['id_user'])) {
    redirection("index.php?r=1");
    exit;
}
// Connecting to the database
try {
    $pdo = new PDO($dsn, PARAMS['USER'], PARAMS['PASS'], $pdoOptions);
} catch (PDOException $e) {
    die(json_encode(['error' => "Database connection failed: " . $e->getMessage()]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    $selectedTables = $data['selectedTables'] ?? [];
    $userId = $_SESSION['id_user']; // Assume a logged-in user ID for now
    $reservationDate = $data['date'] ?? '';
    $reservationTime = $data['time'] ?? '';
    $duration = $data['duration'] ?? 0;
    $token = '';
    $table_id_str = '';
    try {
        $token = bin2hex(random_bytes(5));
    } catch (Exception $e) {
        echo json_encode(['error' => 'Szerver hiba!']);
        exit;
    }

    // Validate input
    if (empty($reservationDate) || empty($reservationTime) || empty($selectedTables) || empty($duration)) {
        echo json_encode(['error' => 'Missing input data']);
        exit;
    }

    // Check if the date, time, and duration are valid
    if (!validateDate($reservationDate) || !validateTime($reservationTime) || !is_numeric($duration) || $duration <= 0) {
        echo json_encode(['error' => 'Invalid date, time, or duration']);
        exit;
    }

    try {
        // Start a transaction
        $pdo->beginTransaction();

        // Prepare the insert statement for the reservations table
        $stmt = $pdo->prepare("INSERT INTO reservations (user_id, table_id, reservation_date, reservation_time, duration, token) 
                               VALUES (:user_id, :table_id, :reservation_date, :reservation_time, :duration, :token)");

        foreach ($selectedTables as $tableId) {
            $table_id_str.=$tableId."  ";
            // Bind parameters and execute the statement
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':table_id', $tableId, PDO::PARAM_INT);
            $stmt->bindParam(':reservation_date', $reservationDate);
            $stmt->bindParam(':reservation_time', $reservationTime);
            $stmt->bindParam(':duration', $duration, PDO::PARAM_INT);
            $stmt->bindParam(':token', $token);
            $stmt->execute();
        }

        // Commit the transaction
        $pdo->commit();
        $body = "Asztal(ok): ".$table_id_str."<br>Foglalás kezdete: ".$reservationDate." ".$reservationTime."<br>Foglalás tartama: ".$duration." óra"."<br><br><strong>Kulcs: ".$token."</strong>";
        sendEmail($pdo, $_SESSION['username'], $emailMessages['reservation'], $body, $_SESSION['id_user']);
        echo json_encode(['success' => 'Reservation(s) successfully created!']);
    } catch (PDOException $e) {
        // Rollback in case of an error
        $pdo->rollBack();
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

// Function to validate date
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

// Function to validate time
function validateTime($time, $format = 'H:i') {
    $t = DateTime::createFromFormat($format, $time);
    return $t && $t->format($format) === $time;
}
?>
