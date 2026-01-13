<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Submissions - Hellenic International Tech University</title>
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

    // Verify professor owns this course
    $course_query = "SELECT * FROM courses WHERE COURSE_ID = $course_id AND PROFESSOR_USERNAME = '{$_SESSION['username']}'";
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
                    <h1><i class="fas fa-clipboard-check text-primary"></i> Student Submissions</h1>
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

        <?php
        // Get all assignments for this course
        $assignments_query = "SELECT * FROM assignments WHERE COURSE_ID = $course_id ORDER BY CREATED_AT DESC";
        $assignments_result = mysqli_query($conn, $assignments_query);
        
        if (mysqli_num_rows($assignments_result) > 0):
            while ($assignment = mysqli_fetch_assoc($assignments_result)):
                $assignment_id = $assignment['ASSIGNMENT_ID'];
                
                // Get submissions for this assignment
                $submissions_query = "SELECT s.*, u.NAME, u.LASTNAME, u.EMAIL,
                                     g.GRADE, g.GRADED_AT
                                     FROM submissions s
                                     JOIN users u ON s.STUDENT_USERNAME = u.USERNAME
                                     LEFT JOIN grades g ON s.ASSIGNMENT_ID = g.ASSIGNMENT_ID 
                                                        AND s.STUDENT_USERNAME = g.STUDENT_USERNAME
                                     WHERE s.ASSIGNMENT_ID = $assignment_id
                                     ORDER BY s.SUBMITTED_AT DESC";
                $submissions_result = mysqli_query($conn, $submissions_query);
                $submission_count = mysqli_num_rows($submissions_result);
        ?>
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h4><i class="fas fa-file-alt"></i> <?php echo $assignment['TITLE']; ?></h4>
                        <p class="text-muted mb-0">
                            <?php echo $submission_count; ?> submission<?php echo ($submission_count != 1) ? 's' : ''; ?>
                        </p>
                    </div>
                    <?php if ($assignment['DUE_DATE']): ?>
                        <span class="badge bg-info">
                            Due: <?php echo date('M d, Y', strtotime($assignment['DUE_DATE'])); ?>
                        </span>
                    <?php endif; ?>
                </div>
                <hr>
                
                <?php if ($submission_count > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Email</th>
                                    <th>Submitted At</th>
                                    <th>Grade</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($submission = mysqli_fetch_assoc($submissions_result)): ?>
                                    <tr>
                                        <td><?php echo $submission['NAME'] . " " . $submission['LASTNAME']; ?></td>
                                        <td><?php echo $submission['EMAIL']; ?></td>
                                        <td>
                                            <small>
                                                <?php echo date('M d, Y - H:i', strtotime($submission['SUBMITTED_AT'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php if ($submission['GRADE'] !== null): ?>
                                                <span class="badge bg-success"><?php echo $submission['GRADE']; ?>/100</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Not Graded</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="grade_submission.php?submission_id=<?php echo $submission['SUBMISSION_ID']; ?>" 
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> View & Grade
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="no-content">
                        <i class="fas fa-inbox fa-2x mb-2"></i>
                        <p>No submissions yet for this assignment.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php 
            endwhile;
        else:
        ?>
            <div class="dashboard-card">
                <div class="no-content">
                    <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                    <p>You haven't created any assignments for this course yet.</p>
                    <a href="create_assignment.php?course_id=<?php echo $course_id; ?>" class="btn btn-primary mt-2">
                        <i class="fas fa-plus"></i> Create First Assignment
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php mysqli_close($conn); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>