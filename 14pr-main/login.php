<?php
// Начало сессии с защитными параметрами
session_start([
    'cookie_lifetime' => 86400, // 1 день
    'cookie_secure'   => true,  // Только HTTPS
    'cookie_httponly' => true,  // Защита от XSS
    'use_strict_mode' => true   // Защита от фиксации сессии
]);

// Заголовки для предотвращения кэширования
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include 'db_connection.php';

$error = '';

// Обработка формы входа
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Валидация ввода
    if (empty($username) || empty($password)) {
        $error = "Username and password are required";
    } else {
        // Подготовленный запрос для защиты от SQL-инъекций
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        
        if (!$stmt) {
            $error = "Database error: " . $conn->error;
        } else {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                
                // Проверка пароля с password_verify()
                if (password_verify($password, $user['password'])) {
                    // Регенерируем ID сессии для защиты от фиксации
                    session_regenerate_id(true);
                    
                    // Очищаем старую сессию
                    $_SESSION = array();
                    
                    // Устанавливаем новые данные сессии
                    $_SESSION['loggedin'] = true;
                    $_SESSION['user_id'] = (int)$user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['last_activity'] = time();
                    
                    // Перенаправление по роли
                    if ($user['role'] === 'admin') {
                        header("Location: admin/home.php");
                    } else {
                        header("Location: user/dashboard.php");
                    }
                    exit;
                } else {
                    $error = "Invalid username or password";
                }
            } else {
                $error = "Invalid username or password";
            }
            
            $stmt->close();
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ZFIT Club</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .error {
            background-color: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        button {
            background: linear-gradient(to right, #d85057, #ff8282);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s;
        }
        button:hover {
            opacity: 0.9;
        }
        .register-link {
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="text-align: center; color: #d85057;">ZFIT Club Login</h2>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form action="login.php" method="POST" autocomplete="off">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required autofocus>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>
    
</body>
</html>