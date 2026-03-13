<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

include '../db_connection.php';
include '../encryption.php';

// Получаем свежие данные из БД
$stmt = $conn->prepare("SELECT full_name, birth_date, gender, card_type, card_name FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user_info = $result->fetch_assoc();

// Расшифровываем персональные данные пользователя
if ($user_info) {
    $user_info['full_name']  = zfit_safe_decrypt_for_view($user_info['full_name'] ?? '');
    $user_info['birth_date'] = zfit_safe_decrypt_for_view($user_info['birth_date'] ?? '');
    $user_info['gender']     = zfit_safe_decrypt_for_view($user_info['gender'] ?? '');
    $user_info['card_type']  = zfit_safe_decrypt_for_view($user_info['card_type'] ?? '');
    $user_info['card_name']  = zfit_safe_decrypt_for_view($user_info['card_name'] ?? '');

    // Обновляем данные в сессии (в зашифрованной БД храним шифротекст,
    // а в сессии работаем уже с расшифрованными значениями)
    $_SESSION['card_type'] = $user_info['card_type'];
    $_SESSION['card_name'] = $user_info['card_name'];
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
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

        <h2>Здравствуйте, <?php echo isset($user_info['full_name']) ? htmlspecialchars($user_info['full_name']) : 'User'; ?></h2>

        <div class="user-info">
            <h3>Your Membership</h3>
            <?php
            include '../db_connection.php';
            include '../encryption.php';

            // Проверяем, есть ли активное членство в таблице users
            $user_stmt = $conn->prepare("SELECT card_type, card_name FROM users WHERE id = ?");
            $user_stmt->bind_param("i", $_SESSION['user_id']);
            $user_stmt->execute();
            $user_result = $user_stmt->get_result();
            $user_data = $user_result->fetch_assoc();

            if ($user_data) {
                $user_data['card_type'] = zfit_safe_decrypt_for_view($user_data['card_type'] ?? '');
                $user_data['card_name'] = zfit_safe_decrypt_for_view($user_data['card_name'] ?? '');
            }

            if (!empty($user_data['card_type'])) {
                echo "<p>Card: " . htmlspecialchars($user_data['card_name']) . "</p>";
                echo "<p>Type: " . htmlspecialchars($user_data['card_type']) . "</p>";

                // Получаем данные о последней купленной карте
                $sale_stmt = $conn->prepare("
                    SELECT sc.sale_date, cc.duration_days, cc.name as card_name
                    FROM sold_cards sc
                    JOIN club_cards cc ON sc.card_id = cc.id
                    WHERE sc.user_id = ?
                    ORDER BY sc.sale_date DESC
                    LIMIT 1
                ");
                $sale_stmt->bind_param("i", $_SESSION['user_id']);
                $sale_stmt->execute();
                $sale_result = $sale_stmt->get_result();

                if ($sale_result->num_rows > 0) {
                    $sale_data = $sale_result->fetch_assoc();
                    echo "<p>Purchased on: " . htmlspecialchars($sale_data['sale_date']) . "</p>";
                    echo "<p>Valid for: " . htmlspecialchars($sale_data['duration_days']) . " days</p>";

                    $expiry_date = date('Y-m-d', strtotime($sale_data['sale_date'] . ' + ' . $sale_data['duration_days'] . ' days'));
                    echo "<p>Expires on: " . htmlspecialchars($expiry_date) . "</p>";
                }
            } else {
                echo "<p>You don't have an active membership. <a href='purchase.php'>Purchase a card</a></p>";
            }

            $user_stmt->close();
            if (isset($sale_stmt)) $sale_stmt->close();
            $conn->close();
            ?>
        </div>
    </div>
</body>
</html>
