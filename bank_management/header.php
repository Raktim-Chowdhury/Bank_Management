<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['username'])) $_SESSION['username'] = "User";
if (!isset($_SESSION['profile_pic'])) $_SESSION['profile_pic'] = "default.png";
?>
<div class="sidebar">
    <div class="logo"> SmartBank</div>
    <button onclick="window.location.href='dashboard.php'" class="active">🏠</button>
    <button onclick="window.location.href='profile.php'">⚙️</button>
    <button onclick="window.location.href='requests.php'">📝</button>
    <button onclick="window.location.href='transactions.php'">💳</button>
</div>

<div class="main">
    <header>
        <div style="display:flex;align-items:center;gap:15px;">
            <img src="uploads/<?php echo htmlspecialchars($_SESSION['profile_pic']); ?>" 
                 style="width:45px;height:45px;border-radius:50%;object-fit:cover;">
            <h2>Hi, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h2>
        </div>
        <div style="display:flex;align-items:center;gap:10px;">
            <input type="text" placeholder="Search payment...">
            <a href="profile.php" 
               style="background:#3b82f6;color:#fff;padding:8px 12px;border-radius:8px;text-decoration:none;">
               Edit Profile
            </a>
        </div>
    </header>
