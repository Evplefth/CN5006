<?php
// Start a session to store user information after login
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
// Create empty variable to store error messages
$error = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get the data from the form
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check if both fields are filled
    if (empty($username) || empty($password)) {
        $error = "Both username and password are required";
    }
    else {
        // Connect to MySQL database
        $conn = mysqli_connect("localhost", "root", "", "college_system");

        // Check if connection was successful
        if (!$conn) {
            $error = "Database connection failed: " . mysqli_connect_error();
        } else {
            // Use prepared statement to prevent SQL injection
            $sql = "SELECT * FROM users WHERE USERNAME = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            // Check if we found a user with this username
            if (mysqli_num_rows($result) == 1) {
                // Get the user's data from the database
                $user = mysqli_fetch_assoc($result);
                
                // Verify the password using password_verify()
                if (password_verify($password, $user['PASSWORD'])) {
                    // Password is correct! Login successful!
                    
                    // Store user information in session variables
                    $_SESSION['username'] = $user['USERNAME'];
                    $_SESSION['name'] = $user['NAME'];
                    $_SESSION['lastname'] = $user['LASTNAME'];
                    $_SESSION['email'] = $user['EMAIL'];
                    $_SESSION['type'] = $user['TYPE'];
                    
                    // Close connection before redirect
                    mysqli_close($conn);
                    
                    // Redirect to dashboard page
                    header("Location: dashboard.php");
                    exit();
                } else {
                    // Password is incorrect
                    $error = "Invalid username or password";
                }
                
            } else {
                // No user found with this username
                $error = "Invalid username or password";
            }
            
            // Close the database connection
            mysqli_close($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hellenic International Tech University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/login-style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <a href="index.php" style="text-decoration: none;">
                    <i class="fas fa-graduation-cap" style="font-size: 3rem; color: #d35400; cursor: pointer;"></i>
                </a>
                <h2>Welcome Back</h2>
                <p>Login to Hellenic International Tech University</p>
            </div>

            <!-- Display Error Messages -->
            <?php
            if (!empty($error)) {
                echo '<div class="alert alert-danger">';
                echo '<i class="fas fa-exclamation-circle"></i> ' . $error;
                echo '</div>';
            }
            ?>

            <!-- Login Form -->
            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label for="username" class="form-label">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <input type="text" class="form-control" id="username" name="username" 
                           placeholder="Enter your username" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Enter your password" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <!-- Register Link -->
            <div class="register-link">
                Don't have an account? <a href="register.php">Register here</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>