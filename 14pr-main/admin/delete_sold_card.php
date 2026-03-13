<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<header>
        <nav>
            <ul style="display: flex; list-style: none; color: black; justify-content: space-between;">
                <li><a href="home.php">Главная</a></li>
                <li><a href="club_cards.php">Клубные карты</a></li>
                <li><a href="sold_cards.php">Проданные карты</a></li>
                <li><a href="users.php">Пользователи</a></li>
            </ul>
        </nav>
        </header>
        <?php
$id = $_GET['id'];
include 'db_connection.php';
$sql = "DELETE FROM sold_cards WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    header("Location: sold_cards.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
