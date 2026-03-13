<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $sale_date = $_POST['sale_date'];
    $card_id = $_POST['card_id'];
    $user_id = $_POST['user_id'];

    // Validate inputs
    if (empty($id) || empty($card_id) || empty($user_id)) {
        die("Error: Required fields are missing");
    }

    // Check if the card_id exists in the club_cards table
    $checkCardSql = "SELECT id FROM club_cards WHERE id = ?";
    $stmt = $conn->prepare($checkCardSql);
    if (!$stmt) {
        die("Error: " . $conn->error);
    }
    $stmt->bind_param("i", $card_id);
    $stmt->execute();
    $cardResult = $stmt->get_result();

    // Check if the user_id exists in the users table
    $checkUserSql = "SELECT id FROM users WHERE id = ?";
    $stmt = $conn->prepare($checkUserSql);
    if (!$stmt) {
        die("Error: " . $conn->error);
    }
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($cardResult->num_rows > 0 && $userResult->num_rows > 0) {
        // Both card and user exist, proceed with insertion
        $insertSql = "INSERT INTO sold_cards (id, sale_date, card_id, user_id) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insertSql);
        if (!$stmt) {
            die("Error: " . $conn->error);
        }
        $stmt->bind_param("isii", $id, $sale_date, $card_id, $user_id);

        if ($stmt->execute()) {
            header("Location: sold_cards.php");
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        $error = "Error: ";
        if ($cardResult->num_rows == 0) $error .= "The card_id does not exist in the club_cards table. ";
        if ($userResult->num_rows == 0) $error .= "The user_id does not exist in the users table.";
        echo $error;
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
    <title>Add Sold Card</title>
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
        <h2>Add Sold Card</h2>
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form action="add_sold_card.php" method="POST">
            <label for="id">Id:</label>
            <input type="text" id="id" name="id" required>
            <label for="sale_date">Sale Date:</label>
            <input type="date" id="sale_date" name="sale_date" required>
            <label for="card_id">Card ID:</label>
            <input type="text" id="card_id" name="card_id" required>
            <label for="user_id">User ID:</label>
            <input type="text" id="user_id" name="user_id" required>
            <button type="submit">Add Sold Card</button>
        </form>
    </div>
</body>
</html>
