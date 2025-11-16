<?php
    include './includes/connect.php';
    session_start();

    $error_message = '';
    $success_message = '';

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // Validation
        if(empty($username) || empty($email) || empty($password) || empty($confirm_password)){
            $error_message = "All fields are required";
        } elseif($password !== $confirm_password){
            $error_message = "Passwords do not match";
        } elseif(strlen($password) < 6){
            $error_message = "Password must be at least 6 characters";
        } else {
            // Check if username or email already exists
            $username = $conn->real_escape_string($username);
            $email = $conn->real_escape_string($email);
            
            $check_sql = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
            $check_result = $conn->query($check_sql);
            
            if($check_result->num_rows > 0){
                $error_message = "Username or email already exists";
            } else {
                // Hash password and insert user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
                
                if($conn->query($sql) === TRUE){
                    $success_message = "Registration successful! You can now login.";
                } else {
                    $error_message = "Error: " . $conn->error;
                }
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Register</title>
</head>
<body>
    <form method="POST">
        <h2>Register</h2>
        <?php if(!empty($error_message)): ?>
            <div style="color: red; margin: 10px 0; padding: 10px; background-color: #ffe6e6; border-radius: 4px;">
                <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>
        <?php if(!empty($success_message)): ?>
            <div style="color: green; margin: 10px 0; padding: 10px; background-color: #e6ffe6; border-radius: 4px;">
                <?= htmlspecialchars($success_message) ?>
            </div>
        <?php endif; ?>
        <label>Username:</label>
        <input type="text" name="username" placeholder="Enter username" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        
        <label>Email:</label>
        <input type="email" name="email" placeholder="Enter email" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
        
        <label>Password:</label>
        <input type="password" name="password" placeholder="Enter password (min 6 characters)" required>
        
        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" placeholder="Confirm password" required>
        
        <button type="submit" style="margin-top: 15px;">Register</button>
        
        <div style="margin-top: 15px; text-align: center;">
            <a href="login.php">Already have an account? Login here</a>
        </div>
    </form>
</body>
</html>

