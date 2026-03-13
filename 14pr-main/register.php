<?php
session_start();
include 'db_connection.php';
include 'encryption.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $full_name = trim($_POST['full_name']);
    $birth_date = $_POST['birth_date'];
    $gender = $_POST['gender'];

    // Валидация данных
    if (empty($username) || empty($password) || empty($full_name) || empty($birth_date)) {
        $error = "All fields are required";
    } elseif (strlen($password) < 4) {
        $error = "Password must be at least 4 characters";
    } else {
        // Проверка существующего пользователя
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error = "Username already taken";
        } else {
            // Хеширование пароля
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Шифруем только строковые персональные данные перед сохранением в базу
            // birth_date остаётся полем типа DATE без шифрования
            $encrypted_full_name  = zfit_encrypt($full_name);
            $encrypted_gender     = zfit_encrypt($gender);

            // Создание пользователя: зашифрованы full_name и gender, birth_date хранится как DATE
            $insert = $conn->prepare("INSERT INTO users (username, password, role, full_name, birth_date, gender) 
                                     VALUES (?, ?, 'user', ?, ?, ?)");
            $insert->bind_param("sssss", $username, $hashed_password, $encrypted_full_name, $birth_date, $encrypted_gender);
            
            if ($insert->execute()) {
                $success = "Registration successful! Please login.";
                header("refresh:2;url=login.php");
            } else {
                $error = "Registration failed: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        
        <form action="register.php" method="POST">
        <?php if ($error): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Password (min 4 chars):</label>
            <input type="password" id="password" name="password" required minlength="4">
            
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" required>
            
            <label for="birth_date">Birth Date:</label>
            <input type="date" id="birth_date" name="birth_date" required>
            
            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
            
            <button type="submit">Register</button>
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </form>
    </div>
</body>
</html>