<?php
include 'db_connection.php';
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// Обработка выхода из системы
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sold Cards</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
    <header>
        <nav>
            <ul style="display: flex; list-style: none; color: black; justify-content: space-between;">
                <li><a href="home.php">Home</a></li>
                <li><a href="club_cards.php">Club Cards</a></li>
                <li><a href="sold_cards.php">Sold Cards</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="../login.php" class="logout-btn">Exit</a></li>
            </ul>
        </nav>
        </header>
        <h2>Sold Cards</h2>
        <table>
            <tr>
                <th>Id</th>
                <th>Sale Date</th>
                <th>Card ID</th>
                <th>User ID</th>
                <th>Actions</th>
            </tr>
            <?php
            include 'db_connection.php';
            $sql = "SELECT * FROM sold_cards";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['sale_date']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['card_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['user_id']) . "</td>";
                    echo "<td><a href='edit_sold_card.php?id=" . htmlspecialchars($row['id']) . "'>Edit</a> | <a href='delete_sold_card.php?id=" . htmlspecialchars($row['id']) . "'>Delete</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No sold cards found</td></tr>";
            }
            $conn->close();
            ?>
        </table>
        <a href="add_sold_card.php">Add Sold Card</a>
    </div>
</body>
</html>