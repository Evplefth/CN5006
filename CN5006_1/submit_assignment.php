<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Assignment - Hellenic International Tech University</title>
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

    // Get assignment and course information
    $assignment_query = "SELECT a.*, c.COURSE_NAME, c.COURSE_CODE, c.COURSE_ID
                        FROM assignments a 
                        JOIN courses c ON a.COURSE_ID = c.COURSE_ID 
                        WHERE a.ASSIGNMENT_ID = $assignment_id";
    $assignment_result = mysqli_query($conn, $assignment_query);
    
    if (mysqli_num_rows($assignment_result) == 0) {
        header("Location: dashboard.php");
        exit();
    }
    
    $assignment = mysqli_fetch_assoc($assignment_result);

    // Check if student has already submitted
    $username = $_SESSION['username'];
    $check_submission = "SELECT * FROM submissions WHERE ASSIGNMENT_ID = $assignment_id AND STUDENT_USERNAME = '$username'";
    $submission_result = mysqli_query($conn, $check_submission);
    $already_submitted = mysqli_num_rows($submission_result) > 0;

    // Handle form submission
    $error = "";
    $success = "";
    
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !$already_submitted) {
        $submission_text = trim($_POST['submission_text'] ?? '');
        
        if (empty($submission_text)) {
            $error = "Submission text cannot be empty";
        } else {
            $sql = "INSERT INTO submissions (ASSIGNMENT_ID, STUDENT_USERNAME, SUBMISSION_TEXT) 
                    VALUES ($assignment_id, '$username', '$submission_text')";
            
            if (mysqli_query($conn, $sql)) {
                $success = "Assignment submitted successfully!";
                $already_submitted = true;
            } else {
                $error = "Error submitting assignment: " . mysqli_error($conn);
            }
        }
    }
    ?>

    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-upload text-primary"></i> Submit Assignment</h1>
                    <p class="text-muted mb-0">
                        <?php echo $assignment['COURSE_NAME']; ?> (<?php echo $assignment['COURSE_CODE']; ?>)
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="view_assignments.php?course_id=<?php echo $assignment['COURSE_ID']; ?>" 
                       class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left"></i> Back to Assignments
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
                <a href="view_assignments.php?course_id=<?php echo $assignment['COURSE_ID']; ?>" class="alert-link">
                    Go back to assignments
                </a>
            </div>
        <?php endif; ?>

        <!-- Assignment Details -->
        <div class="dashboard-card">
            <h3><i class="fas fa-file-alt"></i> <?php echo $assignment['TITLE']; ?></h3>
            <hr>
            
            <?php if (!empty($assignment['DESCRIPTION'])): ?>
                <div class="mb-3">
                    <h5>Instructions:</h5>
                    <p class="text-muted"><?php echo nl2br($assignment['DESCRIPTION']); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($assignment['DUE_DATE']): ?>
                <div class="mb-3">
                    <strong><i class="fas fa-calendar"></i> Due Date:</strong> 
                    <?php 
                    $due_date = date('M d, Y', strtotime($assignment['DUE_DATE']));
                    $is_overdue = strtotime($assignment['DUE_DATE']) < time();
                    
                    if ($is_overdue && !$already_submitted) {
                        echo '<span class="text-danger">' . $due_date . ' (Overdue)</span>';
                    } else {
                        echo $due_date;
                    }
                    ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Submission Form or Already Submitted Message -->
        <?php if ($already_submitted): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> 
                You have already submitted this assignment. 
                <a href="view_submission.php?assignment_id=<?php echo $assignment_id; ?>">View your submission</a>
            </div>
        <?php else: ?>
            <div class="dashboard-card">
                <h3><i class="fas fa-pencil-alt"></i> Your Submission</h3>
                <hr>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="submission_text" class="form-label">
                            Write your answer / solution here *
                        </label>
                        <textarea class="form-control" id="submission_text" name="submission_text" 
                                  rows="15" required 
                                  placeholder="Type your submission here...&#10;&#10;You can include:&#10;- Your answer to the questions&#10;- Code snippets&#10;- Explanations&#10;- Any relevant information"></textarea>
                        <small class="text-muted">
                            Make sure to review your submission before submitting. 
                            You cannot edit after submission.
                        </small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Assignment
                        </button>
                        <a href="view_assignments.php?course_id=<?php echo $assignment['COURSE_ID']; ?>" 
                           class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <?php mysqli_close($conn); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Warn user before leaving if they have unsaved changes
        let formModified = false;
        const textarea = document.getElementById('submission_text');
        
        if (textarea) {
            textarea.addEventListener('input', function() {
                formModified = true;
            });

            window.addEventListener('beforeunload', function(e) {
                if (formModified && textarea.value.trim() !== '') {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });

            // Reset flag when form is submitted
            document.querySelector('form')?.addEventListener('submit', function() {
                formModified = false;
            });
        }
    </script>
</body>
</html>
