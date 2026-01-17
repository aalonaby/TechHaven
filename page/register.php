<?php
session_start();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];

    // Simple validation
    if ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        // Simulate successful registration
        // (In a real app, data would be saved to a database)

        // Log the user in
        $_SESSION['username'] = $username;

        // Redirect to home page
        header("Location: ../index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechHaven - Create Account</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<!-- Include Header -->
<?php include '../include/header.php'; ?>

<main>
    <section class="register-section">
        <h1>Create Account</h1>

        <?php if (!empty($error)): ?>
            <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>

            <label for="confirm-password">Confirm Password:</label>
            <input type="password" name="confirm-password" id="confirm-password" required>

            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Login here</a></p>
    </section>
</main>

<!-- Include Footer -->
<?php include '../include/footer.php'; ?>

</body>
</html>
