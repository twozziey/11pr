<?php
session_start();
// Redirect if not logged in
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}
// Validate card ID
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: club_cards.php?error=invalid_id");
    exit;
}
$card_id = (int)$_GET['id'];
// Initialize variables
$row = [
    'id' => $card_id,
    'name' => '',
    'duration_days' => '',
    'access' => '',
    'type' => ''
];
$error = '';
$success = '';
// Database connection
require 'db_connection.php';
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Invalid CSRF token";
    } else {
        // Get and sanitize input
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $duration_days = (int)($_POST['duration_days'] ?? 0);
        $access = $conn->real_escape_string($_POST['access'] ?? '');
        $type = $conn->real_escape_string($_POST['type'] ?? '');
        // Validate inputs
        if (empty($name) || $duration_days <= 0 || empty($access) || empty($type)) {
            $error = "All fields are required";
        } else {
            $sql = "UPDATE club_cards SET name=?, duration_days=?, access=?, type=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sissi", $name, $duration_days, $access, $type, $card_id);
            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();
                header("Location: club_cards.php?success=updated");
                exit;
            } else {
                $error = "Error updating record: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
// Load current data
$sql = "SELECT * FROM club_cards WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $card_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    $error = "Club card not found";
    header("Location: club_cards.php?error=not_found");
    exit;
}
$stmt->close();
$conn->close();
// Generate CSRF token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Club Card</title>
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

        <h2>Edit Club Card</h2>

        <?php if ($error): ?>
            <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="edit_club_card.php?id=<?php echo htmlspecialchars($card_id); ?>" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($row['name'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="duration_days">Duration (days):</label>
                <input type="number" id="duration_days" name="duration_days" value="<?php echo htmlspecialchars($row['duration_days'] ?? ''); ?>" min="1" required>
            </div>

            <div class="form-group">
                <label for="access">Access:</label>
                <select id="access" name="access" required>
                    <option value="Light" <?php echo ($row['access'] ?? '') === 'Light' ? 'selected' : ''; ?>>Light</option>
                    <option value="Full" <?php echo ($row['access'] ?? '') === 'Full' ? 'selected' : ''; ?>>Full</option>
                </select>
            </div>

            <div class="form-group">
                <label for="type">Type:</label>
                <select id="type" name="type" required>
                    <option value="Daily" <?php echo ($row['type'] ?? '') === 'Daily' ? 'selected' : ''; ?>>Daily</option>
                    <option value="Individual" <?php echo ($row['type'] ?? '') === 'Individual' ? 'selected' : ''; ?>>Individual</option>
                </select>
            </div>
                <button type="submit" class="btn">Update Club Card</button>
        </form>
    </div>
</body>
</html>
