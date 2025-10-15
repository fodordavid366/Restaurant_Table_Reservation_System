<!DOCTYPE html>
<html lang="en">
<?php
session_start();
require_once 'config.php';
require_once 'functions_def.php';
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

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


    <script src="js/functions.js"></script>

    <link rel="stylesheet" href="css/index_style.css">

    <title>Glinded Orchid</title>
    <link rel="website icon" type="png" href="images/logo.png">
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
                    <a class="nav-link" href="#section1">Kezdőoldal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#section2">Menü</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#section4">Elérhetőség</a>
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


<!-- Section1 -->
<div id="section1" class="container-fluid section text-white mt-4">
    <!-- Part 1 -->
    <div class="row align-items-center">
        <div class="col-12 col-lg-6 ml-2 mb-4">
            <img src="images/table_2.jpg" alt="restaurant" class="animate__animated animate__fadeInLeft img-fluid" style="border-bottom-left-radius: 50%; border-top-right-radius: 50%; box-shadow: 10px 15px 20px white">
        </div>


        <div class="col-12 col-lg-6">
            <div class="mb-4 text-center">
                <h2 class="text-white fs-4">LEGYEN VENDÉGÜNK</h2>
                <h1 class="typing text-white page_title">éttermünkben</h1>
            </div>

<!--            Button-->
            <form action="">
                <div class="d-grid gap-2 col-12 col-sm-8 col-md-6 mx-auto">
                    <button type="button" class="btn btn-signin btn-block view-more-btn mt-2 mt-md-5 mb-2 mb-md-5" onclick="navigateTo('table-reservation.php')">ASZTALFOGLALÁS</button>
                </div>
            </form>
            <br>


            <p class="fs-5 mb-5">
                Üdvözöljük éttermünkben, ahol a
                szenvedélyes konyhaművészet és a meleg
                vendéglátás találkozik. Legyen vendégünk éttermünkben,
                ahol minden alkalom egy különleges élmény. Ínycsiklandó
                ételeink és barátságos légkörünk garantálja, hogy minden
                látogatás emlékezetes marad. Várjuk Önt, hogy megoszthassuk
                konyhaművészetünk legjavát, és együtt élvezhessük a különleges gasztronómia világát.</p>
        </div>
    </div>
    <!-- Part 2 -->
    <div class="row align-items-center">
        <div class="col-12 col-lg-6">
            <p class="fs-5">A <i>Gilded Orchid</i> büszkélkedhet a több évtizedes hagyományaival, amelyek az elegancia, a kifinomultság és a vendéglátás terén gyökereznek. Személyzetünk elhivatottan dolgozik azon, hogy minden
                vendégünk számára felejthetetlen élményt nyújtson, figyelmesen és udvariasan teljesítve minden kívánságukat. Az étterem minden egyes tagja szenvedéllyel viseltetik
                a vendéglátás iránt, így a látogatók mindig a legmagasabb szintű kiszolgálásban részesülnek. Ez az étterem kevesek egyike, ahol a hagyomány és az innováció kéz a kézben jár. Minden egyes fogásunk gondosan válogatott alapanyagokból készül, a legmodernebb technikákkal és a régi idők mesterségbeli tudásával ötvözve. Éttermünk különleges atmoszférája, elegáns enteriőrje és a legapróbb részletekig átgondolt kialakítása olyan élményt nyújt, amelyet vendégeink gyakran emlegetnek.</p>
            <p>Vendégeink visszatérő elégedettsége igazolja, hogy éttermünk nemcsak ízletes fogásokat kínál, hanem meleg, barátságos légkört is biztosít. Büszkék vagyunk arra, hogy a <i>Gilded Orchid</i> neve a kiváló minőség és a kiemelkedő vendégélmény szinonimájává vált.</p>
        </div>
        <div class="col-12 col-lg-6">
            <div id="carouselExampleIndicators" class="carousel slide">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="images/serving-food.jpg" class="d-block w-100" alt="restaurant">
                </div>
                <div class="carousel-item">
                    <img src="images/happy-couple.jpg" class="d-block w-100" alt="restaurant">
                </div>
                <div class="carousel-item">
                    <img src="images/registration_bg.jpg" class="d-block w-100" alt="restaurant">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
        </div>
</div>


<!-- Section 2 -->
<div id="section2" class="container-fluid bg-black text-white">
    <div class="row align-items-center">
        <div class="col-12 p-5">
            <h1 class="em-wider"><b>FEDEZD FEL VILÁGUNKAT</b></h1>
        </div>
    </div>
</div>



<!--Section 5-->
<div id="section5" class="container-fluid section text-white">
    <div class="row align-items-center">
        <div class="container d-flex justify-content-center align-items-center min-vh-50">
            <div class="menu-section text-center">
                <h1 class="mb-3">~ Kínálataink ~</h1>
                <p class="mb-5 h5">Fedezze fel ételkínálatunkat, ahol a friss alapanyagok és a gondosan összeállított ízek találkoznak, hogy minden falat egyedülálló élményt nyújtson.</p>

                <div class="row justify-content-center">
                    <div class="col-md-3 menu-item">
                        <img src="images/salad.png" alt="fresh-salads" class="img-fluid">
                        <h4>friss saláták</h4>
                    </div>
                    <div class="col-md-3 menu-item">
                        <img src="images/meat.png" alt="meats" class="img-fluid">
                        <h4 class="mt-3">gazdag húsválaszték</h4>
                    </div>
                    <div class="col-md-3 menu-item">
                        <img src="images/seafood.png" alt="sea-foods" class="img-fluid">
                        <h4 class="mt-3">tenger gyümölcsei</h4>
                    </div>
                    <div class="col-md-3 menu-item">
                        <img src="images/dessert.png" alt="desserts-without-sugar" class="img-fluid">
                        <h4 class="mt-3">cukormentes desszertek</h4>
                    </div>
                </div>

                <button type="button" class="btn btn-signin btn-block view-more-btn mt-5" onclick="navigateTo('menu.php')">BŐVEBBEN</button>
            </div>
        </div>
    </div>
</div>



<!-- Footer -->
<div id="section4" class="container-fluid bg-dark text-white">
        <footer class="bg-dark text-white py-5">
            <div class="container">
                <div class="row">
                    <!-- Empty -->
                    <div class="col-md-4 mb-3">
                        <a href="#" class="text-white mr-3">Facebook <i class="bi bi-facebook"></i></a><br><br>
                        <a href="#" class="text-white mr-3">Instagram <i class="bi bi-instagram"></i></a><br><br>
                        <a href="#" class="text-white mr-3">Linked-in <i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-white"><i class="fas fa-times"></i></a>
                    </div>

                    <!-- Empty -->
                    <div class="col-md-2 mb-3">
                    </div>

                    <!-- Empty -->
                    <div class="col-md-3 mb-3">
                    </div>
                    <!-- Contact Section -->
                    <div class="col-md-3 mb-3">
                        <h5 class="text-uppercase">Elérhetőségeink</h5>
                        <p class="mb-1"><i class="bi bi-geo-alt-fill"></i> Orchard Grove Boulevard utca 12<br>24000 Szabadka, Szerbia </p>
                        <p class="mb-1"><i class="bi bi-telephone-fill"></i> Tel: +381 2296374</p>
                        <p class="mb-1"><i class="bi bi-envelope"></i> Email: glinded.orchid@gmail.com</p>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <p class="mb-0">&copy; Dishify. All Rights Reserved.</p>
                    <a href="#" class="text-white">LegalAlien 2024</a>
                </div>
            </div>
        </footer>

</div>
</body>
<?php
$r = 0;

if (isset($_GET["r"]) and is_numeric($_GET['r'])) {
    $r = (int)$_GET["r"];

    if (array_key_exists($r, $messages)) {
        echo '<script type="text/javascript">
                alert("' . addslashes($messages[$r]) . '");
              </script>';
    }
}
?>
<?php

$l = 0;

if (isset($_GET["l"]) and is_numeric($_GET['l'])) {
    $l = (int)$_GET["l"];

    if (array_key_exists($l, $messages)) {
        echo '<script type="text/javascript">
                alert("' . addslashes($messages[$l]) . '");
              </script>';
    }
}?>
</html>