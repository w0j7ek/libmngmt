<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zarządzanie biblioteką</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>


    <?php include "db.php"; ?>

    <h2>Lista książek</h2>

    <form method="GET">
        <select name="author">
            <option value="">Wszyscy autorzy</option>
            <?php
            $res = $conn->query("SELECT * FROM authors");
            while ($a = $res->fetch_assoc()) {
                $selected = (isset($_GET['author']) && $_GET['author'] == $a['id']) ? 'selected' : '';
                echo "<option value='{$a['id']}' {$selected}>{$a['name']}</option>";
            }
            ?>
        </select>
        <select name="genre">
            <option value="">Wszystkie gatunki</option>
            <?php
            $res = $conn->query("SELECT * FROM genres");
            while ($g = $res->fetch_assoc()) {
                $selected = (isset($_GET['genre']) && $_GET['genre'] == $g['id']) ? 'selected' : '';
                echo "<option value='{$g['id']}' {$selected}>{$g['name']}</option>";
            }
            ?>
        </select>
        <select name="status">
            <option value="">Wszystkie statusy</option>
            <option value="available" <?php echo (isset($_GET['status']) && $_GET['status'] == 'available') ? 'selected' : ''; ?>>Dostępne</option>
            <option value="borrowed" <?php echo (isset($_GET['status']) && $_GET['status'] == 'borrowed') ? 'selected' : ''; ?>>Wypożyczone</option>
        </select>
        <button type="submit">Filtruj</button>
        <a href="index.php">Resetuj filtry</a>
    </form>

    <table>
        <tr>
            <th>Tytuł</th>
            <th>Autor</th>
            <th>Gatunek</th>
            <th>Rok</th>
            <th>Status</th>
            <th>Akcja</th>
        </tr>
        <?php
        $where = [];
        if (!empty($_GET['author']))
            $where[] = "author_id = " . intval($_GET['author']);
        if (!empty($_GET['genre']))
            $where[] = "genre_id = " . intval($_GET['genre']);
        if (!empty($_GET['status']))
            $where[] = "status = '" . $conn->real_escape_string($_GET['status']) . "'";
        $filter = $where ? "WHERE " . implode(" AND ", $where) : "";

        $sql = "SELECT b.*, a.name AS author, g.name AS genre 
        FROM books b 
        LEFT JOIN authors a ON b.author_id = a.id 
        LEFT JOIN genres g ON b.genre_id = g.id 
        $filter";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
        <td>{$row['title']}</td>
        <td>{$row['author']}</td>
        <td>{$row['genre']}</td>
        <td>{$row['year']}</td>
        <td>{$row['status']}</td>
        <td>";
            if ($row['status'] == 'available') {
                echo "<a href='borrow.php?id={$row['id']}'>Wypożycz</a>";
            } else {
                echo "<a href='return.php?id={$row['id']}'>Zwróć</a>";
            }
            echo "<a href='edit_book.php?id={$row['id']}'>Edytuj</a>";
            echo "<a href='delete_book.php?id={$row['id']}' onclick='return confirm(\"Na pewno usunąć tę książkę?\")'>Usuń</a>";
            echo "</td></tr>";
        }
        ?>
    </table>

    <div class="navigation">
        <a href="add_book.php"><button>Dodaj książkę</button></a>
        <a href="manage_authors.php"><button>Zarządzanie autorami</button></a>
        <a href="manage_genres.php"><button>Zarządzanie gatunkami</button></a>
        <a href="transactions.php"><button>Lista transakcji</button></a>
    </div>

</body>

</html>