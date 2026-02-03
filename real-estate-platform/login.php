<?php
// login.php
// Handles user login, session creation, and role-based redirection.

session_start(); // Start the session at the very beginning
require_once 'db.php';
require_once 'templates/header.php';

// If user is already logged in, redirect them based on their role
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    if ($_SESSION["role"] === 'admin') {
        header("location: admin/index.php");
    } else {
        header("location: index.php");
    }
    exit;
}

// --- Form Submission Logic ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $username = htmlspecialchars(trim($_POST['username'])); 
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        try {
            // Select id, username, password, and role to handle redirection
            $sql = "SELECT id, username, password, role FROM users WHERE username = :username";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch();
                
                // Verify the password
                if (password_verify($password, $user['password'])) {
                    
                    // Store data in session variables
                    $_SESSION["loggedin"] = true;
                    $_SESSION["id"]       = $user['id'];
                    $_SESSION["username"] = $user['username'];
                    $_SESSION["role"]     = $user['role'];

                    // --- ROLE-BASED REDIRECTION ---
                    // If the user is an admin, send them to the admin folder
                    if ($_SESSION["role"] === 'admin') {
                        header("location: admin/index.php");
                    } else {
                        header("location: index.php");
                    }
                    exit;

                } else {
                    $error = "The password you entered was not valid.";
                }
            } else {
                $error = "No account found with that username.";
            }
        } catch (PDOException $e) {
            die("ERROR: Login failed. " . $e->getMessage());
        }
    }
}
?>

<style>
    .login-container { max-width: 400px; margin: 50px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
    .btn-login { width: 100%; padding: 10px; background: #0a2540; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    .alert { color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
</style>

<div class="login-container">
    <h2>Login</h2>
    
    <?php if(!empty($error)) echo "<div class='alert'>$error</div>"; ?>

    <form action="login.php" method="post">
        <div class="form-group">
            <label for="username">Username (Email)</label>
            <input type="text" name="username" id="username" placeholder="Enter your username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter your password" required>
        </div>
        <button type="submit" class="btn-login">Login</button>
    </form>
    <p style="margin-top:15px; text-align:center;">Don't have an account? <a href="register.php">Register here</a>.</p>
</div>

<?php require_once 'templates/footer.php'; ?>