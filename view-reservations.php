<!-- view-reservations.php -->
<?php
session_start();
require 'config.php';
require_once 'functions_def.php';
// Check if the user is logged in
if (!isset($_SESSION['id_user'])) {
    redirection("index.php?r=1"); // Redirect to login page if not logged in
    exit();
}

$user_id = $_SESSION['id_user'];

try {
    $pdo = new PDO($dsn, PARAMS['USER'], PARAMS['PASS'], $pdoOptions);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Fetch user's reservations from the database
$query = "SELECT reservation_id, table_id, reservation_date, reservation_time, duration, token FROM reservations WHERE user_id = :user_id ORDER BY reservation_date DESC,reservation_time DESC";
$stmt = $pdo->prepare($query);
$stmt->bindParam(":user_id", $user_id, PDO::PARAM_INT);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foglalásaim</title>
    <link rel="website icon" type="png" href="images/logo.png">

    <!--    Bootstrap CSS-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!--        Bootstrap icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!--    Bootstrap JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <!--    Animate CSS-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!--        Google Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Monoton&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <script src="js/functions.js"></script>

    <link rel="stylesheet" href="css/view-reservations_style.css">
</head>
<body data-bs-spy="scroll" data-bs-target=".navbar" data-bs-offset="50">

<!-- Navbar -->
<nav class="navbar navbar-expand-sm navbar-dark fixed-top">
    <div class="container-fluid justify-content-center">
        <a class="navbar-brand" href="#">
            <img src="images/logo.png" width="70" height="55" alt="">
            <span class="navbar-brand-name ms-2">Gilded Orchid</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="collapsibleNavbar">
            <ul class="navbar-nav text-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Kezdőoldal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="table-reservation.php">Asztalfoglalás</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="menu.php">Menü</a>
                </li>
            </ul>
        </div>


        <!--        Login-->
        <div class="dropdown">
            <button class="dropbtn mx-3"><i class="bi bi-person-fill text-white"></i></button>
            <div class="dropdown-content">
                <?php
                if (!isset($_SESSION['username']) OR !isset($_SESSION['id_user']) OR !is_int($_SESSION['id_user'])) {
                    echo "<a href=\"login.php\">Bejelentkezés</a>";
                }
                else{
                    echo "<div class='username'>" . getUserData($pdo, 'CONCAT(first_name,\' \', last_name)', 'user_id', $_SESSION['id_user']) . "</div>" .
                        "<a href=\"view-reservations.php\">Foglalásaim</a>
                    <a href=\"registration-page-modification.php\">Adataim</a>
                    <a href=\"logout.php\">Kijelentkezés</a>";
                }
                ?>
            </div>
        </div>
    </div>
</nav>

<div id="section1" class="container-fluid section text-white mt-4">
    <div class="row align-items-center">
    <h2 class="title">~ Foglalásaim ~</h2>
    <div id="reservations-container">
        <?php if (count($result) > 0): ?>
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
            <table class="table table-dark">
                <thead>
                <tr>
                    <th>Asztal</th>
                    <th>Dátum</th>
                    <th>Időpont</th>
                    <th>Időtartam (óra)</th>
                    <th>Kulcs</th>
                    <th>Tevékenység</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($result as $row): ?>
                    <tr>
                        <td><?= $row['table_id'] ?></td>
                        <td><?= $row['reservation_date'] ?></td>
                        <td><?= $row['reservation_time'] ?></td>
                        <td><?= $row['duration'] ?></td>
                        <td><?= $row['token'] ?></td>
                        <td>
                            <?php
                            // Calculate the time difference between the current time and the reservation time
                            $reservationDateTime = strtotime($row['reservation_date'] . ' ' . $row['reservation_time']);
                            $currentDateTime = time();
                            $timeDifference = ($reservationDateTime - $currentDateTime) / 3600; // Time difference in hours

                            // Allow cancellation only if the reservation time is more than 4 hours away
                            if ($timeDifference > 4): ?>
                                <button class="cancel-button btn btn-signin btn-block view-more-btn" data-reservation-id="<?= $row['reservation_id'] ?>">Lemondás</button>
                            <?php elseif($timeDifference<4 AND $timeDifference>=0): ?>
                                <span>4 órán belül nem mondható le</span>
                            <?php else: ?>
                                <span>Lejárt!</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nem található foglalás.</p>
        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script src="js/view-reservation.js"></script>
</body>
</html>
