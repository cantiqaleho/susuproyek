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

// Helper: auto-generate avatar using initials
function get_avatar_url($name) {
    $initials = strtoupper(substr($name, 0, 2));
    return "https://ui-avatars.com/api/?name=" . urlencode($initials) . "&background=random&color=fff&size=128";
}

$register_success = false;
$register_error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role     = $_POST['role'];
    $profile_pic = "";
}

    // Check required fields
    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $register_error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $register_error = "Invalid email format.";
    } else {
        // Check if email already exis
    }
?>