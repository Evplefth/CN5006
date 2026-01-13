<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Assignments - Hellenic International Tech University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashboard-style.css">
</head>
<body>
    <?php
    session_start();

    // Check if user is logged in and is a student
    if (!isset($_SESSION['username']) || $_SESSION['type'] != 1) {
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
    $course_query = "SELECT c.*, u.NAME, u.LASTNAME 
                     FROM courses c 
                     JOIN users u ON c.PROFESSOR_USERNAME = u.USERNAME 
                     WHERE c.COURSE_ID = $course_id";
    $course_result = mysqli_query($conn, $course_query);
    
    if (mysqli_num_rows($course_result) == 0) {
        header("Location: dashboard.php");
        exit();
    }
    
    $course = mysqli_fetch_assoc($course_result);
    ?>

    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-tasks text-primary"></i> <?php echo $course['COURSE_NAME']; ?></h1>
                    <p class="text-muted mb-0">
                        <strong>Code:</strong> <?php echo $course['COURSE_CODE']; ?> | 
                        <strong>Professor:</strong> <?php echo $course['NAME'] . " " . $course['LASTNAME']; ?>
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Course Description -->
        <?php if (!empty($course['DESCRIPTION'])): ?>
        <div class="dashboard-card">
            <h4><i class="fas fa-info-circle"></i> Course Description</h4>
            <p class="text-muted"><?php echo $course['DESCRIPTION']; ?></p>
        </div>
        <?php endif; ?>

        <!-- Assignments List -->
        <div class="dashboard-card">
            <h3><i class="fas fa-clipboard-list"></i> Assignments</h3>
            <hr>
            <?php
            $username = $_SESSION['username'];
            $assignments_query = "SELECT a.*, 
                                 (SELECT COUNT(*) FROM submissions s WHERE s.ASSIGNMENT_ID = a.ASSIGNMENT_ID AND s.STUDENT_USERNAME = '$username') as submitted
                                 FROM assignments a 
                                 WHERE a.COURSE_ID = $course_id 
                                 ORDER BY a.DUE_DATE ASC, a.CREATED_AT DESC";
            $assignments_result = mysqli_query($conn, $assignments_query);
            
            if (mysqli_num_rows($assignments_result) > 0):
                while ($assignment = mysqli_fetch_assoc($assignments_result)):
                    $has_submitted = $assignment['submitted'] > 0;
                    $is_overdue = false;
                    
                    if ($assignment['DUE_DATE'] && !$has_submitted) {
                        $is_overdue = strtotime($assignment['DUE_DATE']) < time();
                    }
            ?>
                <div class="assignment-item">
                    <div class="row align-items-center">
                        <div class="col-md-9">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="mb-0"><?php echo $assignment['TITLE']; ?></h5>
                                <?php if ($has_submitted): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check"></i> Submitted
                                    </span>
                                <?php elseif ($is_overdue): ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-exclamation-triangle"></i> Overdue
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (!empty($assignment['DESCRIPTION'])): ?>
                                <p class="text-muted mb-2"><?php echo nl2br($assignment['DESCRIPTION']); ?></p>
                            <?php endif; ?>
                            
                            <div class="d-flex gap-3">
                                <?php if ($assignment['DUE_DATE']): ?>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i> 
                                        Due: <?php echo date('M d, Y', strtotime($assignment['DUE_DATE'])); ?>
                                    </small>
                                <?php endif; ?>
                                <small class="text-muted">
                                    <i class="fas fa-plus-circle"></i> 
                                    Created: <?php echo date('M d, Y', strtotime($assignment['CREATED_AT'])); ?>
                                </small>
                            </div>
                        </div>
                        <div class="col-md-3 text-end">
                            <?php if (!$has_submitted): ?>
                                <a href="submit_assignment.php?assignment_id=<?php echo $assignment['ASSIGNMENT_ID']; ?>" 
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-upload"></i> Submit
                                </a>
                            <?php else: ?>
                                <a href="view_submission.php?assignment_id=<?php echo $assignment['ASSIGNMENT_ID']; ?>" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i> View Submission
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php 
                endwhile;
            else:
            ?>
                <div class="no-content">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>No assignments available for this course yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php mysqli_close($conn); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
