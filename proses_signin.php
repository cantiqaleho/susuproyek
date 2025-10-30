<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "larizzz_db";

$conn = mysqli_connect("localhost", "root", "", "larizzz_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
 $signup_message = "";
  $success_signup = false;
  $error_message = "";

$login_success = false;
$signin_message = "";
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $signin_message = '<div class="alert alert-danger">Email and password are required!</div>';
        $error_message = "Both fields required.";
    } else {
        $checkEmailQuery = "SELECT id, password, role FROM users WHERE email = ?";
        $stmt = $conn->prepare($checkEmailQuery);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 0) {
            $signin_message = '<div class="alert alert-danger">Invalid email or password!</div>';
            $error_message = "Account not found.";
        } else {
            $stmt->bind_result($id, $hashedPassword, $role);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['email'] = $email;
                $_SESSION['role'] = $role;
                $_SESSION['welcome_message'] = "Welcome back!";

                $login_success = true;

                if ($role == 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: user_dashboard.php");
                }
                exit();
            } else {
                $signin_message = '<div class="alert alert-danger">Incorrect password.</div>';
                $error_message = "Wrong password.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f2f6fc;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 1rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    .form-control:focus {
      box-shadow: 0 0 0 0.15rem rgba(13,110,253,0.25);
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card p-4">
          <h3 class="text-center mb-4">User Login</h3>
          <?php if (!$login_success && !empty($signin_message)) echo $signin_message; ?>
          <form method="POST" action="login.php">
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" name="email" id="email" required>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" name="password" id="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
          </form>
          <div class="mt-3 text-center">
            Don't have an account? <a href="register.php">Register here</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php if (!empty($error_message)): ?>
    <script>
      alert("<?= htmlspecialchars($error_message) ?>");
    </script>
  <?php endif; ?>
</body>
</html>
