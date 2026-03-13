<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login.php");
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
    <title>Home</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .export-btn {
            background-color: #4CAF50;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 10px;
            text-decoration: none;
            display: inline-block;
        }
        .export-btn:hover {
            background-color: #45a049;
        }
    </style>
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
        <h2>ZFIT</h2>
        
        <h3>Club Cards 
            <a href="export.php?type=club_cards" class="export-btn">Export to Excel</a>
        </h3>
        <table>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Duration in days</th>
                <th>Access</th>
                <th>Type</th>
            </tr>
            <?php
            include 'db_connection.php';
            $sql = "SELECT * FROM club_cards";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . $row["name"] . "</td>";
                    echo "<td>" . $row["duration_days"] . "</td>";
                    echo "<td>" . $row["access"] . "</td>";
                    echo "<td>" . $row["type"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No club cards found</td></tr>";
            }
            ?>
        </table>

        <h3>Sold Cards 
            <a href="export.php?type=sold_cards" class="export-btn">Export to Excel</a>
        </h3>
        <table>
            <tr>
                <th>Id</th>
                <th>Sale Date</th>
                <th>Card ID</th>
                <th>User ID</th>
            </tr>
            <?php
            $sql = "SELECT * FROM sold_cards";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . $row["sale_date"] . "</td>";
                    echo "<td>" . $row["card_id"] . "</td>";
                    echo "<td>" . $row["user_id"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No sold cards found</td></tr>";
            }
            ?>
        </table>

        <h3>Users 
            <a href="export.php?type=users" class="export-btn">Export to Excel</a>
        </h3>
        <table>
            <tr>
                <th>Id</th>
                <th>Full Name</th>
                <th>Birth Date</th>
                <th>Gender</th>
                <th>Card Type</th>
                <th>Card Name</th>
            </tr>
            <?php
            include '../encryption.php';

            $sql = "SELECT * FROM users";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    // Расшифровываем чувствительную информацию для просмотра в админ‑панели
                    $row['full_name']  = zfit_safe_decrypt_for_view($row['full_name'] ?? '');
                    $row['birth_date'] = zfit_safe_decrypt_for_view($row['birth_date'] ?? '');
                    $row['gender']     = zfit_safe_decrypt_for_view($row['gender'] ?? '');
                    $row['card_type']  = zfit_safe_decrypt_for_view($row['card_type'] ?? '');
                    $row['card_name']  = zfit_safe_decrypt_for_view($row['card_name'] ?? '');

                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . $row["full_name"] . "</td>";
                    echo "<td>" . $row["birth_date"] . "</td>";
                    echo "<td>" . $row["gender"] . "</td>";
                    echo "<td>" . $row["card_type"] . "</td>";
                    echo "<td>" . $row["card_name"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No users found</td></tr>";
            }
            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>