<?php
// Start the session to access stored user data
session_start();

// Check if user is logged in
// If no username in session, no login, redirect to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Get user data from session
$username = $_SESSION['username'];
$name = $_SESSION['name'];
$lastname = $_SESSION['lastname'];
$email = $_SESSION['email'];
$type = $_SESSION['type'];  // 1 = student, 2 = professor

//Checks the type of user 
if ($type == 1) {
    $role = "Student";
} else {
    $role = "Professor";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Hellenic International Tech University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/profile-style.css">
</head>
<body>
    <div class="profile-container">
        <div class="profile-card">
            <div class="profile-header">
                <a href="index.php" style="text-decoration: none;">
                    <i class="fas fa-graduation-cap" style="font-size: 3rem; color: #d35400; cursor: pointer;"></i>
                </a>
                <h2>Profile Information</h2>
                <p>Welcome, <?php echo $name . ' ' . $lastname; ?>!</p>
            </div>

            <!-- Profile Information -->
            <div class="profile-info">
                <div class="info-item">
                    <i class="fas fa-id-card info-icon"></i>
                    <div class="info-content">
                        <label>Full Name</label>
                        <p><?php echo $name . ' ' . $lastname; ?></p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-user info-icon"></i>
                    <div class="info-content">
                        <label>Username</label>
                        <p><?php echo $username; ?></p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-envelope info-icon"></i>
                    <div class="info-content">
                        <label>Email</label>
                        <p><?php echo $email; ?></p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-user-tag info-icon"></i>
                    <div class="info-content">
                        <label>Role</label>
                        <p><?php echo $role; ?></p>
                    </div>
                </div>
            </div>

            <!-- Logout Button -->
            <a href="logout.php" class="btn btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>

            <!-- Back to Home Link -->
            <div class="home-link">
                <a href="index.php">
                    <i class="fas fa-home"></i> Back to Homepage
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>