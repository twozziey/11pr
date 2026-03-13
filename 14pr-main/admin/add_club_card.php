<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $duration_days = $_POST['duration_days'];
    $access = $_POST['access'];
    $type = $_POST['type'];

    include 'db_connection.php';

    // Убираем ID из запроса, так как он будет задаваться автоматически
    $sql = "INSERT INTO club_cards (name, duration_days, access, type) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siss", $name, $duration_days, $access, $type);

    if ($stmt->execute()) {
        header("Location: club_cards.php?success=Card added successfully");
        exit;
    } else {
        $error = "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Club Card</title>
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

        <h2>Add Club Card</h2>
        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form action="add_club_card.php" method="POST">
            <!-- Поле ID удалено -->

            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="duration_days">Duration (days):</label>
            <input type="number" id="duration_days" name="duration_days" min="1" required>

            <label for="access">Access:</label>
            <select id="access" name="access" required>
                <option value="Light">Light</option>
                <option value="Full">Full</option>
            </select>

            <label for="type">Type:</label>
            <select id="type" name="type" required>
                <option value="Daily">Daily</option>
                <option value="Individual">Individual</option>
            </select>

            <button type="submit">Add Club Card</button>
        </form>
    </div>
</body>
</html>
