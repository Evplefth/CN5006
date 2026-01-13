<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Assignment - Hellenic International Tech University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashboard-style.css">
</head>
<body>
    <?php
    session_start();

    // Check if user is logged in and is a professor
    if (!isset($_SESSION['username']) || $_SESSION['type'] != 2) {
        header("Location: dashboard.php");
        exit();
    }

    $course_id = $_GET['course_id'] ?? 0;
    
    if ($course_id == 0) {
        header("Location: dashboard.php");
        exit();
    }

    // Connect to database
    $conn = mysqli_connect("localhost", "root", "", "college_system");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get course information
    $course_query = "SELECT * FROM courses WHERE COURSE_ID = $course_id AND PROFESSOR_USERNAME = '{$_SESSION['username']}'";
    $course_result = mysqli_query($conn, $course_query);
    
    if (mysqli_num_rows($course_result) == 0) {
        header("Location: dashboard.php");
        exit();
    }
    
    $course = mysqli_fetch_assoc($course_result);

    // Handle form submission
    $error = "";
    $success = "";
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $due_date = $_POST['due_date'] ?? '';
        
        if (empty($title)) {
            $error = "Assignment title is required";
        } else {
            $sql = "INSERT INTO assignments (COURSE_ID, TITLE, DESCRIPTION, DUE_DATE) 
                    VALUES ($course_id, '$title', '$description', " . 
                    (empty($due_date) ? "NULL" : "'$due_date'") . ")";
            
            if (mysqli_query($conn, $sql)) {
                $success = "Assignment created successfully!";
                $title = "";
                $description = "";
                $due_date = "";
            } else {
                $error = "Error creating assignment: " . mysqli_error($conn);
            }
        }
    }
    ?>

    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-plus-circle text-primary"></i> Create Assignment</h1>
                    <p class="text-muted mb-0">
                        Course: <?php echo $course['COURSE_NAME']; ?> (<?php echo $course['COURSE_CODE']; ?>)
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Display Messages -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <!-- Create Assignment Form -->
        <div class="dashboard-card">
            <h3><i class="fas fa-file-alt"></i> Assignment Details</h3>
            <hr>
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="title" class="form-label">Assignment Title *</label>
                    <input type="text" class="form-control" id="title" name="title" 
                           placeholder="e.g., Week 1 Exercise - HTML Basics" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5"
                              placeholder="Provide detailed instructions for the assignment..."></textarea>
                </div>

                <div class="mb-3">
                    <label for="due_date" class="form-label">Due Date (Optional)</label>
                    <input type="date" class="form-control" id="due_date" name="due_date">
                    <small class="text-muted">Leave empty if there's no specific due date</small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Assignment
                </button>
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </form>
        </div>

        <!-- Existing Assignments -->
        <div class="dashboard-card">
            <h3><i class="fas fa-list"></i> Existing Assignments for this Course</h3>
            <hr>
            <?php
            $assignments_query = "SELECT * FROM assignments WHERE COURSE_ID = $course_id ORDER BY CREATED_AT DESC";
            $assignments_result = mysqli_query($conn, $assignments_query);
            
            if (mysqli_num_rows($assignments_result) > 0):
                while ($assignment = mysqli_fetch_assoc($assignments_result)):
            ?>
                <div class="assignment-item">
                    <h5><?php echo $assignment['TITLE']; ?></h5>
                    <p class="text-muted mb-2"><?php echo $assignment['DESCRIPTION']; ?></p>
                    <small class="text-muted">
                        <i class="fas fa-calendar"></i> 
                        <?php 
                        if ($assignment['DUE_DATE']) {
                            echo "Due: " . date('M d, Y', strtotime($assignment['DUE_DATE']));
                        } else {
                            echo "No due date";
                        }
                        ?>
                    </small>
                </div>
            <?php 
                endwhile;
            else:
            ?>
                <div class="no-content">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>No assignments created yet for this course.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php mysqli_close($conn); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
