<?php
// login_process.php
session_start();
require 'config.php';

// Ensure admin exists
$adminEmail = 'admin@gmail.com';
$adminPassword = 'admin123'; // default admin password
$adminName = 'Admin';

// Check if admin already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param('s', $adminEmail);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    // Insert admin with hashed password
    $hash = password_hash($adminPassword, PASSWORD_DEFAULT);
    $insert = $conn->prepare("INSERT INTO users (username, email, password, balance) VALUES (?, ?, ?, 0)");
    $insert->bind_param('sss', $adminName, $adminEmail, $hash);
    $insert->execute();
}

// Process login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php'); 
    exit;
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header('Location: login.php?m=' . urlencode('Please fill all fields.'));
    exit;
}

$stmt = $conn->prepare('SELECT id, password, username FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    header('Location: login.php?m=' . urlencode('Invalid email or password.'));
    exit;
}

$row = $res->fetch_assoc();
$stmt->close();

if (password_verify($password, $row['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['email'] = $email;

    // Redirect admin to admin_dashboard.php
    if ($email === $adminEmail) {
        header('Location: admin_dashboard.php');
        exit;
    }

    // Redirect regular users
    header('Location: dashboard.php');
    exit;
} else {
    header('Location: login.php?m=' . urlencode('Invalid email or password.'));
    exit;
}
?>
