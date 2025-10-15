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
    <link href="https://fonts.googleapis.com/css2?family=Monoton&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">


    <script src="js/functions.js"></script>

    <link rel="stylesheet" href="css/menu_style.css">

    <title>Menü</title>
    <link rel="website icon" type="png" href="images/logo.png">
</head>
<body data-bs-spy="scroll" data-bs-target=".navbar" data-bs-offset="50">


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
                        "<a href=\"#\">Foglalásaim</a>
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

    <div class="container-fluid mx-1">

            <!-- Menu Cards -->
            <h1 class="mb-4 title text-white">~ Menü ~</h1>

        <!--    Menu navbar-->
        <div class="navbar-links animate__animated animate__fadeInLeft">
            <nav class="navbar navbar-expand-lg">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="collapsibleNavbar">
                    <ul class="navbar-nav text-center">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" data-category="salads">Saláták</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-category="meats">Húsok</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-category="seafood">Tenger gyümölcsei</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-category="desserts">Desszertek</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-category="drinks">Italok</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
</div>



<!-- Section2 -->
<div id="section2" class="container-fluid section text-white">
        <div class="image-container">

<!--            Seafood-->
            <div class="row">
                <div class="col-sm-12 col-lg-4 mb-2 px-2">
                    <div class="mb-2 overflow-hidden position-relative">
                                <img src="images/seafood.png" class="seafood card-img-top" alt="table-1">
                                <div class="card-body">
                                    <h5 class="card-title mb-0">Tenger gyümölcsei tál</h5>
                                    <br>
                                    <p class="card-text mb-0 text-muted">Sült kókuszos szószban elkészített különböző halak, rákok Dél-indiai fűszerekkel</p>
                                    <span class="price">50€</span>
                                    <div class="stars">★★★★★</div>
                                </div>
                    </div>
                </div>


                <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="mb-2 overflow-hidden position-relative">
                            <img src="images/seafood_2.png" class="seafood card-img-top" alt="table-1">
                            <div class="card-body">
                                <h5 class="card-title mb-0">Rákok Császáríze</h5>
                                <br>
                                <p class="card-text mb-0 text-muted">Rákspecialitás chilivel, mustármaggal és kókusztejjel elkészítve</p>
                                <span class="price">45€</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                    </div>


                <div class="col-sm-12 col-lg-4 mb-2 px-2">
                            <div class="mb-2 overflow-hidden position-relative">
                                <img src="images/seafood_3.png" class="seafood card-img-top" alt="table-1">
                                <div class="card-body">
                                    <h5 class="card-title mb-0">Oceán Szépsége</h5>
                                    <br>
                                    <p class="card-text mb-0 text-muted">Friss fűszernövényekkel ízesített hal</p>
                                    <span class="price">20€</span>
                                    <div class="stars">★★★★★</div>
                                </div>
                            </div>
                        </div>

<!--                                Meats-->
                <div class="row">
                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="mb-2 overflow-hidden position-relative">
                            <img src="images/meat.png" class="meats card-img-top" alt="table-1">
                            <div class="card-body">
                                <h5 class="card-title mb-0">Stex tál (2 személyre)</h5>
                                <br>
                                <p class="card-text mb-0 text-muted">Chilis mézes oldalas,mozzarellával aszalt
                                    paradicsommal töltött csirkemell baconba grillezve,pankó morzsában sült
                                    mustáros hátszín,újhagymás bacononos juhtúrós egészben sült újburgonya,
                                    jázmin rizs</p>
                                <span class="price">35€</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="mb-2 overflow-hidden position-relative">
                            <img src="images/meat_2.png" class="meats card-img-top" alt="table-1">
                            <div class="card-body">
                                <h5 class="card-title mb-0">Friss gyömbérben pácolt Rib-eye steak</h5>
                                <br>
                                <p class="card-text mb-0 text-muted">300g</p>
                                <span class="price">30€</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="mb-2 overflow-hidden position-relative">
                            <img src="images/meat_3.png" class="meats card-img-top" alt="table-1">
                            <div class="card-body">
                                <h5 class="card-title mb-0">Grillezett Hús Párizsi Sült Burgonyával</h5>
                                <br>
                                <p class="card-text mb-0 text-muted">A szaftos sült hús és a ropogós sült burgonya
                                    együttesen, ízletes friss fűszerekkel tálalva, amely minden falatot ízletes
                                    élménnyé varázsol.</p>
                                <span class="price">25€</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                    </div>
                </div>

<!--                Desserts-->
                <div class="row">
                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="mb-2 overflow-hidden position-relative">
                            <img src="images/dessert.png" class="desserts card-img-top" alt="table-1">
                            <div class="card-body">
                                <h5 class="card-title mb-0">Bogyós Gyümölcsös Cheesecake</h5>
                                <br>
                                <p class="card-text mb-0 text-muted">Selymes cheesecake, bogyós gyümölcsök (például áfonya és málna) frissítő rétegével,
                                    amely tökéletes egyensúlyt teremt a krémes és gyümölcsös ízek között.</p>
                                <span class="price">12€</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="mb-2 overflow-hidden position-relative">
                            <img src="images/dessert_2.png" class="desserts card-img-top" alt="table-1">
                            <div class="card-body">
                                <h5 class="card-title mb-0">Kókuszos Paradicsom Panna Cotta</h5>
                                <br>
                                <p class="card-text mb-0 text-muted">Krémes, vaníliás panna cotta kókuszpehellyel gazdagítva, amely egy ínycsiklandó, trópusi élményt nyújt.</p>
                                <span class="price">10€</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="mb-2 overflow-hidden position-relative">
                            <img src="images/dessert_3.png" class="desserts card-img-top" alt="table-1">
                            <div class="card-body">
                                <h5 class="card-title mb-0">Mango és Maracuja Különlegesség</h5>
                                <br>
                                <p class="card-text mb-0 text-muted">Friss mangó- és maracuja pürével készült habkönnyű mousse, melyben a
                                    gyümölcsök édessége és frissessége harmónikus ízélményt ad.</p>
                                <span class="price">10€</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                    </div>
            </div>


<!--                                Drinks-->
                <div class="row">
                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="mb-2 overflow-hidden position-relative">
                            <img src="images/red_wine.png" class="drinks card-img-top" alt="table-1">
                            <div class="card-body">
                                <h5 class="card-title mb-0">Mátrai Frankó-s Kővágó Pince</h5>
                                <br>
                                <p class="card-text mb-0 text-muted">Kékfrankos, pinot noir,
                                    cabernet sauvignon házasítás. A pohárba kitöltve
                                    mély bíbor színnel nyit. Gazdag és összetett illatában piros-
                                    valamint fekete húsú gyümölcsök hömpölyögnek, a pinot noir-nak
                                    köszönhető gazdag fűszeres ölelésben. Masszív-, gömbölyű test, lendületes savérzet,
                                    tüzes alkohol, puha tannin, gazdag gyümölcsös ízaromák és hosszú utóíz jellemzik.</p>
                                <span class="price">2.5€</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="mb-2 overflow-hidden position-relative">
                            <img src="images/white_wine.png" class="drinks card-img-top" alt="table-1">
                            <div class="card-body">
                                <h5 class="card-title mb-0">Badacsonyi Olaszrizling Illés Pince</h5>
                                <br>
                                <p class="card-text mb-0 text-muted">Egy nagyon friss badacsonyi olaszrizling.
                                    Élénk, intenzív illattal, könnyű, frissítő korttyal. Fiatalos, intenzív,
                                    citrusos-virágos könnyű fehérbor kis rozmaringgal és mandulával.</p>
                                <span class="price">2€</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="mb-2 overflow-hidden position-relative">
                            <img src="images/rose_wine.png" class="drinks card-img-top" alt="table-1">
                            <div class="card-body">

                                <h5 class="card-title mb-0">Szekszárdi Rosé Lajvér Pince</h5>
                                <br>
                                <p class="card-text mb-0 text-muted">Érett málna, ahogy a szúrós bokorról szedjük és kicsurran a leve.
                                    Van egy kis pörköltcukros illat a gyümölcsösség mögött, ettől csak behízelgőbb, kedvesebb.
                                    Ez jön vissza a kortyból is, ahol azért játékosan felelget egymással a lendületes sav –
                                    karakter és a krémes alkoholérzet, a friss gyümölcsösség és a behízelgő,
                                    édeskés zamatosság. Egy pici pezsgés maradt benne, a második kortynál is
                                    friss még, roppanós a gyümölcsösség és jólesik csettinteni rá, majd újra kortyolni belőle.</p>
                                <span class="price">2€</span>
                                <div class="stars">★★★★★</div>
                            </div>
                        </div>
                    </div>
                </div>

<!--           Salads -->
                <div class="row justify-content-center">
                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="overflow-hidden position-relative">
                            <img src="images/greek_salad.png" class="salads card-img-top w-75" alt="table-1">
                            <div class="card-body">
                                <div class="card-salad">
                                    <h5 class="card-title mb-0">Görög saláta</h5>
                                    <br>
                                    <p class="card-text mb-0 text-muted">
                                        paradicsom<br>
                                        uborka<br>
                                        piros hagyma<br>
                                        feta sajt<br>
                                        kalamata olívabogyó
                                    </p>
                                    <span class="price">6€</span>
                                    <div class="stars">★★★★★</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="overflow-hidden position-relative">
                            <img src="images/fruit_salad.png" class="salads card-img-top w-100" alt="table-1">
                            <div class="card-body">
                                <div class="card-salad">
                                <h5 class="card-title mb-0">Gyümölcs saláta</h5>
                                    <br>
                                <p class="card-text mb-0 text-muted">
                                    eper<br>
                                    ananász<br>
                                    áfonya<br>
                                    fűge<br>
                                    kivi
                                </p>
                                    <span class="price">8€</span>
                                    <div class="stars">★★★★★</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 col-lg-4 mb-2 px-2">
                        <div class="overflow-hidden position-relative">
                            <img src="images/ceasar_salad.png" class="salads card-img-top w-100" alt="table-1">
                            <div class="card-body ms-3">
                                <div class="card-salad">
                                    <h5 class="card-title mb-0">Cézár saláta</h5>
                                    <br>
                                    <p class="card-text mb-0 text-muted">
                                        római saláta<br>
                                        kruton<br>
                                        parmezán sajt<br>
                                        cézár öntet<br>
                                        grillezett csirke
                                    </p>
                                    <span class="price">7€</span>
                                    <div class="stars">★★★★★</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        // Alapértelmezett kategória beállítása betöltéskor
                        const defaultCategory = 'salads';
                        const defaultLink = document.querySelector(`.navbar-links a[data-category="${defaultCategory}"]`);
                        defaultLink.classList.add('active');

                        // Csak a salátákhoz tartozó képek megjelenítése az oldal betöltésekor
                        document.querySelectorAll(`.${defaultCategory}`).forEach(img => img.classList.add('active'));

                        // Linkek kezelése kattintáskor
                        document.querySelectorAll('.navbar-links a').forEach(link => {
                            link.addEventListener('click', (e) => {
                                e.preventDefault();

                                // Az összes linkről eltávolítjuk az active osztályt
                                document.querySelectorAll('.navbar-links a').forEach(l => l.classList.remove('active'));
                                link.classList.add('active');

                                const category = link.getAttribute('data-category');

                                // Az összes kép elrejtése
                                document.querySelectorAll('.image-container img').forEach(img => img.classList.remove('active'));

                                // A kiválasztott kategóriához tartozó képek megjelenítése
                                document.querySelectorAll(`.${category}`).forEach(img => img.classList.add('active'));
                            });
                        });
                    });
                </script>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
