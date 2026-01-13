<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Submission - Hellenic International Tech University</title>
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

    $assignment_id = $_GET['assignment_id'] ?? 0;
    
    if ($assignment_id == 0) {
        header("Location: dashboard.php");
        exit();
    }

    // Connect to database
    $conn = mysqli_connect("localhost", "root", "", "college_system");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $username = $_SESSION['username'];

    // Get submission details
    $submission_query = "SELECT s.*, 
                         a.TITLE as ASSIGNMENT_TITLE, a.DESCRIPTION as ASSIGNMENT_DESC, a.DUE_DATE,
                         c.COURSE_NAME, c.COURSE_CODE, c.COURSE_ID,
                         u.NAME as PROFESSOR_NAME, u.LASTNAME as PROFESSOR_LASTNAME,
                         g.GRADE
                         FROM submissions s
                         JOIN assignments a ON s.ASSIGNMENT_ID = a.ASSIGNMENT_ID
                         JOIN courses c ON a.COURSE_ID = c.COURSE_ID
                         JOIN users u ON c.PROFESSOR_USERNAME = u.USERNAME
                         LEFT JOIN grades g ON s.ASSIGNMENT_ID = g.ASSIGNMENT_ID 
                                            AND s.STUDENT_USERNAME = g.STUDENT_USERNAME
                         WHERE s.ASSIGNMENT_ID = $assignment_id 
                         AND s.STUDENT_USERNAME = '$username'";
    $submission_result = mysqli_query($conn, $submission_query);
    
    if (mysqli_num_rows($submission_result) == 0) {
        header("Location: dashboard.php");
        exit();
    }
    
    $submission = mysqli_fetch_assoc($submission_result);
    ?>

    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-file-alt text-primary"></i> My Submission</h1>
                    <p class="text-muted mb-0">
                        <?php echo $submission['COURSE_NAME']; ?> (<?php echo $submission['COURSE_CODE']; ?>)
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="view_assignments.php?course_id=<?php echo $submission['COURSE_ID']; ?>" 
                       class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left"></i> Back to Assignments
                    </a>
                </div>
            </div>
        </div>

        <!-- Grade Status (if graded) -->
        <?php if ($submission['GRADE'] !== null): ?>
        <div class="alert alert-success">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-0">
                        <i class="fas fa-star"></i> Your Grade: <?php echo $submission['GRADE']; ?>/100
                    </h5>
                </div>
                <div class="col-md-4 text-end">
                    <?php
                    $grade = $submission['GRADE'];
                    if ($grade >= 90) {
                        echo '<span class="badge bg-success" style="font-size: 1rem;">Excellent!</span>';
                    } elseif ($grade >= 80) {
                        echo '<span class="badge bg-info" style="font-size: 1rem;">Very Good</span>';
                    } elseif ($grade >= 70) {
                        echo '<span class="badge bg-primary" style="font-size: 1rem;">Good</span>';
                    } elseif ($grade >= 60) {
                        echo '<span class="badge bg-warning" style="font-size: 1rem;">Passing</span>';
                    } else {
                        echo '<span class="badge bg-danger" style="font-size: 1rem;">Needs Improvement</span>';
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-warning">
            <i class="fas fa-clock"></i> Your submission is pending review by your professor.
        </div>
        <?php endif; ?>

        <!-- Assignment Details -->
        <div class="dashboard-card">
            <h5><i class="fas fa-tasks"></i> Assignment: <?php echo $submission['ASSIGNMENT_TITLE']; ?></h5>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-1">
                        <strong>Professor:</strong> 
                        <?php echo $submission['PROFESSOR_NAME'] . " " . $submission['PROFESSOR_LASTNAME']; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Submitted:</strong> 
                        <?php echo date('M d, Y - H:i', strtotime($submission['SUBMITTED_AT'])); ?>
                    </p>
                </div>
                <div class="col-md-6">
                    <?php if ($submission['DUE_DATE']): ?>
                        <p class="mb-1">
                            <strong>Due Date:</strong> 
                            <?php echo date('M d, Y', strtotime($submission['DUE_DATE'])); ?>
                            <?php 
                            $late = strtotime($submission['SUBMITTED_AT']) > strtotime($submission['DUE_DATE']);
                            if ($late) {
                                echo '<span class="badge bg-warning ms-2">Late</span>';
                            } else {
                                echo '<span class="badge bg-success ms-2">On Time</span>';
                            }
                            ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!empty($submission['ASSIGNMENT_DESC'])): ?>
                <hr>
                <h6>Instructions:</h6>
                <p class="text-muted"><?php echo nl2br($submission['ASSIGNMENT_DESC']); ?></p>
            <?php endif; ?>
        </div>

        <!-- Your Submission -->
        <div class="dashboard-card">
            <h5><i class="fas fa-file-text"></i> Your Submission</h5>
            <hr>
            <div class="submission-content" style="background: #f8f9fa; padding: 20px; border-radius: 8px; white-space: pre-wrap;">
                <?php echo htmlspecialchars($submission['SUBMISSION_TEXT']); ?>
            </div>
        </div>
    </div>

    <?php mysqli_close($conn); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
