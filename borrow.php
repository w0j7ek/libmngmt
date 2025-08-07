<?php
include "db.php";
$id = intval($_GET['id']);
$conn->query("UPDATE books SET status = 'borrowed' WHERE id = $id");
$conn->query("INSERT INTO transactions (book_id, user_id, date_out) VALUES ($id, 1, CURDATE())"); // user_id = 1 -> placeholder
header("Location: index.php");
