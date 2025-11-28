<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch current balance
$stmt = $conn->prepare("SELECT account_number, balance FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$balance = $user['balance'] ?? 0;
$user_account = $user['account_number'] ?? "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submitted'])) {

    $type = $_POST['type'];
    $amount = floatval($_POST['amount']);
    $account_number = $type === "transfer" ? trim($_POST['account_number']) : null;
    $note = $_POST['note'] ?? '';

    if ($amount <= 0) {
        $error = "Enter a valid amount.";
    } else {
        $error = "";
        $success = "";

        if ($type === "deposit") {
            $balance += $amount;
            $action = "Deposit";

            // Update balance
            $update = $conn->prepare("UPDATE users SET balance = ? WHERE id = ?");
            $update->bind_param("di", $balance, $user_id);
            $update->execute();

            // Insert transaction
            $insert = $conn->prepare("INSERT INTO transactions (user_id, type, amount, account_number, note, date) VALUES (?, ?, ?, ?, ?, NOW())");
            $insert->bind_param("isdss", $user_id, $type, $amount, $user_account, $note);
            $insert->execute();

            $success = "$action successful!";

        } elseif ($type === "withdraw") {
            if ($balance >= $amount) {
                $balance -= $amount;
                $action = "Withdraw";

                $update = $conn->prepare("UPDATE users SET balance = ? WHERE id = ?");
                $update->bind_param("di", $balance, $user_id);
                $update->execute();

                $insert = $conn->prepare("INSERT INTO transactions (user_id, type, amount, account_number, note, date) VALUES (?, ?, ?, ?, ?, NOW())");
                $insert->bind_param("isdss", $user_id, $type, $amount, $user_account, $note);
                $insert->execute();

                $success = "$action successful!";
            } else {
                $error = "Insufficient balance!";
            }

        } elseif ($type === "transfer") {
            // Check receiver exists
            $check = $conn->prepare("SELECT id, account_number FROM users WHERE account_number = ?");
            $check->bind_param("s", $account_number);
            $check->execute();
            $resultCheck = $check->get_result();

            if ($resultCheck->num_rows > 0) {
                $receiver = $resultCheck->fetch_assoc();
                $receiver_id = $receiver['id'];
                $receiver_account = $receiver['account_number'];

                if ($balance >= $amount) {
                    $balance -= $amount;
                    $action = "Transfer to $account_number";

                    // Update sender balance
                    $update = $conn->prepare("UPDATE users SET balance = ? WHERE id = ?");
                    $update->bind_param("di", $balance, $user_id);
                    $update->execute();

                    // Update receiver balance
                    $credit = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
                    $credit->bind_param("di", $amount, $receiver_id);
                    $credit->execute();

                    // Insert sender transaction
                    $insertSender = $conn->prepare("INSERT INTO transactions (user_id, type, amount, account_number, note, date) VALUES (?, 'transfer', ?, ?, ?, NOW())");
                    $insertSender->bind_param("idss", $user_id, $amount, $receiver_account, $note);
                    $insertSender->execute();

                    // Insert receiver transaction as deposit
                    $receiver_note = "Received transfer";
                    $insertReceiver = $conn->prepare("INSERT INTO transactions (user_id, type, amount, account_number, note, date) VALUES (?, 'deposit', ?, ?, ?, NOW())");
                    $insertReceiver->bind_param("idss", $receiver_id, $amount, $user_account, $receiver_note);
                    $insertReceiver->execute();

                    $success = "$action successful!";
                } else {
                    $error = "Insufficient balance!";
                }

            } else {
                $error = "Transfer failed: account number not found!";
            }
        }
    }

    // Prevent form resubmission on refresh
    if (empty($error)) {
        header("Location: transactions.php?success=" . urlencode($success));
        exit;
    }
}

// Display success message from redirect
if (isset($_GET['success'])) {
    $success = $_GET['success'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transactions</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { font-family: Arial, sans-serif; background:#0f172a; margin:0; padding:0; }
        header { padding: 15px; display:flex; justify-content:space-between; background:#0f172a; }
        .container { max-width:1000px; margin:auto; padding:20px; }
        .tabs { display:flex; gap:15px; margin-bottom:20px; }
        .tab-btn { padding:10px 20px; background:#eee; border:none; cursor:pointer; border-radius:5px; }
        .tab-btn.active { background:#3b82f6; color:#fff; }
        .form-section { display:none; background:#0097A7; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        .form-section.active { display:block; }
        label { display:block; margin-top:10px; color:#fff; }
        input, select, textarea { width:100%; padding:8px; margin-top:5px; border:none; border-radius:5px; }
        button.submit-btn { margin-top:15px; padding:10px 15px; background:#10b981; color:#fff; border:none; border-radius:5px; cursor:pointer; }
        button.submit-btn:hover { background:#059669; }
        .msg { margin:10px 0; text-align:center; color:white; }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <h2 style="color:#60a5fa;">💰 Manage Transactions</h2>

    <div class="tabs">
        <button class="tab-btn active" onclick="showForm('deposit')">Deposit</button>
        <button class="tab-btn" onclick="showForm('withdraw')">Withdraw</button>
        <button class="tab-btn" onclick="showForm('transfer')">Transfer</button>
    </div>

    <?php if (!empty($error)) echo "<div class='msg' style='color:red;'>$error</div>"; ?>
    <?php if (!empty($success)) echo "<div class='msg' style='color:lightgreen;'>$success</div>"; ?>

    <!-- Deposit Form -->
    <div id="deposit" class="form-section active">
        <form method="post">
            <input type="hidden" name="type" value="deposit">
            <input type="hidden" name="submitted" value="1">
            <label>Enter Amount:</label>
            <input type="number" name="amount" required>
            <label>Note (optional):</label>
            <textarea name="note"></textarea>
            <button type="submit" class="submit-btn">Deposit</button>
        </form>
    </div>

    <!-- Withdraw Form -->
    <div id="withdraw" class="form-section">
        <form method="post">
            <input type="hidden" name="type" value="withdraw">
            <input type="hidden" name="submitted" value="1">
            <label>Enter Amount:</label>
            <input type="number" name="amount" required>
            <label>Note (optional):</label>
            <textarea name="note"></textarea>
            <button type="submit" class="submit-btn">Withdraw</button>
        </form>
    </div>

    <!-- Transfer Form -->
    <div id="transfer" class="form-section">
        <form method="post">
            <input type="hidden" name="type" value="transfer">
            <input type="hidden" name="submitted" value="1">
            <label>Receiver Account Number:</label>
            <input type="text" name="account_number" required>
            <label>Enter Amount:</label>
            <input type="number" name="amount" required>
            <label>Note (optional):</label>
            <textarea name="note"></textarea>
            <button type="submit" class="submit-btn">Transfer</button>
        </form>
    </div>

    <p style="color:white; text-align:center; margin-top:15px;">💵 Current Balance: <b><?php echo number_format($balance, 2); ?></b></p>
</div>

<script>
function showForm(formId) {
    document.querySelectorAll('.form-section').forEach(section => section.classList.remove('active'));
    document.getElementById(formId).classList.add('active');
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
}
</script>
    <a href="logout.php" class="logout">Logout</a>

</body>
</html>
