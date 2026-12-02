<?php

define('SITE_NAME', 'Hotel Bellavista');
define('SITE_LOCATION', 'Spain');

define('BASE_URL', '/Valeza/pp/PersonalProject/PHP-MySQL/(a)PersonalProject/');

define('CURRENCY', 'EUR');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

