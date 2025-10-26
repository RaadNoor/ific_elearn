<?php
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$course_id = $_GET['id'];

$sql = "SELECT c.name, c.content FROM courses c
        JOIN user_courses uc ON c.id = uc.course_id
        WHERE uc.user_id=$user_id AND c.id=$course_id";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("<p style='text-align:center; color:red;'>You are not registered for this course!</p>");
}

$course = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $course['name']; ?> - IFIC E-Learning</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="sidebar">
    <button id="sidebar-toggle">-</button>
    <h2 class="sidebar-title">IFIC Portal</h2>
    <a href="index.php"><i class="fa fa-home"></i><span> Home</span></a>
    <a class="active" href="index.php"><i class="fa fa-book"></i><span> My Courses</span></a>
    <a href="logout.php"><i class="fa fa-sign-out-alt"></i><span> Logout</span></a>
</div>

<div class="main-content">
    <header>
        <div class="brand">
            <img src="assets/ific_logo.png" alt="IFIC Bank">
            <h1>E-Learning Portal</h1>
        </div>

        <!-- Profile Icon -->
        <div class="profile-icon">
            <a href="profile.php"><i class="fa fa-user-circle"></i></a>
        </div>
    </header>

    <div class="course-content">
        <h2><?php echo $course['name']; ?></h2>
        <p><?php echo nl2br($course['content']); ?></p>
        <a class="back-link" href="index.php">← Back to Courses</a>
    </div>
</div>

<script>
const toggleBtn = document.getElementById('sidebar-toggle');
const sidebar = document.querySelector('.sidebar');

toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    toggleBtn.textContent = sidebar.classList.contains('collapsed') ? '+' : '-';
});
</script>

</body>
</html>
