<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE id=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $id, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['student_id'] = $id;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid ID or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<title>Login</title>
</head>
<body>
<header>
    <h1 class="student-att">Student Attendance & Grades Viewer</h1>
</header>
<main class="login-box">
    <?php if(isset($error)) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>
    <form method="POST">
        <label class="label" for="id">ID Number:</label>
        <input type="text" name="id" id="id" required>

        <label class="label" for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <button class="btn" type="submit">Login</button>
    </form>
</main>
<footer class="footer">
    <p>&copy; 2025 All rights reserved.</p>
</footer>
</body>
</html>
