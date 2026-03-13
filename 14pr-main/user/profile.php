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
$username_error = '';
$username_success = '';
$membership_error = '';
$membership_success = '';

// Обработка отказа от клубного членства
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cancel_membership'])) {
    $conn->begin_transaction();

    try {
        // Обновляем информацию о пользователе
        $update = $conn->prepare("UPDATE users SET card_type = NULL, card_name = NULL WHERE id = ?");
        $update->bind_param("i", $_SESSION['user_id']);
        $update->execute();

        // Удаляем запись о продаже карты
        $delete_sold = $conn->prepare("DELETE FROM sold_cards WHERE user_id = ?");
        $delete_sold->bind_param("i", $_SESSION['user_id']);
        $delete_sold->execute();

        $conn->commit();
        $membership_success = "Membership canceled successfully!";
    } catch (Exception $e) {
        $conn->rollback();
        $membership_error = "Failed to cancel membership: " . $e->getMessage();
    }
}

// Обработка смены username
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_username'])) {
    $new_username = trim($_POST['new_username']);

    if (empty($new_username)) {
        $username_error = "Username is required";
    } elseif (strlen($new_username) < 3) {
        $username_error = "Username must be at least 3 characters";
    } else {
        // Проверка на уникальность username
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $stmt->bind_param("si", $new_username, $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $username_error = "Username is already taken";
        } else {
            // Обновление username
            $update = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
            $update->bind_param("si", $new_username, $_SESSION['user_id']);

            if ($update->execute()) {
                $_SESSION['username'] = $new_username;
                $username_success = "Username changed successfully!";
            } else {
                $username_error = "Failed to change username";
            }
        }
    }
}

// Обработка смены пароля
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "All password fields are required";
    } elseif ($new_password !== $confirm_password) {
        $error = "New passwords don't match";
    } elseif (strlen($new_password) < 4) {
        $error = "Password must be at least 4 characters";
    } else {
        // Проверка текущего пароля
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (password_verify($current_password, $user['password'])) {
            // Обновление пароля
            $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update->bind_param("si", $new_hashed_password, $_SESSION['user_id']);

            if ($update->execute()) {
                $success = "Password changed successfully!";
            } else {
                $error = "Failed to change password";
            }
        } else {
            $error = "Current password is incorrect";
        }
    }
}

// Получение информации о пользователе
$stmt = $conn->prepare("SELECT full_name, birth_date, gender, card_type, card_name FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user_info = $result->fetch_assoc();

// Расшифровываем персональные данные для отображения в профиле
if ($user_info) {
    $user_info['full_name']  = zfit_safe_decrypt_for_view($user_info['full_name'] ?? '');
    $user_info['birth_date'] = zfit_safe_decrypt_for_view($user_info['birth_date'] ?? '');
    $user_info['gender']     = zfit_safe_decrypt_for_view($user_info['gender'] ?? '');
    $user_info['card_type']  = zfit_safe_decrypt_for_view($user_info['card_type'] ?? '');
    $user_info['card_name']  = zfit_safe_decrypt_for_view($user_info['card_name'] ?? '');
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="styles.css">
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

        <h2>My Profile</h2>

        <?php if ($error): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($username_error): ?>
            <div class="alert error"><?php echo $username_error; ?></div>
        <?php endif; ?>
        <?php if ($username_success): ?>
            <div class="alert success"><?php echo $username_success; ?></div>
        <?php endif; ?>
        <?php if ($membership_error): ?>
            <div class="alert error"><?php echo $membership_error; ?></div>
        <?php endif; ?>
        <?php if ($membership_success): ?>
            <div class="alert success"><?php echo $membership_success; ?></div>
        <?php endif; ?>

        <div class="profile-section">
            <h3>Personal Information</h3>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user_info['full_name']); ?></p>
            <p><strong>Birth Date:</strong> <?php echo htmlspecialchars($user_info['birth_date']); ?></p>
            <p><strong>Gender:</strong> <?php echo htmlspecialchars($user_info['gender']); ?></p>
            <p><strong>Membership:</strong>
                <?php
                if (!empty($user_info['card_type'])) {
                    echo htmlspecialchars($user_info['card_type']) . ' (' . htmlspecialchars($user_info['card_name']) . ')';
                } else {
                    echo 'No active membership';
                }
                ?>
            </p>
            <?php if (!empty($user_info['card_type'])): ?>
                <form action="profile.php" method="POST">
                    <button type="submit" name="cancel_membership" class="cancel-membership-btn">Cancel Membership</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="change-username">
            <h3>Change Username</h3>
            <form action="profile.php" method="POST">
                <label for="new_username">New Username:</label>
                <input type="text" id="new_username" name="new_username" required minlength="3">
                <button type="submit" name="change_username">Change Username</button>
            </form>
        </div>

        <div class="change-password">
            <h3>Change Password</h3>
            <form action="profile.php" method="POST">
                <label for="current_password">Current Password:</label>
                <input type="password" id="current_password" name="current_password" required>
                <label for="new_password">New Password:</label>
                <input type="password" id="new_password" name="new_password" required minlength="4">
                <label for="confirm_password">Confirm New Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="4">
                <button type="submit" name="change_password">Change Password</button>
            </form>
        </div>
    </div>
</body>
</html>
