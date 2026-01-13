<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Submission - Hellenic International Tech University</title>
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

    $submission_id = $_GET['submission_id'] ?? 0;
    
    if ($submission_id == 0) {
        header("Location: dashboard.php");
        exit();
    }

    // Connect to database
    $conn = mysqli_connect("localhost", "root", "", "college_system");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get submission details with student and assignment info
    $submission_query = "SELECT s.*, 
                         u.NAME as STUDENT_NAME, u.LASTNAME as STUDENT_LASTNAME, u.EMAIL,
                         a.TITLE as ASSIGNMENT_TITLE, a.DESCRIPTION as ASSIGNMENT_DESC, a.DUE_DATE,
                         c.COURSE_NAME, c.COURSE_CODE, c.COURSE_ID,
                         g.GRADE, g.GRADE_ID
                         FROM submissions s
                         JOIN users u ON s.STUDENT_USERNAME = u.USERNAME
                         JOIN assignments a ON s.ASSIGNMENT_ID = a.ASSIGNMENT_ID
                         JOIN courses c ON a.COURSE_ID = c.COURSE_ID
                         LEFT JOIN grades g ON s.ASSIGNMENT_ID = g.ASSIGNMENT_ID 
                                            AND s.STUDENT_USERNAME = g.STUDENT_USERNAME
                         WHERE s.SUBMISSION_ID = $submission_id 
                         AND c.PROFESSOR_USERNAME = '{$_SESSION['username']}'";
    $submission_result = mysqli_query($conn, $submission_query);
    
    if (mysqli_num_rows($submission_result) == 0) {
        header("Location: dashboard.php");
        exit();
    }
    
    $submission = mysqli_fetch_assoc($submission_result);

    // Handle grading form submission
    $error = "";
    $success = "";
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $grade = $_POST['grade'] ?? '';
        $assignment_id = $submission['ASSIGNMENT_ID'];
        $student_username = $submission['STUDENT_USERNAME'];
        $course_id = $submission['COURSE_ID'];
        
        if (empty($grade) || !is_numeric($grade)) {
            $error = "Please enter a valid grade";
        } elseif ($grade < 0 || $grade > 100) {
            $error = "Grade must be between 0 and 100";
        } else {
            // Check if grade already exists
            if ($submission['GRADE_ID']) {
                // Update existing grade
                $sql = "UPDATE grades SET GRADE = $grade, GRADED_AT = NOW() 
                        WHERE GRADE_ID = {$submission['GRADE_ID']}";
            } else {
                // Insert new grade
                $sql = "INSERT INTO grades (COURSE_ID, STUDENT_USERNAME, ASSIGNMENT_ID, GRADE) 
                        VALUES ($course_id, '$student_username', $assignment_id, $grade)";
            }
            
            if (mysqli_query($conn, $sql)) {
                $success = "Grade saved successfully!";
                // Refresh submission data
                $submission_result = mysqli_query($conn, $submission_query);
                $submission = mysqli_fetch_assoc($submission_result);
            } else {
                $error = "Error saving grade: " . mysqli_error($conn);
            }
        }
    }
    ?>

    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-check-circle text-primary"></i> Grade Submission</h1>
                    <p class="text-muted mb-0">
                        <?php echo $submission['COURSE_NAME']; ?> (<?php echo $submission['COURSE_CODE']; ?>)
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="view_submissions.php?course_id=<?php echo $submission['COURSE_ID']; ?>" 
                       class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left"></i> Back to Submissions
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

        <!-- Student and Assignment Info -->
        <div class="dashboard-card">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-user-graduate"></i> Student Information</h5>
                    <p class="mb-1"><strong>Name:</strong> <?php echo $submission['STUDENT_NAME'] . " " . $submission['STUDENT_LASTNAME']; ?></p>
                    <p class="mb-1"><strong>Email:</strong> <?php echo $submission['EMAIL']; ?></p>
                    <p class="mb-1"><strong>Submitted:</strong> <?php echo date('M d, Y - H:i', strtotime($submission['SUBMITTED_AT'])); ?></p>
                </div>
                <div class="col-md-6">
                    <h5><i class="fas fa-tasks"></i> Assignment Information</h5>
                    <p class="mb-1"><strong>Title:</strong> <?php echo $submission['ASSIGNMENT_TITLE']; ?></p>
                    <?php if ($submission['DUE_DATE']): ?>
                        <p class="mb-1">
                            <strong>Due Date:</strong> <?php echo date('M d, Y', strtotime($submission['DUE_DATE'])); ?>
                            <?php 
                            $late = strtotime($submission['SUBMITTED_AT']) > strtotime($submission['DUE_DATE']);
                            if ($late) {
                                echo '<span class="badge bg-warning ms-2">Late Submission</span>';
                            }
                            ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Assignment Instructions (if any) -->
        <?php if (!empty($submission['ASSIGNMENT_DESC'])): ?>
        <div class="dashboard-card">
            <h5><i class="fas fa-info-circle"></i> Assignment Instructions</h5>
            <p class="text-muted"><?php echo nl2br($submission['ASSIGNMENT_DESC']); ?></p>
        </div>
        <?php endif; ?>

        <!-- Student Submission -->
        <div class="dashboard-card">
            <h5><i class="fas fa-file-alt"></i> Student's Submission</h5>
            <hr>
            <div class="submission-content" style="background: #f8f9fa; padding: 20px; border-radius: 8px; white-space: pre-wrap;">
                <?php echo htmlspecialchars($submission['SUBMISSION_TEXT']); ?>
            </div>
        </div>

        <!-- Grading Section -->
        <div class="dashboard-card">
            <h5><i class="fas fa-star"></i> Grade This Submission</h5>
            <hr>
            
            <?php if ($submission['GRADE']): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    Current Grade: <strong><?php echo $submission['GRADE']; ?>/100</strong>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="row align-items-end">
                    <div class="col-md-4 mb-3">
                        <label for="grade" class="form-label">Grade (0-100) *</label>
                        <input type="number" class="form-control" id="grade" name="grade" 
                               min="0" max="100" step="0.01"
                               value="<?php echo $submission['GRADE'] ?? ''; ?>"
                               placeholder="Enter grade" required>
                    </div>
                    <div class="col-md-8 mb-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> 
                            <?php echo $submission['GRADE'] ? 'Update Grade' : 'Save Grade'; ?>
                        </button>
                        <a href="view_submissions.php?course_id=<?php echo $submission['COURSE_ID']; ?>" 
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php mysqli_close($conn); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
