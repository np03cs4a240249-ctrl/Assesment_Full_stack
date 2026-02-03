<?php
// register.php
// Handles new user registration.

require_once 'db.php';
require_once 'templates/header.php';

// --- Form Submission Logic ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = filter_var(trim($_POST['username']), FILTER_SANITIZE_STRING);
    $password = trim($_POST['password']);
    $role = 'user'; // All new registrations are 'user' role by default

    if (empty($username) || empty($password)) {
        echo "<div class='alert alert-danger'>Username and password are required.</div>";
    } else {
        // Check if username already exists
        $sql_check = "SELECT id FROM users WHERE username = :username";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt_check->execute();

        if ($stmt_check->rowCount() > 0) {
            echo "<div class='alert alert-danger'>This username is already taken.</div>";
        } else {
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            try {
                // Prepare an insert statement
                $sql = "INSERT INTO users (username, password, role) VALUES (:username, :password, :role)";
                $stmt = $pdo->prepare($sql);

                // Bind parameters
                $stmt->bindParam(':username', $username, PDO::PARAM_STR);
                $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);
                $stmt->bindParam(':role', $role, PDO::PARAM_STR);

                if ($stmt->execute()) {
                    echo "<div class='alert alert-success'>Registration successful! You can now <a href='login.php'>login</a>.</div>";
                }
            } catch (PDOException $e) {
                die("ERROR: Could not execute $sql. " . $e->getMessage());
            }
        }
    }
}
?>

<h2>Register a New Account</h2>
<form action="register.php" method="post">
    <div>
        <label for="username">Username</label>
        <input type="text" name="username" id="username" required>
    </div>
    <div>
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>
    </div>
    <button type="submit">Register</button>
</form>

<?php require_once 'templates/footer.php'; ?>