<?php
session_start();
require_once __DIR__ . '/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = trim($_POST['student_id'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($studentId === '' || $fullName === '' || $password === '') {
        $errors[] = 'All fields are required.';
    }

    if (!$errors) {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $mysqli->prepare('INSERT INTO students (student_id, full_name, password_hash) VALUES (?, ?, ?)');
        if ($stmt === false) {
            $errors[] = 'Unable to prepare statement.';
        } else {
            $stmt->bind_param('sss', $studentId, $fullName, $hashed);
            if ($stmt->execute()) {
                header('Location: login.php');
                exit;
            } else {
                // Most likely duplicate student_id
                $errors[] = 'Could not register student. Student ID may already exist.';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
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
    <h1>Student Registration</h1>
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
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" required>
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Register</button>
    </form>
    <p>Already registered? <a href="login.php">Login</a></p>
</body>
</html>
