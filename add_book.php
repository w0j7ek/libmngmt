<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj książkę</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include "db.php"; ?>

    <h2>Dodaj książkę</h2>
    <div class="navigation">
        <a href="index.php"><button>Lista książek</button></a>
    </div>
    <form method="POST">
        <input type="text" name="title" placeholder="Tytuł książki" required><br>
        <input type="text" name="author" placeholder="Autor" required><br>
        <input type="text" name="genre" placeholder="Gatunek" required><br>
        <input type="number" name="year" placeholder="Rok wydania" required><br>
        <button type="submit" name="add">Dodaj książkę</button>
    </form>

    <?php
    if (isset($_POST['add'])) {
        $title = trim($_POST['title']);
        $author = trim($_POST['author']);
        $genre = trim($_POST['genre']);
        $year = intval($_POST['year']);

        $stmt = $conn->prepare("SELECT id FROM authors WHERE name = ?");
        $stmt->bind_param("s", $author);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $author_id = $result->fetch_assoc()['id'];
        } else {
            $stmt = $conn->prepare("INSERT INTO authors (name) VALUES (?)");
            $stmt->bind_param("s", $author);
            $stmt->execute();
            $author_id = $stmt->insert_id;
        }

        $stmt = $conn->prepare("SELECT id FROM genres WHERE name = ?");
        $stmt->bind_param("s", $genre);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $genre_id = $result->fetch_assoc()['id'];
        } else {
            $stmt = $conn->prepare("INSERT INTO genres (name) VALUES (?)");
            $stmt->bind_param("s", $genre);
            $stmt->execute();
            $genre_id = $stmt->insert_id;
        }

        $stmt = $conn->prepare("INSERT INTO books (title, author_id, genre_id, year) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siii", $title, $author_id, $genre_id, $year);
        if ($stmt->execute()) {
            echo "<p>Książka dodana pomyślnie!</p>";
        } else {
            echo "<p>Błąd przy dodawaniu książki: " . $stmt->error . "</p>";
        }
    }
    ?>



</body>

</html>