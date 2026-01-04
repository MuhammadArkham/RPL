<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "kalender_db"; // Harus sama dengan nama database di phpMyAdmin

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>