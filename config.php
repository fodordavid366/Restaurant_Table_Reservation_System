<?php
ini_set('display_errors', 0); // Turn off error display
ini_set('log_errors', 1);     // Enable error logging
error_reporting(E_ALL);
const PARAMS = [
    "HOST" => 'localhost',
    "USER" => 'root',
    "PASS" => '',
    "DBNAME" => 'db_name',
    "CHARSET" => 'utf8mb4'
];

const SITE = ''; // enter your path

$dsn = "mysql:host=" . PARAMS['HOST'] . ";dbname=" . PARAMS['DBNAME'] . ";charset=" . PARAMS['CHARSET'];

$pdoOptions = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false

];

$actions = ['login', 'register', 'forget','worker-login'];

$messages = [
    0 => 'Nincs közvetlen hozzáférés!',
    1 => 'Ismeretlen felhasználó!',
    2 => 'Már létezik ilyen nevű felhasználó, válasszon másikat!',
    3 => 'A fiók aktiválásához ellenőrizze e-mailjeit!',
    4 => 'Töltse ki az összes mezőt!',
    5 => 'Ki vagy jelentkezve!',
    6 => 'Fiókja aktiválva van, most már bejelentkezhet!',
    7 => 'A jelszavak nem egyenlőek!',
    8 => 'Az e-mail cím formátuma nem érvényes!',
    9 => 'A jelszó túl rövid! Legalább 8 karakter hosszúságúnak kell lennie!',
    10 => 'A jelszó nem elég erős! (min. 8 karakter, legalább 1 kisbetű, 1 nagybetű, 1 szám és 1 speciális karakter',
    11 => 'Valami hiba történt a levelezőszerverrel. Később megpróbálunk e-mailt küldeni!',
    12 => 'Fiókja már aktiválva van!',
    13 => 'Ha rendelkezik fiókkal az oldalunkon, e-mailt küldünk Önnek a jelszó-visszaállítási utasításokkal.',
    14 => 'Valami hiba történt a szerverrel.',
    15 => 'A token vagy más adat érvénytelen!',
    16 => 'Az új jelszó be van állítvam be tud jelentkezni <a href="login.php" class="text-white">log in</a>',
    17 => 'Sikerült!',
    18 => 'Valamelyik mező túl hosszú!',
    19 => 'Tiltott karakterek! ( !@#$%^&*(),.?":{}|<> )',
    20 => 'A születésnap nem lehet a jövőben!',
    21 => 'Rossz jelszó!',
    22 => 'Semmi nem lett változtatva!',
    23 => 'Jelentkezz be!'
];

$emailMessages = [
    'register' => [
        'subject' => 'Regisztráljon a weboldalon',
        'altBody' => 'This is the body in plain text for non-HTML mail clients'
    ],
    'forget' => [
        'subject' => 'Elfelejtett jelszó - hozzon létre új jelszót',
        'altBody' => 'This is the body in plain text for non-HTML mail clients'
    ],
    'reservation' => [
        'subject' => 'Új foglalás!',
        'altBody' => 'This is the body in plain text for non-HTML mail clients'
    ]
];