<?php
session_start();
require_once 'config.php';
require_once 'functions_def.php';
if (!isset($_SESSION['username']) OR !isset($_SESSION['id_user']) OR !is_int($_SESSION['id_user'])) {
    redirection("index.php?r=0");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = false;
    $part_of_sql = '';
    $user_id = $_SESSION['id_user'];
    // Restricted characters pattern for validation
    $restrictedChars = "/[!@#$%^&*(),.?\":{}|<>]/";

    // Helper function to validate input fields
    function validateField($input, $maxLength, $pattern) {
        if (empty($input)) {
            redirection("registration-page-modification.php?r=4");
            return false;
        }
        if (strlen($input) > $maxLength) {
            redirection("registration-page-modification.php?r=18");
            return false;
        }
        if (preg_match($pattern, $input)) {
            redirection("registration-page-modification.php?r=19");
            return false;
        }
        return true;
    }



    // Validate First Name if checkbox is checked
    if (isset($_POST['first_name_mod']) && $_POST['first_name_mod'] == 'on') {
        $first_name = trim($_POST['first_name']);
        if(validateField($first_name, 40, $restrictedChars))
        {
            $part_of_sql .= ',first_name="'.$first_name.'"';
        }
        else{$errors = true;}
    }

    // Validate Last Name if checkbox is checked
    if (isset($_POST['last_name_mod']) && $_POST['last_name_mod'] == 'on') {
        $last_name = trim($_POST['last_name']);
        if (validateField($last_name, 40, $restrictedChars)) {
            $part_of_sql .= ',last_name="'.$last_name.'"';
        }
        else{$errors = true;}
    }

    // Validate Phone Number if checkbox is checked
    if (isset($_POST['phone_number_mod']) && $_POST['phone_number_mod'] == 'on') {
        $phone_number = trim($_POST['phone_number']);
        if (validateField($phone_number, 14, $restrictedChars)) {
            $part_of_sql .= ',phone_number="'.$phone_number.'"';
        }
        else{$errors = true;}
    }

    // Validate Old Password if checkbox is checked
    if (isset($_POST['old_password_mod']) && $_POST['old_password_mod'] == 'on') {
        $password = trim($_POST['password']);
        if (validateField($password, 255, '/\s/')) {
            $new_password = trim($_POST['new_password']);
            $confirm_password = trim($_POST['confirm_new_password']);
            if ($new_password!==$confirm_password)
            {
                redirection("registration-page-modification.php?r=7");
                $errors = true;
            }
            else if (strlen($new_password) < 8||strlen($new_password) >255 || !preg_match('/[a-z]/', $new_password)||!preg_match('/[A-Z]/', $new_password)||!preg_match('/[0-9]/', $new_password)||!preg_match('/[^A-Za-z0-9]/', $new_password)) {
                redirection("registration-page-modification.php?r=10");
                $errors = true;
            }
            else{
                $db_password = getUserData($pdo, 'password', 'user_id', $_SESSION['id_user']);
                if(password_verify($password,$db_password))
                {
                    $hashed_password = password_hash($new_password,PASSWORD_BCRYPT);
                    $part_of_sql.= ',password="'.$hashed_password.'"';
                }
                else
                {
                    redirection("registration-page-modification.php?r=21");
                    $errors = true;
                }
            }

        }
        else{$errors = true;}
    }

    // Validate Birth Date if checkbox is checked
    if (isset($_POST['birth_date_mod']) && $_POST['birth_date_mod'] == 'on') {
        $birth_date = $_POST['birth_date'];
        $today = date('Y-m-d');
        if ($birth_date > $today) {
            redirection("registration-page-modification.php?r=20");
            $errors = true;
        }
        else{
            $part_of_sql.=',birth_date="'.$birth_date.'"';
        }
    }

    // If there are errors, handle them (e.g., show them to the user)
    if ($errors) {
        redirection("registration-page-modification.php?r=4");
    }
    elseif (!strlen($part_of_sql)>0)
    {
        redirection("registration-page-modification.php?r=22");
    }
    else {
        // Proceed with processing form data (e.g., save to database)
        $part_of_sql = substr($part_of_sql, 1);
        var_dump($part_of_sql);
        $sql = "UPDATE users SET $part_of_sql  WHERE user_id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_STR);
        if ($stmt->execute()) {
            redirection("registration-page-modification.php?r=17");
        } else {
            redirection("registration-page-modification.php?r=14");
        }
    }
}
?>
