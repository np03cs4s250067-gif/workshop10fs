<?php
require 'session.php';
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container dashboard">
    <h2>Dashboard</h2>
    <p>Logged in as <strong><?= htmlspecialchars($user['email']) ?></strong></p>

    <form method="post" action="logout.php">
        <button type="submit">Logout</button>
    </form>
</div>
</body>
</html>
