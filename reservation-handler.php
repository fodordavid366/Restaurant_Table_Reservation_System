<?php
require 'config.php'; // Include the configuration file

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

    $date = $data['date'] ?? '';
    $time = $data['time'] ?? '';
    $duration = $data['duration'] ?? '';
    $smokingPreference = $data['smokingPreference'] ?? 'any';


    // Validate the input data
    if (empty($date) || empty($time) || empty($duration)) {
        echo json_encode(['error' => 'All fields are required.']);
        exit;
    }

    // Validate date format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        echo json_encode(['error' => 'Invalid date format.']);
        exit;
    }

    // Validate time format
    if (!preg_match('/^\d{2}:\d{2}$/', $time)) {
        echo json_encode(['error' => 'Invalid time format.']);
        exit;
    }

    // Validate that the date is not in the past
    $now = new DateTime();
    $selectedDateTime = DateTime::createFromFormat('Y-m-d H:i', "$date $time");
    if ($selectedDateTime < $now) {
        echo json_encode(['error' => 'The selected date and time are in the past.']);
        exit;
    }

    // Validate duration is a positive integer and does not exceed 24 hours
    if (!is_numeric($duration) || $duration <= 0 || $duration > 24) {
        echo json_encode(['error' => 'Invalid duration. It must be a positive number and not exceed 24 hours.']);
        exit;
    }

    // Check that the duration does not exceed the end of the day (24:00)
    $maxEndOfDay = new DateTime($date . ' 24:00');
    $reservationEnd = clone $selectedDateTime;
    $reservationEnd->modify("+$duration hours");
    if ($reservationEnd > $maxEndOfDay) {
        echo json_encode(['error' => 'The reservation duration exceeds the end of the day.']);
        exit;
    }

    // Validate smoking preference
    if (!in_array($smokingPreference, ['smoking', 'non-smoking', 'any'])) {
        echo json_encode(['error' => 'Invalid smoking preference.']);
        exit;
    }



    try {


// Start building the SQL query
        $query = "SELECT * FROM tables WHERE ";

// Add the smoking preference condition
        if ($smokingPreference === 'smoking') {
            $query .= "smoking = 1 AND ";
        } elseif ($smokingPreference === 'non-smoking') {
            $query .= "smoking = 0 AND ";
        }

// Subquery to exclude tables that are already reserved for the given date and time
        $query .= "table_id NOT IN (
    SELECT table_id FROM reservations 
    WHERE reservation_date = :date 
    AND (
        (reservation_time BETWEEN :time1 AND ADDTIME(:time2, SEC_TO_TIME(:duration1 * 3600)))
        OR (ADDTIME(reservation_time, SEC_TO_TIME(duration * 3600)) BETWEEN :time3 AND ADDTIME(:time4, SEC_TO_TIME(:duration2 * 3600)))
    )
)";

// Prepare and execute the statement
        $time2 = $time . ":00";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':time1', $time);
        $stmt->bindParam(':time2', $time2);
        $stmt->bindParam(':time3', $time2);
        $stmt->bindParam(':time4', $time2);
        $stmt->bindValue(':duration1', $duration, PDO::PARAM_INT);
        $stmt->bindValue(':duration2', $duration, PDO::PARAM_INT);


        $stmt->execute();
        $availableTables = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($availableTables)) {
            echo json_encode(['message' => 'Nincs szabad asztal a kiválasztott kritériumokban.']);
        } else {
            echo json_encode(['availableTables' => $availableTables]);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}
?>
