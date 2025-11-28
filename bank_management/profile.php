<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $account_number = $_POST['account_number'];
    $location = $_POST['location'];

    $profile_pic = $user['profile_pic'];
    if (!empty($_FILES['profile_pic']['name'])) {
        $target_dir = "uploads/";
        $new_filename = time() . "_" . basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $profile_pic = $new_filename;
        }
    }

    // Generate a unique random balance if not already set
    if (empty($user['balance']) || $user['balance'] == 0) {
        $random_balance = rand(100000, 999999); // random 6-digit amount

        // Ensure uniqueness
        $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE balance = ?");
        $checkStmt->bind_param("d", $random_balance);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        $countData = $checkResult->fetch_assoc();

        while ($countData['count'] > 0) {
            $random_balance = rand(100000, 999999);
            $checkStmt->bind_param("d", $random_balance);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            $countData = $checkResult->fetch_assoc();
        }
    } else {
        $random_balance = $user['balance'];
    }

    $update = $conn->prepare("UPDATE users SET username=?, account_number=?, location=?, profile_pic=?, balance=? WHERE id=?");
    $update->bind_param("ssssdi", $username, $account_number, $location, $profile_pic, $random_balance, $user_id);
    $update->execute();

    $_SESSION['username'] = $username;
    $_SESSION['profile_pic'] = $profile_pic;

    header("Location: profile.php?updated=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - NexusBank</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="card profile-card">
        <h3>Your Profile</h3>
        <?php if (isset($_GET['updated'])) echo '<p class="success">Profile updated successfully!</p>'; ?>
        <img class="profile-pic" src="uploads/<?php echo htmlspecialchars($user['profile_pic'] ?: 'default.png'); ?>" class="profile-pic-large">
        <form method="POST" enctype="multipart/form-data" class="profile-form">
            <label>Full Name</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

            <label>Account Number</label>
            <input type="text" name="account_number" value="<?php echo htmlspecialchars($user['account_number']); ?>" required>

            <label>Location</label>
            <input type="text" name="location" value="<?php echo htmlspecialchars($user['location']); ?>">

            <label>Profile Picture</label>
            <input type="file" name="profile_pic">

            <button type="submit">Save Changes</button>
        </form>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</body>
</html>
