<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edytuj książkę</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>


    <?php
    include "db.php";



    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        echo "Nieprawidłowe ID książki.";
        exit;
    }

    $book_id = intval($_GET['id']);


    $stmt = $conn->prepare("SELECT b.*, a.name AS author_name, g.name AS genre_name
                        FROM books b
                        LEFT JOIN authors a ON b.author_id = a.id
                        LEFT JOIN genres g ON b.genre_id = g.id
                        WHERE b.id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "Nie znaleziono książki.";
        exit;
    }

    $book = $result->fetch_assoc();
    ?>

    <div class="navigation">
        <a href="index.php"><button>Lista książek</button></a>
    </div>
    <h2>Edytuj książkę</h2>
    <form method="POST">
        <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required><br>
        <input type="text" name="author" value="<?= htmlspecialchars($book['author_name']) ?>" required><br>
        <input type="text" name="genre" value="<?= htmlspecialchars($book['genre_name']) ?>" required><br>
        <input type="number" name="year" value="<?= htmlspecialchars($book['year']) ?>" required><br>
        <button type="submit" name="update">Zapisz zmiany</button>
    </form>

</body>
<?php
if (isset($_POST['update'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $genre = trim($_POST['genre']);
    $year = intval($_POST['year']);


    $stmt = $conn->prepare("SELECT id FROM authors WHERE name = ?");
    $stmt->bind_param("s", $author);
    $stmt->execute();
    $result = $stmt->get_result();
    $author_id = $result->num_rows ? $result->fetch_assoc()['id'] : null;

    if (!$author_id) {
        $stmt = $conn->prepare("INSERT INTO authors (name) VALUES (?)");
        $stmt->bind_param("s", $author);
        $stmt->execute();
        $author_id = $stmt->insert_id;
    }


    $stmt = $conn->prepare("SELECT id FROM genres WHERE name = ?");
    $stmt->bind_param("s", $genre);
    $stmt->execute();
    $result = $stmt->get_result();
    $genre_id = $result->num_rows ? $result->fetch_assoc()['id'] : null;

    if (!$genre_id) {
        $stmt = $conn->prepare("INSERT INTO genres (name) VALUES (?)");
        $stmt->bind_param("s", $genre);
        $stmt->execute();
        $genre_id = $stmt->insert_id;
    }


    $stmt = $conn->prepare("UPDATE books SET title = ?, author_id = ?, genre_id = ?, year = ? WHERE id = ?");
    $stmt->bind_param("siiii", $title, $author_id, $genre_id, $year, $book_id);

    if ($stmt->execute()) {
        header("Location: edit_book.php?id=" . $book_id);
        exit;
    } else {
        echo "<p>Błąd: " . $stmt->error . "</p>";
    }

}
?>