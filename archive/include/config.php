<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host     = 'localhost';
$dbname   = 'db_arsip';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function recordOpenedLetter($letter) {
    if (!isset($_SESSION['recent_opened'])) {
        $_SESSION['recent_opened'] = [];
    }
    $_SESSION['recent_opened'] = array_filter($_SESSION['recent_opened'], function($item) use ($letter) {
        return $item['id'] != $letter['id'];
    });
    array_unshift($_SESSION['recent_opened'], [
        'id'    => $letter['id'],
        'no'    => $letter['letter_number'],
        'title' => $letter['subject'],
        'time'  => date('H:i')
    ]);
    $_SESSION['recent_opened'] = array_slice($_SESSION['recent_opened'], 0, 5);
}
?>