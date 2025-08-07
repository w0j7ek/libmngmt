<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zarządzanie gatunkami</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php
    include "db.php";


    if (isset($_POST['add_genre'])) {
        $name = trim($_POST['genre_name']);
        if ($name) {
            $stmt = $conn->prepare("INSERT INTO genres (name) VALUES (?)");
            $stmt->bind_param("s", $name);
            $stmt->execute();
        }
        header("Location: manage_genres.php");
        exit;
    }


    if (isset($_POST['edit_genre'])) {
        $id = intval($_POST['genre_id']);
        $name = trim($_POST['genre_name']);
        $stmt = $conn->prepare("UPDATE genres SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
        header("Location: manage_genres.php");
        exit;
    }


    if (isset($_GET['delete'])) {
        $id = intval($_GET['delete']);
        $check = $conn->query("SELECT COUNT(*) AS count FROM books WHERE genre_id = $id")->fetch_assoc();
        if ($check['count'] == 0) {
            $conn->query("DELETE FROM genres WHERE id = $id");
        }
        header("Location: manage_genres.php");
        exit;
    }
    ?>

    <h2>Zarządzanie gatunkami</h2>
    <div class="navigation">
        <a href="index.php"><button>Lista książek</button></a>
    </div>


    <form method="POST">
        <input type="text" name="genre_name" placeholder="Nowy gatunek" required>
        <button type="submit" name="add_genre">Dodaj gatunek</button>
    </form>

    <br>
    <table>
        <tr>
            <th>ID</th>
            <th>Nazwa</th>
            <th>Akcje</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM genres ORDER BY id");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
        <form method='POST'>
            <td>{$row['id']}</td>
            <td>
                <input type='text' name='genre_name' value='" . htmlspecialchars($row['name']) . "' required>
                <input type='hidden' name='genre_id' value='{$row['id']}'>
            </td>
            <td>
                <button type='submit' name='edit_genre'>Zapisz</button>
                <a href='manage_genres.php?delete={$row['id']}' onclick='return confirm(\"Na pewno usunąć ten gatunek?\")'>Usuń</a>
            </td>
        </form>
    </tr>";
        }
        ?>
    </table>
</body>