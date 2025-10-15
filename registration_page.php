<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!--    Bootstrap icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!--        Google Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">

    <script src="js/script.js"></script>

    <link rel="stylesheet" href="css/registration_page_style.css">

    <title>Regisztráció</title>
    <link rel="website icon" type="png" href="images/logo.png">
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-sm navbar-dark fixed-top">
    <div class="container-fluid justify-content-center">
        <a class="navbar-brand" href="#">
            <img src="images/logo.png" width="70" height="55" alt="restaurant-logo">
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
    </div>
</nav>


<!-- User Form -->
    <form id="customer-form" action="web.php" method="post" class="registration-form border p-4 rounded shadow mx-auto" style="max-width: 550px; width: 100%;">
        <h1 class="h1 mb-0">~ Regisztráció ~</h1>
        <br>
        <!-- Last Name -->
    <div class="mb-3">
            <label for="last_name" class="form-label">Vezetéknév</label>
            <input type="text" class="form-control" id="last_name" name="last_name" placeholder="vezetéknév">
        </div>


        <!-- First Name -->
        <div class="mb-3">
            <div class="mb-3">
                <label for="first_name" class="form-label">Keresztnév</label>
                <input type="text" class="form-control" id="first_name" name="first_name" placeholder="keresztnév">
            </div>

            <!-- Email -->
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="felhasználó@mail.com">
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">Jelszó <i class="bi bi-eye-slash-fill"
                                                              id="passwordEye"></i></label>
            <input type="password" class="form-control passwordVisibiliy" id="password" name="password" placeholder="jelszó (min 8 karakter)">

            <span id="strengthDisp" class="badge displayBadge"></span>
        </div>

        <!-- Password Confirm-->
        <div class="mb-3">
            <label for="registerPasswordConfirm" class="form-label">Jelszó megerősítés</label>
            <input type="password" class="form-control" name="passwordConfirm" id="registerPasswordConfirm"
                   placeholder="jelszó megerősítés">
            <small></small>
        </div>

        <!-- Phone number -->
        <div class="mb-3">
            <label for="phone_number" class="form-label">Telefonszám</label>
            <input type="text" class="form-control" id="phone_number" name="phone_number" placeholder="+381 657997321">
        </div>

        <!-- Birthday -->
        <div class="mb-3">
            <label for="birth_date" class="form-label">Születésnap</label>
            <input type="date" class="form-control" id="birth_date" name="birth_date">
        </div>


        <!-- Button -->
        <input type="hidden" name="action" value="register">
        <div class="mb-3">
        <button type="submit" class="btn btn-signin btn-block w-100">Regisztráció</button>
        </div>
        <button type="reset" class="btn btn-signin btn-block w-100 resetButton">Törlés</button>

        <?php
        $r = 0;

        if (isset($_GET["r"]) and is_numeric($_GET['r'])) {
            $r = (int)$_GET["r"];

            if (array_key_exists($r, $messages)) {
                echo '
                    <div class="alert alert-info alert-dismissible fade show m-3" role="alert">
                        ' . $messages[$r] . '
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                        </button>
                    </div>
                    ';
            }
        }
        ?>

    </form>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
