<?php
session_start();
require_once "database.php";

// ✅ Generate CSRF token if not already set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ✅ CSRF validation
    if (!isset($_POST['csrf_token']) || 
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    // Collect login credentials
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errors[] = "Email and password are required.";
    } else {

        // Check user in database
        $stmt = mysqli_prepare($conn, "SELECT id, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {

            // ✅ Password verification
            if (password_verify($password, $user['password'])) {

                // ✅ Login successful
                $_SESSION['user_id'] = $user['id'];
                header("Location: ../contact1.php"); // header("Location: dashboard.php");
                exit;

            } else {
                $errors[] = "Invalid login credentials.";
            }

        } else {
            $errors[] = "Invalid login credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../styles.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
    <?php if (isset($_GET['registered'])): ?>
    <div class="alert alert-success">Registration successful. Please log in.</div>
    <?php endif; ?>

    <?php foreach ($errors as $e): ?>
        
    <div class="alert alert-danger"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>
    <h1> Login</h1>
    <p>Login to complete the "Contact" form.</p>
    <form method="post" action="login.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
        <input type="password" name="password" placeholder="Password" class="form-control mb-2" required>

        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    </div>
</body>
</html>
