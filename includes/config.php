<?php
date_default_timezone_set('Africa/Casablanca');

const NOM_SITE = "StudyFlow";
const SLOGAN = "Organise tes révisions intelligemment !";

$menu = [
    "index.php"     => "Accueil",
    "catalogue.php" => "Mes matières",
    "planning.php"  => "Planning",
    "apropos.php"   => "À propos",
    "contact.php"   => "Contact",
];

define('DB_HOST', 'localhost');
define('DB_NAME', 'studyflow');
define('DB_USER', 'root');
define('DB_PASS', '');