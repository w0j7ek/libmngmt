<?php
include "db.php";


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Nieprawidłowe ID książki.";
    exit;
}

$book_id = intval($_GET['id']);


$conn->query("DELETE FROM transactions WHERE book_id = $book_id");


$stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Błąd przy usuwaniu książki: " . $stmt->error;
}
?>