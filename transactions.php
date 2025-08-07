<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista transakcji</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php
    include "db.php";
    ?>

    <h2>Lista transakcji</h2>
    <div class="navigation">
        <a href="index.php"><button>Lista książek</button></a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>ID książki </th>
            <th>Tytuł książki</th>
            <th>ID użytkownika</th>
            <th>Data wypożyczenia</th>
            <th>Data zwrotu</th>
            <th>Status</th>
        </tr>

        <?php
        $sql = "SELECT t.id, t.book_id, t.user_id, t.date_out, t.date_in, b.title 
        FROM transactions t 
        LEFT JOIN books b ON t.book_id = b.id 
        ORDER BY t.id DESC";

        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            $status = $row['date_in'] ? "Zwrócona" : "Wypożyczona";

            echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['book_id']}</td>
        <td>" . htmlspecialchars($row['title']) . "</td>
        <td>{$row['user_id']}</td>
        <td>{$row['date_out']}</td>
        <td>" . ($row['date_in'] ? $row['date_in'] : "-") . "</td>
        <td>{$status}</td>
    </tr>";
        }
        ?>
    </table>
</body>