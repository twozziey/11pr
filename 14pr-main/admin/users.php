<?php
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
    <title>Users</title>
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

        <h2>Users</h2>

        <table>
            <tr>
                <th>Id</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Birth Date</th>
                <th>Gender</th>
                <th>Card Type</th>
                <th>Card Name</th>
                <th>Actions</th>
            </tr>
            <?php
            // Подключение к базе данных и модулю шифрования
            include 'db_connection.php';
            include '../encryption.php';

            $sql = "SELECT * FROM users";
            $result = $conn->query($sql);
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // Расшифровываем персональные данные перед выводом
                    $full_name  = zfit_safe_decrypt_for_view($row["full_name"] ?? '');
                    $birth_date = zfit_safe_decrypt_for_view($row["birth_date"] ?? '');
                    $gender     = zfit_safe_decrypt_for_view($row["gender"] ?? '');
                    $card_type  = zfit_safe_decrypt_for_view($row["card_type"] ?? '');
                    $card_name  = zfit_safe_decrypt_for_view($row["card_name"] ?? '');

                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["id"] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row["username"] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($full_name ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($birth_date ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($gender ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($card_type ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($card_name ?? '') . "</td>";
                    echo "<td><a href='edit_user.php?id=" . $row["id"] . "'>Edit</a> | <a href='delete_user.php?id=" . $row["id"] . "'>Delete</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No users found</td></tr>";
            }
            $conn->close();
            ?>
        </table>
        <a href="add_user.php">Add User</a>
    </div>
</body>
</html>
