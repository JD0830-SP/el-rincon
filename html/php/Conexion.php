<?php
$conn = new mysqli("localhost", "root", "", "dbinicio");

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>