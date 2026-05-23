<?php

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'book_admin');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'Kitap Yönetim Paneli');

define('BASE_URL', '/vmg-medya-task/book-admin');

define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024);

const ALLOWED_IMAGE_EXT  = ['jpg', 'jpeg', 'png', 'webp'];
const ALLOWED_IMAGE_MIME = ['image/jpeg', 'image/png', 'image/webp'];

define('ITEMS_PER_PAGE', 8);

define('APP_DEBUG', false);

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

date_default_timezone_set('Europe/Istanbul');
