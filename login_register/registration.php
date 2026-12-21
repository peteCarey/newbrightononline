<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once "database.php"; // make sure this connects to your DB

// ✅ Generate CSRF token if not already set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ✅ CSRF validation
    if (!isset($_POST['csrf_token']) || 
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    // Collect inputs
    $fullName = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordRepeat = $_POST['repeat_password'] ?? '';

    // Validation
    if (!$fullName || !$email || !$password || !$passwordRepeat) {
        $messages[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $messages[] = "Invalid email format.";
    } elseif (strlen($password) < 8) {
        $messages[] = "Password must be at least 8 characters.";
    } elseif ($password !== $passwordRepeat) {
        $messages[] = "Passwords do not match.";
    } else {

        // ✅ Check if email already exists
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $messages[] = "Email is already registered.";
        } else {

            // ✅ Hash password and insert user
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "sss", $fullName, $email, $passwordHash);
            mysqli_stmt_execute($stmt);

            // ✅ Redirect after successful registration
            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../styles.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
    <?php foreach ($messages as $m): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($m) ?></div>
    <?php endforeach; ?>
    <h1> Register</h1>
    <p>Register or Login to complete the "Contact" form.</p>
    <form method="post" action="/newbrightononline/login_register/registration.php">
        <!-- ✅ CSRF token inside the form -->
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <input type="text" name="fullname" placeholder="Full Name" class="form-control mb-2" required>
        <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
        <input type="password" name="password" placeholder="Password" class="form-control mb-2" required>
        <input type="password" name="repeat_password" placeholder="Repeat Password" class="form-control mb-2" required>

        <button type="submit" name="submit" class="btn btn-primary">Register</button>
    </form>

    <p class="mt-2">Already registered? <a href="login.php">Login here</a>.</p>
    </div>
</body>
</html>
