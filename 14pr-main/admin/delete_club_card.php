<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db_connection.php';

if (!isset($_GET['id'])) {
    header("Location: club_cards.php?error=missing_id");
    exit;
}

$id = $_GET['id'];

try {
    // Начинаем транзакцию
    $conn->begin_transaction();
    
    // 1. Получаем информацию о карте
    $stmt = $conn->prepare("SELECT type FROM club_cards WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Карта не найдена");
    }
    
    $card = $result->fetch_assoc();
    $cardType = $card['type'];
    
    // 2. Обновляем пользователей, у которых этот тип карты
    
    // 3. Удаляем саму карту
    $deleteCard = $conn->prepare("DELETE FROM club_cards WHERE id = ?");
    $deleteCard->bind_param("i", $id);
    $deleteCard->execute();
    
    // Подтверждаем транзакцию
    $conn->commit();
    
    header("Location: club_cards.php?success=Карта успешно удалена");
    exit;
    
} catch (Exception $e) {
    // Откатываем транзакцию при ошибке
    $conn->rollback();
    header("Location: club_cards.php?error=" . urlencode("Ошибка при удалении карты: " . $e->getMessage()));
    exit;
} finally {
    // Закрываем соединение
    if (isset($conn)) {
        $conn->close();
    }
}
?>