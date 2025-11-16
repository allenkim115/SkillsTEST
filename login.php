<?php
    include './includes/connect.php';
    session_start();

    // Redirect if already logged in
    if(isset($_SESSION['user_id'])){
        header('Location: index.php');
        exit();
    }

    $error_message = '';

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        if(empty($username) || empty($password)){
            $error_message = "Username and password are required";
        } else {
            $username = $conn->real_escape_string($username);
            $sql = "SELECT * FROM users WHERE username = '$username'";
            $result = $conn->query($sql);

            if($result->num_rows === 1){
                $user = $result->fetch_assoc();
                if(password_verify($password, $user['password'])){
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    header('Location: index.php');
                    exit();
                } else {
                    $error_message = "Invalid username or password";
                }
            } else {
                $error_message = "Invalid username or password";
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
    <title>Login</title>
</head>
<body>
    <form method="POST">
        <h2>Login</h2>
        <?php if(!empty($error_message)): ?>
            <div style="color: red; margin: 10px 0; padding: 10px; background-color: #ffe6e6; border-radius: 4px;">
                <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>
        <label>Username:</label>
        <input type="text" name="username" placeholder="Enter username" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        
        <label>Password:</label>
        <input type="password" name="password" placeholder="Enter password" required>
        
        <button type="submit" style="margin-top: 15px;">Login</button>
        
        <div style="margin-top: 15px; text-align: center;">
            <a href="register.php">Don't have an account? Register here</a>
        </div>
    </form>
</body>
</html>

