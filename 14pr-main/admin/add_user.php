<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db_connection.php';
include '../encryption.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $birth_date = $_POST['birth_date'];
    $gender = $_POST['gender'];
    $card_type = empty($_POST['card_type']) ? NULL : $_POST['card_type'];
    $card_name = empty($_POST['card_name']) ? NULL : $_POST['card_name'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Шифруем строковые персональные данные и информацию о карте
    $encrypted_full_name  = zfit_encrypt($full_name);
    $encrypted_gender     = zfit_encrypt($gender);
    $encrypted_card_type  = $card_type !== null ? zfit_encrypt($card_type) : null;
    $encrypted_card_name  = $card_name !== null ? zfit_encrypt($card_name) : null;

    $insert = $conn->prepare("INSERT INTO users (username, full_name, birth_date, gender, card_type, card_name, role, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $insert->bind_param(
        "ssssssss",
        $username,
        $encrypted_full_name,
        $birth_date,
        $encrypted_gender,
        $encrypted_card_type,
        $encrypted_card_name,
        $role,
        $password
    );

    if ($insert->execute()) {
        header("Location: users.php");
    } else {
        echo "Error: " . $conn->error;
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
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
                    <li><a href="?logout=1" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </header>

        <h2>Add User</h2>

        <form action="add_user.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" required>

            <label for="birth_date">Birth Date:</label>
            <input type="date" id="birth_date" name="birth_date" required>

            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit">Add User</button>
        </form>
    </div>
</body>
</html>
