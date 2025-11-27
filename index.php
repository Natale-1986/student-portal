<?php
session_start();
if(!isset($_SESSION['student_id'])){
    header("Location: login.php"); // redirect if not logged in
    exit;
}

include 'db.php'; // connect to database

$student_id = $_SESSION['student_id'];

// Fetch student name
$sql = "SELECT firstname, secondname, lastname FROM students WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<title>Home</title>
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

<main>
    <section class="section">
       <h3><span class="span">Welcome!</span></h3>
        <p class="welcome-stmt">
            Welcome to the Student Attendance & Grades Viewer. Here you can track your
            attendance record and monitor your academic performance easily.
        </p>
        <div>
            <a class="second-link" href="attendance.php">View Attendance</a>
            <a class="second-link" href="grades.php">View Grades</a>
        </div>
    </section>
</main>


<footer class="footer">
    <p>&copy; 2025 All rights reserved.</p>
</footer>
</body>
</html>
