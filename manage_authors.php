<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zarządzanie autorami</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php
    include "db.php";


    if (isset($_POST['add_author'])) {
        $name = trim($_POST['author_name']);
        if ($name) {
            $stmt = $conn->prepare("INSERT INTO authors (name) VALUES (?)");
            $stmt->bind_param("s", $name);
            $stmt->execute();
        }
        header("Location: manage_authors.php");
        exit;
    }


    if (isset($_POST['edit_author'])) {
        $id = intval($_POST['author_id']);
        $name = trim($_POST['author_name']);
        $stmt = $conn->prepare("UPDATE authors SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
        header("Location: manage_authors.php");
        exit;
    }


    if (isset($_GET['delete'])) {
        $id = intval($_GET['delete']);
        $check = $conn->query("SELECT COUNT(*) AS count FROM books WHERE author_id = $id")->fetch_assoc();
        if ($check['count'] == 0) {
            $conn->query("DELETE FROM authors WHERE id = $id");
        }
        header("Location: manage_authors.php");
        exit;
    }
    ?>

    <h2>Zarządzanie autorami</h2>
    <div class="navigation">
        <a href="index.php"><button>Lista książek</button></a>
    </div>


    <form method="POST">
        <input type="text" name="author_name" placeholder="Nowy autor" required>
        <button type="submit" name="add_author">Dodaj autora</button>
    </form>

    <br>
    <table>
        <tr>
            <th>ID</th>
            <th>Imię i nazwisko</th>
            <th>Akcje</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM authors ORDER BY id");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
        <form method='POST'>
            <td>{$row['id']}</td>
            <td>
                <input type='text' name='author_name' value='" . htmlspecialchars($row['name']) . "' required>
                <input type='hidden' name='author_id' value='{$row['id']}'>
            </td>
            <td>
                <button type='submit' name='edit_author'>Zapisz</button>
                <a href='manage_authors.php?delete={$row['id']}' onclick='return confirm(\"Na pewno usunąć tego autora?\")'>Usuń</a>
            </td>
        </form>
    </tr>";
        }
        ?>
    </table>
</body>