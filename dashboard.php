<?php
session_start();
if (empty($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

$theme = $_COOKIE['theme'] ?? 'light';
$isDark = $theme === 'dark';
$bg = $isDark ? '#111' : '#f7f7f7';
$text = $isDark ? '#f5f5f5' : '#111';
$card = $isDark ? '#1c1c1c' : '#ffffff';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; background: <?php echo $bg; ?>; color: <?php echo $text; ?>; }
        .card { background: <?php echo $card; ?>; padding: 1rem; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); max-width: 600px; }
        nav { margin-bottom: 1rem; display: flex; gap: 1rem; }
        a { color: <?php echo $isDark ? '#8ab4f8' : '#0b5fa4'; ?>; }
        .actions { display: flex; gap: 0.5rem; align-items: center; }
        button { padding: 0.4rem 0.75rem; }
    </style>
</head>
<body>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="preference.php">Theme Preference</a>
    </nav>
    <div class="card">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['student_id']); ?>!</h1>
        <p>You are logged in. Current theme: <strong><?php echo htmlspecialchars($theme); ?></strong>.</p>
        <div class="actions">
            <form action="logout.php" method="post">
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>
