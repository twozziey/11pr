<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

include '../db_connection.php';
include '../encryption.php';
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['card_id'])) {
    $card_id = $_POST['card_id'];
    $user_id = $_SESSION['user_id'];
    $sale_date = date('Y-m-d');

    // Начинаем транзакцию
    $conn->begin_transaction();

    try {
        // Получаем информацию о карте
        $card_stmt = $conn->prepare("SELECT name, type, duration_days FROM club_cards WHERE id = ?");
        $card_stmt->bind_param("i", $card_id);
        $card_stmt->execute();
        $card_result = $card_stmt->get_result();

        if ($card_result->num_rows > 0) {
            $new_card = $card_result->fetch_assoc();

            // Проверяем, есть ли у пользователя уже купленная карта с таким же ID
            $current_card_stmt = $conn->prepare("
                SELECT card_id
                FROM sold_cards
                WHERE user_id = ?
                ORDER BY sale_date DESC
                LIMIT 1
            ");
            $current_card_stmt->bind_param("i", $user_id);
            $current_card_stmt->execute();
            $current_result = $current_card_stmt->get_result();

            if ($current_result->num_rows > 0) {
                $current_card = $current_result->fetch_assoc();
                if ($current_card['card_id'] == $card_id) {
                    $_SESSION['error'] = "You already have this card";
                    header("Location: purchase.php");
                    $conn->rollback();
                    exit;
                }
            }

            // Обновляем информацию о пользователе (шифруем тип и название карты)
            $encrypted_type = zfit_encrypt($new_card['type']);
            $encrypted_name = zfit_encrypt($new_card['name']);

            $update_user = $conn->prepare("UPDATE users SET card_type = ?, card_name = ? WHERE id = ?");
            $update_user->bind_param("ssi", $encrypted_type, $encrypted_name, $user_id);
            $update_user->execute();

            // Проверяем, есть ли уже запись о продаже для этого пользователя
            $check_sold_stmt = $conn->prepare("SELECT id FROM sold_cards WHERE user_id = ?");
            $check_sold_stmt->bind_param("i", $user_id);
            $check_sold_stmt->execute();
            $check_sold_result = $check_sold_stmt->get_result();

            if ($check_sold_result->num_rows > 0) {
                // Обновляем существующую запись
                $update_sold = $conn->prepare("UPDATE sold_cards SET sale_date = ?, card_id = ? WHERE user_id = ?");
                $update_sold->bind_param("sii", $sale_date, $card_id, $user_id);
                $update_sold->execute();
            } else {
                // Добавляем новую запись
                $insert_sold = $conn->prepare("INSERT INTO sold_cards (sale_date, card_id, user_id) VALUES (?, ?, ?)");
                $insert_sold->bind_param("sii", $sale_date, $card_id, $user_id);
                $insert_sold->execute();
            }

            // Подтверждаем транзакцию
            $conn->commit();

            $_SESSION['success'] = "Card purchased successfully!";
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Card not found";
            $conn->rollback();
        }
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error purchasing card: " . $e->getMessage();
    }
}

// Получаем список карт
$cards_sql = "SELECT * FROM club_cards";
$cards_result = $conn->query($cards_sql);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Card</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <div class="container">
        <header>
            <nav>
                <ul style="display: flex; list-style: none; color: black; justify-content: space-between;">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="purchase.php">Club Cards</a></li>
                    <li><a href="profile.php">My Profile</a></li>
                    <li><a href="../login.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </header>

        <h2>Purchase Club Card</h2>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="cards-grid">
            <?php while($card = $cards_result->fetch_assoc()): ?>
                <div class="card-item">
                    <h3><?php echo htmlspecialchars($card['name']); ?></h3>
                    <p><strong>Type:</strong> <?php echo htmlspecialchars($card['type']); ?></p>
                    <p><strong>Access:</strong> <?php echo htmlspecialchars($card['access']); ?></p>
                    <p><strong>Duration:</strong> <?php echo htmlspecialchars($card['duration_days']); ?> days</p>
                    <p><strong>Price:</strong> $<?php echo calculatePrice($card['duration_days'], $card['type']); ?></p>

                    <form action="purchase.php" method="POST">
                        <input type="hidden" name="card_id" value="<?php echo $card['id']; ?>">
                        <button type="submit" class="purchase-btn">Purchase Now</button>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>

<?php
function calculatePrice($duration, $type) {
    $base_price = $type === 'Individual' ? 100 : 50;
    $months = ceil($duration / 30);
    return $base_price * $months;
}
?>
