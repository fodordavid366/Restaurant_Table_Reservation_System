<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolgozói bejelentkezés</title>
    <link rel="website icon" type="png" href="images/logo.png">
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/worker-login_style.css">
</head>
<body>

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
    <div class="login-form">
        <h2>Dolgozói bejelentkezés</h2>
        <form action="web.php" method="post" id="loginForm">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="worker-username" placeholder="felhasználó@mail.com">
            </div>
            <div class="form-group">
                <label for="password">Jelszó:</label>
                <input type="password" class="form-control" id="password" name="worker-password" placeholder="jelszó">
            </div>
            <div class="form-group text-right">
            </div>
            <input type="hidden" name="action" value="worker-login">
            <button type="submit" class="btn btn-signin btn-block">Bejelentkezés</button>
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
