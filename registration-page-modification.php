<!DOCTYPE html>
<html lang="en">
<?php
session_start();
require_once 'config.php';
require_once 'functions_def.php';
if (!isset($_SESSION['username']) OR !isset($_SESSION['id_user']) OR !is_int($_SESSION['id_user'])) {
    redirection("index.php?r=0");
}
else{
    $data_row = getUserData($pdo, 'CONCAT(first_name,\'^\', last_name,\'^\', phone_number ,\'^\',birth_date)', 'user_id', $_SESSION['id_user']);

    $data[] = explode('^', $data_row);
    $first_name = $data[0][0];
    $last_name = $data[0][1];
    $phone_number = $data[0][2];
    $birth_date = $data[0][3];

}

?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<!--    Bootstrap icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!--    Google Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">



    <link rel="stylesheet" href="css/registration-page-modification_style.css">

    <title>Adatok módosítása</title>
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


<?php
$r = 0;

if (isset($_GET["r"]) and is_numeric($_GET['r'])) {
    $r = (int)$_GET["r"];

    if (array_key_exists($r, $messages)) {
        echo '
                    <div class="alert alert-warning alert-dismissible fade show alert-top" role="alert">
                        ' . $messages[$r] . '
                         <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    ';
    }
}
?>

<!-- User Form -->
<form id="customer-form" method="post" action="user-data-change.php" class="registration-form border p-4 rounded shadow mx-auto" style="max-width: 550px; width: 100%;">
    <h1 class="h1 mb-0">~ Profil ~</h1>
    <br>
    <div class="d-flex justify-content-center">
        <i class="bi bi-person-circle h1 mb-0"></i>
    </div>

    <!-- Lastname -->
    <div class="d-flex align-items-center mb-3">
        <div class="me-2 flex-grow-1">
            <label for="last_name" class="form-label">Vezetéknév</label>
            <input type="text" class="form-control" id="last_name" name="last_name" placeholder="<?php echo $last_name?>" disabled>
        </div>

        <div class="me-2 d-flex align-items-center">
            <input type="checkbox" id="last_name_mod" name="last_name_mod" class="d-none">
            <label for="last_name_mod" class="form-label mb-0">
                <i class="bi bi-pencil"></i>
            </label>
        </div>
    </div>

    <!-- Firstname -->
    <div class="d-flex align-items-center mb-3">
        <div class="me-2 flex-grow-1">
            <label for="first_name" class="form-label">Keresztnév</label>
            <input type="text" class="form-control" id="first_name" name="first_name" placeholder="<?php echo $first_name?>" disabled>
        </div>

        <div class="me-2 d-flex align-items-center">
            <input type="checkbox" id="first_name_mod" name="first_name_mod" class="d-none">
            <label for="first_name_mod" class="form-label mb-0">
                <i class="bi bi-pencil"></i>
            </label>
        </div>
    </div>

    <!-- Old Password -->
    <div class="d-flex align-items-center mb-3">
        <div class="me-2 flex-grow-1">
            <label for="password" class="form-label">Régi jelszó</label>
            <input type="password" class="form-control passwordVisibiliy" id="password" name="password" placeholder="régi jelszó" disabled>

        </div>

        <div class="me-2 d-flex align-items-center">
            <input type="checkbox" id="old_password_mod" name="old_password_mod" class="d-none" onchange="toggleNewPasswordFields()">
            <label for="old_password_mod" class="form-label mb-0">
                <i class="bi bi-pencil"></i>
            </label>
        </div>
    </div>

    <!-- New Passwords (hidden by default) -->
    <div id="new-password-fields" class="d-none">
        <div class="d-flex align-items-center mb-3">
            <div class="me-2 flex-grow-1">
            <label for="new_password" class="form-label">Új jelszó</label>
            <input type="password" class="form-control" id="new_password" name="new_password" placeholder="új jelszó">
                <span id="strengthDisp" class="badge displayBadge"></span>
        </div>

            <div class="me-4 d-flex align-items-center">
            </div>
        </div>


        <div class="d-flex align-items-center mb-3">
        <div class="me-2 flex-grow-1">
            <label for="confirm_new_password" class="form-label">Új jelszó megerősítés</label>
            <input type="password" class="form-control" id="confirm_new_password" name="confirm_new_password" placeholder="új jelszó megerősítés">
        </div>

        <div class="me-4 d-flex align-items-center">
        </div>
    </div>
    </div>


<!--Phone number-->
    <div class="d-flex align-items-center mb-3">
        <div class="me-2 flex-grow-1">
            <label for="phone_number" class="form-label">Telefonszám</label>
            <input type="text"  class="form-control" id="phone_number" name="phone_number" placeholder="<?php echo $phone_number?>" disabled>
        </div>


        <div class="me-2 d-flex align-items-center">
            <input type="checkbox" id="phone_number_mod" name="phone_number_mod" class="d-none">
            <label for="phone_number_mod" class="form-label mb-0">
                <i class="bi bi-pencil"></i>
            </label>
        </div>
    </div>



<!--    Birthday-->
    <div class="d-flex align-items-center mb-3">
        <div class="me-2 flex-grow-1">
            <label for="birth_date" class="form-label">Születésnap</label>
            <input type="date" class="form-control" id="birth_date" name="birth_date" value="<?php echo $birth_date?>" disabled>
        </div>


        <div class="me-2 d-flex align-items-center">
            <input type="checkbox" id="birth_date_mod" name="birth_date_mod" class="d-none">
            <label for="birth_date_mod" class="form-label mb-0">
                <i class="bi bi-pencil"></i>
            </label>
        </div>
    </div>

    <!--        Button-->
    <div class="d-flex align-items-center mb-3">
        <div class="me-2 flex-grow-1 mt-3 d-flex justify-content-center">
        <button type="submit" class="btn btn-signin btn-block w-50">Mentés</button>
    </div>

    <div class="me-4 d-flex align-items-center">
    </div>
    </div>

    </form>


<script src="js/functions.js"></script>
<!-- Bootstrap JS, Popper.js, and jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- Font Awesome for social icons -->
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

</body>
</html>
