<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Hellenic International Tech University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/register-style.css">
</head>
<body>
    <?php
    session_start();

    // If already logged in, redirect to dashboard
    if (isset($_SESSION['username'])) {
        header("Location: dashboard.php");
        exit();
    }
    
    // Create empty variables to store error and success messages
    $error = "";
    $success = "";

    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get all the data from the form and store it in variables
    // The ?? '' means: if the field is empty, use an empty string instead
    $role = $_POST['role'] ?? '';
    $register_code = $_POST['register_code'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');

    // List of valid registration codes for students
    $valid_student_codes = ["STUD2025"];
    // List of valid registration codes for professors
    $valid_professor_codes = ["PROF2025"];

    
    
    // Check if user selected Student or Professor
    if (empty($role)) {
        $error = "Please select if you are a Student or Professor";
    }
    // Check if user entered a registration code
    elseif (empty($register_code)) {
        $error = "Please enter your registration code";
    }
    // If role is student, check if the code is in the student codes list
    
    elseif ($role == "student" && !in_array($register_code, $valid_student_codes)) {
        $error = "Invalid student registration code";
    }
    // If role is professor, check if the code is in the professor codes list
    elseif ($role == "professor" && !in_array($register_code, $valid_professor_codes)) {
        $error = "Invalid professor registration code";
    }
    // Check if all required fields are filled
    elseif (empty($username) || empty($email) || empty($password) || empty($name) || empty($lastname)) {
        $error = "All fields are required";
    }
    // Validate username length (minimum 3 characters)
    elseif (strlen($username) < 3) {
        $error = "Username must be at least 3 characters";
    }
    // Validate name length (minimum 3 characters)
    elseif (strlen($name) < 3) {
        $error = "First name must be at least 3 characters";
    }
    // Validate lastname length (minimum 3 characters)
    elseif (strlen($lastname) < 3) {
        $error = "Last name must be at least 3 characters";
    }
    // Validate email format 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    }
    // Check if password is long enough (minimum 4 characters)
    elseif (strlen($password) < 4) {
        $error = "Password must be at least 4 characters";
    }
    else {
        // All validations passed! Now connect to the database
        
        // Connect to MySQL database
        $conn = mysqli_connect("localhost", "root", "", "college_system");

        // Check if connection was successful
        if ($conn->connect_error) {
            $error = "Database connection failed: " . $conn->connect_error;
        } else {
            // Check if this username already exists in the database
            $check_query = "SELECT USERNAME FROM users WHERE USERNAME = ?";
            $stmt = mysqli_prepare($conn, $check_query);
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $check_result = mysqli_stmt_get_result($stmt);
            
            
            // If it's more than 0, the username already exists
            if (mysqli_num_rows($check_result) > 0) {
                $error = "Username already exists. Please choose another one.";
            } else {
                // Username is unique, we can create the account!
                
                // Hash the password for security
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Convert role to a number: 1 = student, 2 = professor
                $type = ($role == "student") ? 1 : 2;
                
                // Use prepared statement to prevent SQL injection
                $sql = "INSERT INTO users (USERNAME, EMAIL, PASSWORD, NAME, LASTNAME, TYPE) 
                        VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "sssssi", $username, $email, $hashed_password, $name, $lastname, $type);
                
                // Execute the query and check if it worked
                if (mysqli_stmt_execute($stmt)) {
                    $success = "Registration successful! You can now <a href='login.php'>login</a>.";
                } else {
                    // If something went wrong, show the MySQL error
                    $error = "Error: " . mysqli_error($conn);
                }
            }
            
            // Close the database connection
            mysqli_close($conn);
        }
    }
}
?>

    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
               <a href="index.php" style="text-decoration: none;">
                    <i class="fas fa-graduation-cap" style="font-size: 3rem; color: #d35400; cursor: pointer;"></i>
                </a>
                <h2>Create Account</h2>
                <p>Join Hellenic International Tech University</p>
            </div>

            <!-- Display Error or Success Messages -->
            <?php
            if (!empty($error)) {
                echo '<div class="alert alert-danger">';
                echo '<i class="fas fa-exclamation-circle"></i> ' . $error;
                echo '</div>';
            }

            if (!empty($success)) {
                echo '<div class="alert alert-success">';
                echo '<i class="fas fa-check-circle"></i> ' . $success;
                echo '</div>';
            }
            ?>

            <!-- Registration Form -->
            <form method="POST" action="">
                <!-- Step 1: Select Role -->
                <label class="form-label">I am a:</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" id="student" name="role" value="student" required>
                        <label for="student">
                            <i class="fas fa-user-graduate"></i><br>
                            Student
                        </label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="professor" name="role" value="professor" required>
                        <label for="professor">
                            <i class="fas fa-chalkboard-teacher"></i><br>
                            Professor
                        </label>
                    </div>
                </div>

                <!-- Step 2: Registration Code -->
                <div class="mb-3">
                    <label for="register_code" class="form-label">
                        <i class="fas fa-key"></i> Special Registration Code
                    </label>
                    <input type="text" class="form-control" id="register_code" name="register_code" 
                           placeholder="Enter your registration code" required>
                    <small class="text-muted">Contact administration for your code</small>
                </div>

                <!-- Step 3: User Information -->
                <div class="mb-3">
                    <label for="name" class="form-label">
                        <i class="fas fa-id-card"></i> First Name
                    </label>
                    <input type="text" class="form-control" id="name" name="name" 
                           placeholder="Enter your first name" required>
                </div>

                <div class="mb-3">
                    <label for="lastname" class="form-label">
                        <i class="fas fa-id-card"></i> Last Name
                    </label>
                    <input type="text" class="form-control" id="lastname" name="lastname" 
                           placeholder="Enter your last name" required>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <input type="text" class="form-control" id="username" name="username" 
                           placeholder="Choose a username" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="your.email@example.com" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Create a strong password" required>
                    <small class="text-muted">Minimum 4 characters</small>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-register">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>

            <!-- Login Link -->
            <div class="login-link">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/register-validation.js"></script>
</body>
</html>