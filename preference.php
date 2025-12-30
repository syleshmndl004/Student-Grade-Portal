<?php
session_start();
if (empty($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

$theme = $_COOKIE['theme'] ?? 'light';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = $_POST['theme'] === 'dark' ? 'dark' : 'light';
    setcookie('theme', $selected, time() + 86400 * 30, '/');
    $theme = $selected;
}

$isDark = $theme === 'dark';
$bg = $isDark ? '#111' : '#f7f7f7';
$text = $isDark ? '#f5f5f5' : '#111';
$card = $isDark ? '#1c1c1c' : '#ffffff';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Preferences</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; background: <?php echo $bg; ?>; color: <?php echo $text; ?>; }
        .card { background: <?php echo $card; ?>; padding: 1rem; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); max-width: 600px; }
        nav { margin-bottom: 1rem; display: flex; gap: 1rem; }
        a { color: <?php echo $isDark ? '#8ab4f8' : '#0b5fa4'; ?>; }
        button { padding: 0.4rem 0.75rem; }
    </style>
</head>
<body>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="preference.php">Theme Preference</a>
    </nav>
    <div class="card">
        <h1>Theme Preference</h1>
        <form method="post">
            <label>
                <input type="radio" name="theme" value="light" <?php echo $theme === 'light' ? 'checked' : ''; ?>> Light Mode
            </label>
            <label>
                <input type="radio" name="theme" value="dark" <?php echo $theme === 'dark' ? 'checked' : ''; ?>> Dark Mode
            </label>
            <button type="submit">Save Preference</button>
        </form>
        <p>Current theme: <strong><?php echo htmlspecialchars($theme); ?></strong></p>
    </div>
</body>
</html>
