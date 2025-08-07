<?php
include "db.php";
$id = intval($_GET['id']);
$conn->query("UPDATE books SET status = 'available' WHERE id = $id");
$conn->query("UPDATE transactions SET date_in = CURDATE() WHERE book_id = $id AND date_in IS NULL");
header("Location: index.php");
