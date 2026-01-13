<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Hellenic International Tech University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashboard-style.css">
</head>
<body>
    <?php
    session_start();

    // Check if user is logged in
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }

    // Get user information from session
    $username = $_SESSION['username'];
    $name = $_SESSION['name'];
    $lastname = $_SESSION['lastname'];
    $type = $_SESSION['type']; // 1 = Student, 2 = Professor

    // Connect to database
    $conn = mysqli_connect("localhost", "root", "", "college_system");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    ?>

    <div class="dashboard-container">
       
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-graduation-cap text-primary"></i> Welcome, <?php echo $name . " " . $lastname; ?>!</h1>
                    <p class="text-muted mb-0">
                        <?php echo ($type == 1) ? "Student Dashboard" : "Professor Dashboard"; ?>
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="profile.php" class="btn btn-outline-primary me-2">
                        <i class="fas fa-user"></i> Profile
                    </a>
                    <a href="logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <?php if ($type == 2): // PROFESSOR  ?>
            
            <!-- Professor: Create Course Section -->
            <div class="dashboard-card">
                <h3><i class="fas fa-plus-circle"></i> Create New Course</h3>
                <hr>
                <form method="POST" action="create_course.php">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Name</label>
                            <input type="text" class="form-control" name="course_name" placeholder="e.g., Web Development" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Code</label>
                            <input type="text" class="form-control" name="course_code" placeholder="e.g., CN5006" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Brief description of the course"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Course
                    </button>
                </form>
            </div>

            <!-- Professor: My Courses -->
            <div class="dashboard-card">
                <h3><i class="fas fa-book"></i> My Courses</h3>
                <hr>
                <?php
                $courses_query = "SELECT * FROM courses WHERE PROFESSOR_USERNAME = '$username' ORDER BY CREATED_AT DESC";
                $courses_result = mysqli_query($conn, $courses_query);
                
                if (mysqli_num_rows($courses_result) > 0):
                    while ($course = mysqli_fetch_assoc($courses_result)):
                        // Count assignments for this course
                        $course_id = $course['COURSE_ID'];
                        $assignments_count_query = "SELECT COUNT(*) as count FROM assignments WHERE COURSE_ID = $course_id";
                        $assignments_count_result = mysqli_query($conn, $assignments_count_query);
                        $assignments_count = mysqli_fetch_assoc($assignments_count_result)['count'];
                ?>
                    <div class="course-card">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5><?php echo $course['COURSE_NAME']; ?></h5>
                                <p class="text-muted mb-0">
                                    <strong>Code:</strong> <?php echo $course['COURSE_CODE']; ?>
                                </p>
                                <p class="text-muted"><?php echo $course['DESCRIPTION']; ?></p>
                                <span class="assignment-badge">
                                    <?php echo $assignments_count; ?> Assignment<?php echo ($assignments_count != 1) ? 's' : ''; ?>
                                </span>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="create_assignment.php?course_id=<?php echo $course['COURSE_ID']; ?>" 
                                   class="btn btn-sm btn-primary mb-2">
                                    <i class="fas fa-plus"></i> Add Assignment
                                </a>
                                <a href="view_submissions.php?course_id=<?php echo $course['COURSE_ID']; ?>" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> View Submissions
                                </a>
                            </div>
                        </div>
                    </div>
                <?php 
                    endwhile;
                else:
                ?>
                    <div class="no-content">
                        <i class="fas fa-book-open fa-3x mb-3"></i>
                        <p>You haven't created any courses yet. Create your first course above!</p>
                    </div>
                <?php endif; ?>
            </div>

        <?php else: // STUDENT  ?>
            
            <!-- Student: Available Courses -->
            <div class="dashboard-card">
                <h3><i class="fas fa-book-open"></i> Available Courses</h3>
                <hr>
                <?php
                $courses_query = "SELECT c.*, u.NAME, u.LASTNAME 
                                 FROM courses c 
                                 JOIN users u ON c.PROFESSOR_USERNAME = u.USERNAME 
                                 ORDER BY c.CREATED_AT DESC";
                $courses_result = mysqli_query($conn, $courses_query);
                
                if (mysqli_num_rows($courses_result) > 0):
                    while ($course = mysqli_fetch_assoc($courses_result)):
                        // Count assignments for this course
                        $course_id = $course['COURSE_ID'];
                        $assignments_count_query = "SELECT COUNT(*) as count FROM assignments WHERE COURSE_ID = $course_id";
                        $assignments_count_result = mysqli_query($conn, $assignments_count_query);
                        $assignments_count = mysqli_fetch_assoc($assignments_count_result)['count'];
                ?>
                    <div class="course-card">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5><?php echo $course['COURSE_NAME']; ?></h5>
                                <p class="professor-name">
                                    <i class="fas fa-chalkboard-teacher"></i> 
                                    Professor: <?php echo $course['NAME'] . " " . $course['LASTNAME']; ?>
                                </p>
                                <p class="text-muted mb-0">
                                    <strong>Code:</strong> <?php echo $course['COURSE_CODE']; ?>
                                </p>
                                <p class="text-muted"><?php echo $course['DESCRIPTION']; ?></p>
                                <span class="assignment-badge">
                                    <?php echo $assignments_count; ?> Assignment<?php echo ($assignments_count != 1) ? 's' : ''; ?>
                                </span>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="view_assignments.php?course_id=<?php echo $course['COURSE_ID']; ?>" 
                                   class="btn btn-primary">
                                    <i class="fas fa-tasks"></i> View Assignments
                                </a>
                            </div>
                        </div>
                    </div>
                <?php 
                    endwhile;
                else:
                ?>
                    <div class="no-content">
                        <i class="fas fa-book-open fa-3x mb-3"></i>
                        <p>No courses available yet. Check back later!</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Student: My Recent Submissions -->
            <div class="dashboard-card">
                <h3><i class="fas fa-file-upload"></i> My Recent Submissions</h3>
                <hr>
                <?php
                $submissions_query = "SELECT s.*, a.TITLE, c.COURSE_NAME, c.COURSE_CODE, g.GRADE
                                     FROM submissions s
                                     JOIN assignments a ON s.ASSIGNMENT_ID = a.ASSIGNMENT_ID
                                     JOIN courses c ON a.COURSE_ID = c.COURSE_ID
                                     LEFT JOIN grades g ON s.SUBMISSION_ID = g.ASSIGNMENT_ID AND g.STUDENT_USERNAME = s.STUDENT_USERNAME
                                     WHERE s.STUDENT_USERNAME = '$username'
                                     ORDER BY s.SUBMITTED_AT DESC
                                     LIMIT 5";
                $submissions_result = mysqli_query($conn, $submissions_query);
                
                if (mysqli_num_rows($submissions_result) > 0):
                    while ($submission = mysqli_fetch_assoc($submissions_result)):
                ?>
                    <div class="assignment-item">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6><?php echo $submission['TITLE']; ?></h6>
                                <p class="text-muted mb-0">
                                    <small>
                                        <strong><?php echo $submission['COURSE_CODE']; ?>:</strong> 
                                        <?php echo $submission['COURSE_NAME']; ?>
                                    </small>
                                </p>
                                <p class="text-muted mb-0">
                                    <small>
                                        <i class="fas fa-clock"></i> 
                                        Submitted: <?php echo date('M d, Y - H:i', strtotime($submission['SUBMITTED_AT'])); ?>
                                    </small>
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <?php if ($submission['GRADE']): ?>
                                    <span class="badge bg-success">Grade: <?php echo $submission['GRADE']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Pending</span>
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
                        <p>You haven't submitted any assignments yet.</p>
                    </div>
                <?php endif; ?>
            </div>

        <?php endif; ?>

    </div>

    <?php mysqli_close($conn); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>