<?php
session_start();
if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}
include 'db.php';

$student_id = $_SESSION['student_id'];
$sql = "SELECT date, subject, status FROM attendance WHERE student_id=? ORDER BY date DESC";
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
<title>Attendance</title>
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
    <h3>View Attendance</h3>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Subject</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['date'] ?></td>
                <td><?= $row['subject'] ?></td>
                <td class="<?= strtolower($row['status']) ?>"><?= $row['status'] ?></td>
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
