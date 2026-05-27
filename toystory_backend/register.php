<!DOCTYPE html>
<html>
<head>
    <title>Register | Toy Story Admin</title>
    <?php include("css.php"); ?>
</head>

<?php
include("conn.php");
session_start();

if (isset($_POST["register"])) {

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validation
    if (
        empty($username) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $error = "Please fill in all required fields.";

    } elseif ($password != $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        // Check existing username
        $check = "SELECT * FROM $tablelogin WHERE username='$username'";
        $check_result = mysqli_query($conn, $check);

        if (mysqli_num_rows($check_result) > 0) {

            $error = "Username already exists.";

        } else {

            // Hash password
            $hashed_password = hash('sha256', $password);

            // Insert user
            $sql = "INSERT INTO $tablelogin 
                    (username, password)
                    VALUES
                    ('$username', '$hashed_password')";

            if (mysqli_query($conn, $sql)) {

                $_SESSION['status'] = "Registration successful! Please login.";

                header("Location: login.php");
                exit;

            } else {

                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }

    mysqli_close($conn);
}
?>

<body class="bg-light">

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="min-width: 400px;">
        <h2 class="text-center mb-4"><i class="fa-solid fa-user-plus me-2"></i>Register Admin</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" name="formReg">

            <div class="mb-3">
                <label>Username:</label>
                <input type="text" class="form-control" name="username" required>
            </div>

            <div class="mb-3">
                <label>Password:</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <div class="mb-3">
                <label>Confirm Password:</label>
                <input type="password" class="form-control" name="confirm_password" required>
            </div>

            <button type="submit" class="btn btn-success w-100" name="register">Register</button>
            
            <div class="text-center mt-3">
                Already have an account? <a href="login.php">Login here</a>
            </div>

        </form>
    </div>
</div>
<?php include("js.php"); ?>
</body>
</html>
