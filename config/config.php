<?php
declare(strict_types=1);

date_default_timezone_set('Africa/Nairobi');

const APP_NAME = 'BiasharaHub';
const APP_TAGLINE = 'Digitize. Track. Grow.';
const APP_TAGLINE_SW = 'Kuza Biashara Yako';
const APP_CURRENCY = 'KES';
const APP_TIMEZONE = 'Africa/Nairobi';

// Change this when deployed to a different folder or virtual host.
const APP_BASE_URL = '/serah_project_2026';

ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', dirname(__DIR__) . '/logs/error.log');

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.use_strict_mode', '1');
    session_start();
}