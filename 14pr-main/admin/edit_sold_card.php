<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $sale_date = $_POST['sale_date'];
    $card_id = $_POST['card_id'];
    $user_id = $_POST['user_id'];

    include 'db_connection.php';

    $sql = "UPDATE sold_cards SET id='$id', sale_date='$sale_date', card_id='$card_id', user_id='$user_id' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: sold_cards.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
} else {
    $id = $_GET['id'];
    $conn = new mysqli('localhost', 'root', '', 'ZFIT');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM sold_cards WHERE id=$id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sold Card</title>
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
        <h2>Edit Sold Card</h2>
        <form action="edit_sold_card.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <label for="id">Id:</label>
            <input type="text" id="id" name="id" value="<?php echo $row['id']; ?>" required>
            <label for="sale_date">Sale Date:</label>
            <input type="date" id="sale_date" name="sale_date" value="<?php echo $row['sale_date']; ?>" required>
            <label for="card_id">Card ID:</label>
            <input type="text" id="card_id" name="card_id" value="<?php echo $row['card_id']; ?>" required>
            <label for="user_id">User ID:</label>
            <input type="text" id="user_id" name="user_id" value="<?php echo $row['user_id']; ?>" required>
            <button type="submit">Update Sold Card</button>
        </form>
    </div>
</body>
</html>
