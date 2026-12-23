<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Every admin page needs a logged-in admin before it reads or saves anything.
// The login and logout pages (admin/auth/) and command-line scripts are exempt.
if (PHP_SAPI !== 'cli') {
    $nwAdminScript = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_FILENAME'] ?? ''));
    if (strpos($nwAdminScript, '/admin/auth/') === false && empty($_SESSION['admin_logged_in'])) {
        header('Location: /admin/auth/login.php');
        exit();
    }
}

// 1. First priority: reuse master database connection if available
$masterConnect = dirname(__DIR__) . '/config/connect.php';
if (file_exists($masterConnect)) {
    require_once $masterConnect;
}

// 2. Fallback if $conn wasn't created by master config
if (!isset($conn) || !($conn instanceof mysqli)) {
    $is_local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1']) 
        || (isset($_SERVER['HTTP_HOST']) && (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false))
        || php_sapi_name() === 'cli';

    if ($is_local) {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $host     = '127.0.0.1';
        $username = 'root';
        $password = '';
        $dbName   = 'nikhil_works_db';
        $site     = 'http://localhost/nikhil-works/';
        $socket   = file_exists('/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock') ? '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock' : null;
    } else {
        // Production needs config/connect.php on the server. The database
        // login is never kept in this file or anywhere else in git.
        error_reporting(0);
        ini_set('display_errors', 0);
        http_response_code(503);
        die('Service temporarily unavailable. Please try again later.');
    }

    global $site;

    if ($socket) {
        $conn = new mysqli($host, $username, $password, $dbName, 3306, $socket);
    } else {
        $conn = @new mysqli($host, $username, $password, $dbName);
    }


    if ($conn->connect_error) {
        die("Database Connection Failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");
}
