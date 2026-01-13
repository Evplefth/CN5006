<?php
session_start();

// Check if user is logged in and is a professor
if (!isset($_SESSION['username']) || $_SESSION['type'] != 2) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_name = trim($_POST['course_name'] ?? '');
    $course_code = trim($_POST['course_code'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $professor_username = $_SESSION['username'];
    
    // Validate input
    if (empty($course_name) || empty($course_code)) {
        $_SESSION['error'] = "Course name and code are required";
        header("Location: dashboard.php");
        exit();
    }
    
    // Connect to database
    $conn = mysqli_connect("localhost", "root", "", "college_system");
    
    if ($conn->connect_error) {
        $_SESSION['error'] = "Database connection failed";
        header("Location: dashboard.php");
        exit();
    }
    
    // Check if course code already exists
    $check_query = "SELECT COURSE_ID FROM courses WHERE COURSE_CODE = '$course_code'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "Course code already exists. Please choose a different code.";
        mysqli_close($conn);
        header("Location: dashboard.php");
        exit();
    }
    
    // Insert new course
    $sql = "INSERT INTO courses (COURSE_NAME, COURSE_CODE, PROFESSOR_USERNAME, DESCRIPTION) 
            VALUES ('$course_name', '$course_code', '$professor_username', '$description')";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Course created successfully!";
    } else {
        $_SESSION['error'] = "Error creating course: " . mysqli_error($conn);
    }
    
    mysqli_close($conn);
    header("Location: dashboard.php");
    exit();
}
?>
