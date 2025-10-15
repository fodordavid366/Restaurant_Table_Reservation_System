<!DOCTYPE html>
<html lang="hu">
<?php
session_start();
require_once 'config.php';
require_once 'functions_def.php';
if (!isset($_SESSION['username']) OR !isset($_SESSION['id_user']) OR !is_int($_SESSION['id_user'])) {
    redirection("login.php?r=23");
    exit;
}

?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- Bootstrap Datepicker CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <!-- Bootstrap Datepicker JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>

<!--    Google Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Monoton&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">


    <!--    Animate CSS-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <link rel="stylesheet" href="css/table-reservation_style.css">

    <title>Asztalfoglalás</title>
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


<!--Section 1-->
    <div id="section1" class="container-fluid section text-white">
        <div class="row align-items-center">
        <!-- Empty -->
            <div class="col-lg-6 d-flex justify-content-center mb-4">
                <div class="image-container">
                    <div class="opening-hours">
                        <div class="diamond"></div>
                        <div class="big-line"></div>
                        <div class="line"></div>
                        <h1 class="opening-hours-title">NYITVATARTÁS</h1>
                        <div class="line"></div>
                        <p class="small-text">Hétfő - Vasárnap</p>
                        <p>07 : 00 - 00: 00</p>
                        <div class="line"></div>
                        <p class="small-text">Tel: 064 2296374</p>
                        <div class="line"></div>
                        <div class="big-line"></div>
                        <div class="diamond"></div>
                    </div>
                </div>
        </div>

<!--        Table Reservation -->
        <div class="col-lg-6">
            <form id="customer-form" class="animate__animated animate__fadeInLeft tabel-reservation-form border p-4 rounded shadow mx-auto" style="max-width: 550px; width: 100%;">
                <h1 class="title mb-4">~ Asztalfoglalás ~</h1>
                <!-- Part 1 -->
                <div class="row mb-3 justify-content-center">
                    <div class="col-6 mb-3"> <!-- Full width with margin bottom -->
                        <label class="form-label" for="date">Dátum választás</label>
                        <div class="input-group date" id="datepicker">
                            <input type="text" class="form-control" id="date" placeholder="Válassz dátumot">
                            <span class="input-group-append">
                    <span class="input-group-text bg-light d-block">
                        <i class="bi bi-calendar"></i>
                    </span>
                </span>
                        </div>
                    </div>
                </div>


                <!-- Part 2 -->
                <div class="row mb-3 justify-content-center">
                    <div class="col-6 mb-3">
                        <label class="form-label" for="time-select">Időpont választás</label>
                        <select id="time-select" class="form-select">
                            <option value="" disabled selected>Válassz időpontot</option>
                            <option value="07:00">07:00</option>
                            <option value="08:00">08:00</option>
                            <option value="09:00">09:00</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="15:00">15:00</option>
                            <option value="16:00">16:00</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="22:00">22:00</option>
                            <option value="23:00">23:00</option>
                        </select>
                    </div>
                </div>


                <!-- Part 3 -->
                <div class="row mb-3 justify-content-center">
                    <div class="col-6 mb-3">
                        <label class="form-label" for="duration-select">Időtartam választás</label>
                        <select id="duration-select" class="form-select">
                            <option value="" disabled selected>Kérlek válassz</option>
                            <option value="1">1 óra</option>
                            <option value="2">2 óra</option>
                            <option value="3">3 óra</option>
                            <option value="4">4 óra</option>
                            <option value="5">5 óra</option>
                            <option value="6">6 óra</option>
                        </select>
                    </div>
                </div>


                <!-- Part 4 -->
                <div class="row mb-3 justify-content-center">
                    <div class="col-6 mb-3">
                        <label class="form-label" for="smoking-preference-select">Dohányzó preferencia</label>
                        <select id="smoking-preference-select" class="form-select">
                            <option value="" disabled selected>Kérlek válassz</option>
                            <option value="any">Mindegy</option>
                            <option value="smoking">Dohányzó</option>
                            <option value="non-smoking">Nem dohányzó</option>
                        </select>
                    </div>
                </div>



                <!-- Button -->
                <div class="row mb-3 justify-content-center">
                    <div class="col-6 text-center mb-3">
                        <button type="submit" class="btn btn-signin btn-block">ELÉRHETŐ ASZTALOK</button>
                        <button type="button" class="btn btn-signin btn-block mt-4"  onclick="showImage()">MUTASD A TÉRKÉPET</button>
                    </div>
                </div>
            </form>

<!--            Table Map-->
            <div id="fullscreen-image" class="fullscreen-image">
                <span class="close" onclick="hideImage()">&times;</span>
                <img src="images/table_map.png" alt="Fullscreen Image">
            </div>

            <!-- Output for Available Tables -->
            <div id="table-results" class="mt-4 mx-auto" style="max-width: 550px;"></div>
        </div>
    </div>
    </div>



    <div class="container-fluid mx-1" >
<!--        Section 2-->
        <div id="section2" class="container-fluid section text-white mt-3">
    <!-- Table Cards -->
            <br><br>
        <h1 class="mb-4 title text-white">~ Asztalok ~</h1>

            <form id="tables-form" >
                <div class="row justify-content-center" id="available-tables-container">
                    <!-- Table options will be dynamically inserted here -->
                    <h1 class="attention">TÖLTSD KI A MEZŐKET!</h1>
                </div>

<!--                Reservation Button-->
                <div class="d-flex justify-content-center mb-4">
                    <button type="submit" class="btn btn-signin btn-block view-more-btn mt-5 btn-lg" id="submit-button" style="display: none;">FOGLALÁS</button>
                </div>

            </form>
</div>
</div>


<!--Datepicker in form-->
<script>
    $(document).ready(function () {
        $('#datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
    });

    function showImage() {
        document.getElementById('fullscreen-image').style.display = 'flex';
    }

    function hideImage() {
        document.getElementById('fullscreen-image').style.display = 'none';
    }
</script>
<script src="js/table-reservation.js"></script>

</body>
</html>
