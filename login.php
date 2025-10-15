<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!--        Google Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/login_style.css">

    <title>Bejelentkezés</title>
    <link rel="website icon" type="png" href="images/logo.png">
</head>
<body>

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
<?php

$l = 0;

if (isset($_GET["l"]) and is_numeric($_GET['l'])) {
    $l = (int)$_GET["l"];

    if (array_key_exists($l, $messages)) {
        echo '
                    <div class="alert alert-warning alert-dismissible fade show alert-top" role="alert">
                        ' . $messages[$l] . '
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    ';
    }
}
?>

<div class="login-container">
    <div class="restaurant-name"><h2>Glinded Orchid</h2></div>
    <div class="food-image">
        <img src="images/pic4.jpg" alt="Food Image">
    </div>
    <div class="login-form">
        <h2>Bejelentkezés</h2>
        <form action="web.php" method="post" id="loginForm">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="username" placeholder="felhasználó@mail.com">
            </div>
            <div class="form-group">
                <label for="password">Jelszó:</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="jelszó">
            </div>
            <div class="form-group text-right">
                <a href="forgot-password.php" class="text-light">Elfelejtetted a jelszavad?</a>
            </div>
            <input type="hidden" name="action" value="login">
            <button type="submit" class="btn btn-signin btn-block">Bejelentkezés</button>

            <div class="form-footer">
                <p>Még nincs profilod?&ensp;<a href="registration_page.php">REGISZTRÁLJ</a></p>
            </div>
        </form>
    </div>

</div>



<!-- Bootstrap JS, Popper.js, and jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- Font Awesome for social icons -->
<script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html>
