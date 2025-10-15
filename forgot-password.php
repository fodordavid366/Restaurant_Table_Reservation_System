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

    <link rel="stylesheet" href="css/forgot-password_style.css">

    <title>Elfelejtett jelszó</title>
    <link rel="website icon" type="png" href="images/logo.png">
</head>
<body>

<div class="login-container">
    <div class="login-form">
        <h2 class="text-center mb-4">
            <img src="images/logo.png" alt="restaurant_logo" style="max-height: 50px;">
        </h2>
    <h2 class="restaurant-name ml-md-5">Glinded Orchid</h2>

        <form action="web.php" method="post" id="resetForm">
            <div class="alert alert-warning" role="alert"><small>
                Elfelejtetted a jelszavad? Semmi gond! Add meg az e-mail címed, amellyel regisztráltál,
                és küldünk neked egy linket, amelyen keresztül beállíthatod az új jelszavad.
                Ne feledd, hogy a jelszó helyreállítási link csak egy ideig érvényes,
                ezért javasoljuk, hogy mielőbb állítsd be új jelszavadat.
            </small>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="felhasználó@mail.com">
            </div>

            <input type="hidden" name="action" value="forget">
            <button type="submit" class="btn btn-signin btn-block">Új jelszó kérése</button>


            <div class="form-footer d-flex justify-content-end mt-3">
                <a href="login.php">Bejelentkezés</a>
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
