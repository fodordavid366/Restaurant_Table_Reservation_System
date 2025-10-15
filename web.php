
<?php

session_start();
require "config.php";
require "functions_def.php";

$password = "";
$passwordConfirm = "";
$firstname = "";
$lastname = "";
$email = "";
$action = "";
$phone_number = "";
$birth_date = "";

$referer = $_SERVER['HTTP_REFERER'];
$action = $_POST["action"];

if ($action != "" and in_array($action, $actions) and strpos($referer, SITE) !== false ) {


    switch ($action) {
        case "login":

            $username = trim($_POST["username"]);
            $password = trim($_POST["password"]);

            if (!empty($username) and !empty($password)) {
                if ($username === "admin@admin" AND $password === "admin") {
                    redirection('worker-login.php');
                }
                else{
                    $data = checkUserLogin($username, $password);

                    if ($data and is_int($data['id_user'])) {
                        $_SESSION['username'] = $username;
                        $_SESSION['id_user'] = $data['id_user'];
                        redirection('index.php');
                    } else {
                        redirection('login.php?l=1');
                    }
                }

            } else {
                redirection('login.php?l=1');
            }
            break;


        case "register" :

            if (isset($_POST['first_name'])) {
                $firstname = trim($_POST["first_name"]);
            }

            if (isset($_POST['last_name'])) {
                $lastname = trim($_POST["last_name"]);
            }

            if (isset($_POST['password'])) {
                $password = trim($_POST["password"]);
            }

            if (isset($_POST['passwordConfirm'])) {
                $passwordConfirm = trim($_POST["passwordConfirm"]);
            }

            if (isset($_POST['email'])) {
                $email = trim($_POST["email"]);
            }

            if (isset($_POST['phone_number'])) {
                $phone_number = trim($_POST["phone_number"]);
            }
            if (isset($_POST['birth_date'])) {
                $birth_date = trim($_POST["birth_date"]);
            }

            if (empty($firstname)) {
                redirection('registration_page.php?r=4');
            }

            if (empty($lastname)) {
                redirection('registration_page.php?r=4');
            }

            if (empty($password)) {
                redirection('registration_page.php?r=9');
            }

            if (!preg_match("#.*^(?=.{8,20})(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*\W).*$#", $password)) {
                redirection('registration_page.php?r=10');
            }

            if (empty($passwordConfirm)) {
                redirection('registration_page.php?r=9');
            }

            if ($password !== $passwordConfirm) {
                redirection('registration_page.php?r=7');
            }

            if (empty($email) or !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                redirection('registration_page.php?r=8');
            }

            if (empty($phone_number)) {
                redirection('registration_page.php?r=4');
            }

            if (empty($birth_date)) {
                redirection('registration_page.php?r=4');
            }

            if (!existsUser($pdo, $email)) {
                $token = createToken(20);
                if ($token) {
                    $id_user = registerUser($pdo, $password, $firstname, $lastname, $email, $token, $phone_number, $birth_date);
                    try {
                        $body = "Az Ön email címe $email. Fiókja aktiválásához kattintson erre a linkre : <a href=" . SITE . "active.php?token=$token>link</a>";
                        sendEmail($pdo, $email, $emailMessages['register'], $body, $id_user);
                        redirection("login.php?r=3");
                    } catch (Exception $e) {
                        error_log("****************************************");
                        error_log($e->getMessage());
                        error_log("file:" . $e->getFile() . " line:" . $e->getLine());
                        redirection("registration_page.php?r=11");
                    }
                }
            } else {
                redirection('registration_page.php?r=2');
            }

            break;

        case "forget" :
            $email = trim($_POST["email"]);
            if (!empty($email) and getUserData($pdo, 'user_id', 'email', $email)) {
                $token = createToken(20);
                if ($token) {
                    setForgottenToken($pdo, $email, $token);
                    $id_user = getUserData($pdo, 'user_id', 'email', $email);
                    try {
                        $body = "A jelszómódosítási folyamat elindításához látogasson el erre a webhelyre <a href=" . SITE . "forget.php?token=$token>link</a>.";
                        sendEmail($pdo, $email, $emailMessages['forget'], $body, $id_user);
                        redirection('index.php?r=13');
                    } catch (Exception $e) {
                        error_log("****************************************");
                        error_log($e->getMessage());
                        error_log("file:" . $e->getFile() . " line:" . $e->getLine());
                        redirection("index.php?r=11");
                    }
                } else {
                    redirection('index.php?r=14');
                }
            } else {
                redirection('index.php?r=13');
            }
            break;

        case "worker-login":

            $username = trim($_POST["worker-username"]);
            $password = trim($_POST["worker-password"]);

            if (!empty($username) and !empty($password)) {
                    $data = checkWorkerLogin($username, $password);

                    if ($data and is_int($data['worker_id'])) {
                        $_SESSION['worker_email'] = $username;
                        $_SESSION['worker_id'] = $data['worker_id'];
                        redirection('worker_page.php');
                    } else {
                        redirection('worker-login.php?l=1');
                    }


            } else {
                redirection('worker-login.php?l=1');
            }
            break;

        default:
            redirection('index.php?l=0');
            break;
    }

} else {
    redirection('index.php?l=0');
}
