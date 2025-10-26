<?php
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.id, c.name FROM courses c
        JOIN user_courses uc ON c.id = uc.course_id
        WHERE uc.user_id = $user_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>IFIC Bank E-Learning Portal</title>
    <link rel="stylesheet" href="style.css">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <button id="sidebar-toggle">-</button>
    <h2 class="sidebar-title">IFIC eLearn</h2>
    <a class="active" href="index.php"><i class="fa fa-home"></i><span> Home</span></a>
    <a href="index.php"><i class="fa fa-book"></i><span> My Courses</span></a>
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

    <div class="course-grid">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "
                <div class='course-card'>
                    <a href='course.php?id=".$row['id']."'>".$row['name']."</a>
                    <p style='font-size:14px;color:#555;'>Click to view content</p>
                </div>";
            }
        } else {
            echo "<p>No courses assigned.</p>";
        }
        ?>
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
