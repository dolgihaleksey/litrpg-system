<?php
// Основные настройки сайта
define('SITE_NAME', 'Мой PHP Проект');
define('SITE_VERSION', '1.0.0');

// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'test_db');

// Включение отображения ошибок (для разработки)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>