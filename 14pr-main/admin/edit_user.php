<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db_connection.php';
include '../encryption.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST['id'];
    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $birth_date = $_POST['birth_date'];
    $gender = $_POST['gender'];
    $card_type = $_POST['card_type'];
    $card_name = $_POST['card_name'];

    // Шифруем строковые персональные данные и информацию о карте перед обновлением
    // birth_date остаётся полем типа DATE без шифрования
    $encrypted_full_name  = zfit_encrypt($full_name);
    $encrypted_gender     = zfit_encrypt($gender);
    $encrypted_card_type  = zfit_encrypt($card_type);
    $encrypted_card_name  = zfit_encrypt($card_name);

    $sql = "UPDATE users 
            SET username = ?, full_name = ?, birth_date = ?, gender = ?, card_type = ?, card_name = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssi",
        $username,
        $encrypted_full_name,
        $birth_date,
        $encrypted_gender,
        $encrypted_card_type,
        $encrypted_card_name,
        $id
    );

    if ($stmt->execute()) {
        header("Location: users.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
    $conn->close();
} else {
    $id = (int)$_GET['id'];
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // Расшифровываем данные для отображения в форме редактирования
    if ($row) {
        $row['full_name']  = zfit_safe_decrypt_for_view($row['full_name'] ?? '');
        $row['gender']     = zfit_safe_decrypt_for_view($row['gender'] ?? '');
        $row['card_type']  = zfit_safe_decrypt_for_view($row['card_type'] ?? '');
        $row['card_name']  = zfit_safe_decrypt_for_view($row['card_name'] ?? '');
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
    <title>Edit User</title>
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

        <h2>Edit User</h2>

        <form action="edit_user.php" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($row['username'] ?? ''); ?>" required>

            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($row['full_name'] ?? ''); ?>" required>

            <label for="birth_date">Birth Date:</label>
            <input type="date" id="birth_date" name="birth_date" value="<?php echo htmlspecialchars($row['birth_date'] ?? ''); ?>" required>

            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="Male" <?php if (($row['gender'] ?? '') == 'Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if (($row['gender'] ?? '') == 'Female') echo 'selected'; ?>>Female</option>
            </select>

            <label for="card_type">Card Type:</label>
            <select id="card_type" name="card_type" required>
                <option value="Daily" <?php if (($row['card_type'] ?? '') == 'Daily') echo 'selected'; ?>>Дневная</option>
                <option value="Individual" <?php if (($row['card_type'] ?? '') == 'Individual') echo 'selected'; ?>>Индивидуальная</option>
            </select>

            <label for="card_name">Card Name:</label>
            <select id="card_name" name="card_name" required>
                <option value="Smart" <?php if (($row['card_name'] ?? '') == 'Smart') echo 'selected'; ?>>Smart</option>
                <option value="Neo" <?php if (($row['card_name'] ?? '') == 'Neo') echo 'selected'; ?>>Neo</option>
                <option value="Black" <?php if (($row['card_name'] ?? '') == 'Black') echo 'selected'; ?>>Black</option>
            </select>

            <button type="submit">Update User</button>
        </form>
    </div>
</body>
</html>
