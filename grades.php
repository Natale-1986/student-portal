<?php
session_start();
if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}
include 'db.php';

$student_id = $_SESSION['student_id'];
$sql = "SELECT subject, assignment, midterm, final, (assignment+midterm+final) AS total 
        FROM grades WHERE student_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<title>Grades</title>
</head>
<body>
<header>
    <h1 class="student-att">Student Attendance & Grades Viewer</h1>
    <nav class="nav-bar">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="attendance.php">Attendance</a></li>
            <li><a href="grades.php">Grades</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="section">
    <h3>View Grades</h3>
    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Assignment</th>
                <th>Midterm</th>
                <th>Final</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['subject'] ?></td>
                <td><?= $row['assignment'] ?></td>
                <td><?= $row['midterm'] ?></td>
                <td><?= $row['final'] ?></td>
                <td><?= $row['total'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</main>

<footer class="footer">
    <p>&copy; 2025 All rights reserved.</p>
</footer>
</body>
</html>
