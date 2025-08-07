<?php
$conn = new mysqli("localhost", "library", "pwd", "biblioteka");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>