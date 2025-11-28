<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Requests & Services</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { font-family: Arial, sans-serif; background:  #0f172a; margin: 0; padding: 0; }
        header { padding: 15px; display: flex; justify-content: space-between; background:  #0f172a; }
        .container { max-width: 1000px; margin: auto; padding: 20px; }
        .tabs { display: flex; gap: 15px; margin-bottom: 20px; }
        .tab-btn { padding: 10px 20px; background: #eee; border: none; cursor: pointer; border-radius: 5px; }
        .tab-btn.active { background: #3b82f6; color: #fff; }
        .form-section { display: none; background: #0a2bbbff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .form-section.active { display: block; }
        label { display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; }
        button.submit-btn { margin-top: 15px; padding: 10px 15px; background: #10b981; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        button.submit-btn:hover { background: #059669; }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <h2>Requests & Services</h2>
    <div class="tabs">
        <button class="tab-btn active" onclick="showForm('credit')">💳 Credit/Debit Card Request</button>
        <button class="tab-btn" onclick="showForm('loan')">🏦 Loan Request</button>
        <button class="tab-btn" onclick="showForm('cheque')">📄 Cheque Book Request</button>
    </div>

    <!-- Credit/Debit Card Request Form -->
    <div id="credit" class="form-section active">
        <form action="save_request.php" method="POST">
            <input type="hidden" name="request_type" value="credit_card">
            <label>Card Type</label>
            <select name="card_type" required>
                <option value="">Select Card Type</option>
                <option value="debit">Debit Card</option>
                <option value="credit">Credit Card</option>
            </select>
            <button type="submit" class="submit-btn">Submit Request</button>
        </form>
    </div>

    <!-- Loan Request Form -->
    <div id="loan" class="form-section">
        <form action="save_request.php" method="POST">
            <input type="hidden" name="request_type" value="loan">
            <label>Loan Amount</label>
            <input type="number" name="amount" required>

            <label>Tenure (Months)</label>
            <input type="number" name="tenure" required>

            <button type="submit" class="submit-btn">Submit Request</button>
        </form>
    </div>

    <!-- Cheque Book Request Form -->
    <div id="cheque" class="form-section">
        <form action="save_request.php" method="POST">
            <input type="hidden" name="request_type" value="cheque_book">
            <label>Number of Leaves</label>
            <select name="leaves" required>
                <option value="">Select Leaves</option>
                <option value="25">25 Leaves</option>
                <option value="50">50 Leaves</option>
                <option value="100">100 Leaves</option>
            </select>
            <button type="submit" class="submit-btn">Submit Request</button>
        </form>
    </div>
</div>

<script>
function showForm(formId) {
    document.querySelectorAll('.form-section').forEach(section => {
        section.classList.remove('active');
    });
    document.getElementById(formId).classList.add('active');

    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector(`[onclick="showForm('${formId}')"]`).classList.add('active');
}
</script>
    <a href="logout.php" class="logout">Logout</a>

</body>
</html>
