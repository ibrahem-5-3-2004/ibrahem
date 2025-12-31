<?php
session_start();



if (!isset($_SESSION['role'])) {
    die("Access denied");
}

$type = $_GET['type'];

if ($type === 'admin' && $_SESSION['role'] !== 'admin') {
    die("Unauthorized access");
}

if ($type === 'admin') {
    echo "Admin Report";
} else {
    echo "User Report";
}
