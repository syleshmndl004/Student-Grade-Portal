<?php
session_start();
require_once __DIR__ . '/db.php';

if (!empty($_SESSION['logged_in'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = trim($_POST['student_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($studentId === '' || $password === '') {
        $errors[] = 'Student ID and password are required.';
    } else {
        $stmt = $mysqli->prepare('SELECT id, full_name, password_hash FROM students WHERE student_id = ?');
        if ($stmt) {
            $stmt->bind_param('s', $studentId);
            $stmt->execute();
            $stmt->bind_result($id, $fullName, $passwordHash);
            if ($stmt->fetch() && password_verify($password, $passwordHash)) {
                $_SESSION['logged_in'] = true;
                $_SESSION['student_id'] = $studentId;
                $_SESSION['full_name'] = $fullName;
                header('Location: dashboard.php');
                exit;
            } else {
                $errors[] = 'Invalid credentials.';
            }
            $stmt->close();
        } else {
            $errors[] = 'Unable to prepare statement.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        form { max-width: 400px; display: grid; gap: 0.75rem; }
        label { display: block; }
        input { width: 100%; padding: 0.5rem; }
        .error { color: red; }
        a { color: #0366d6; }
    </style>
</head>
<body>
    <h1>Student Login</h1>
    <?php if ($errors): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <div><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post">
        <div>
            <label for="student_id">Student ID</label>
            <input type="text" id="student_id" name="student_id" required>
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>
    <p>New user? <a href="register.php">Register</a></p>
</body>
</html>
