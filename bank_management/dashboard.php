<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT account_number, balance FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$balance = $user['balance'] ?? 0;
$account_number = $user['account_number'] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NexusBank Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Transaction Card Professional Styling */
        .card.animate.expense-card {
            padding: 20px;
            overflow: hidden;
        }

        .transaction-list {
            list-style: none;
            padding: 0;
            margin: 0;
            max-height: 320px; /* keeps list inside card */
            overflow-y: auto;
            overflow-x: hidden;
        }

        .transaction-list::-webkit-scrollbar {
            width: 8px;
        }

        .transaction-list::-webkit-scrollbar-thumb {
            background: rgba(96,165,250,0.5);
            border-radius: 4px;
        }

        .transaction-list li {
            background: rgba(255, 255, 255, 0.05);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            flex-direction: column;
            transition: background 0.2s ease-in-out;
            word-wrap: break-word;
        }

        .transaction-list li:hover {
            background: rgba(96,165,250,0.1);
        }

        .transaction-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }

        .transaction-type {
            font-weight: bold;
            text-transform: capitalize;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.8rem;
            color: #fff;
        }

        .transaction-type.deposit { background: #22c55e; }
        .transaction-type.withdraw { background: #ef4444; }
        .transaction-type.transfer { background: #3b82f6; }

        .transaction-amount {
            font-weight: bold;
            font-size: 1rem;
        }

        .transaction-note {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.7);
        }

        .card.animate.expense-card h3 {
            margin-bottom: 15px;
            font-size: 1.2rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 5px;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="grid">
        <div class="card animate">
            <h3>Revenue Flow</h3>
            <canvas id="revenueChart"></canvas>
        </div>

        <div class="card animate card-info">
            <h3>My Card</h3>
            <p class="balance">$<?php echo number_format($balance, 2); ?></p>
            <p><?php echo htmlspecialchars($account_number); ?></p>
            <p>Exp: 08/24</p>
        </div>

        <div class="card animate">
            <h3>Available / Expenses</h3>
            <canvas id="expenseChart"></canvas>
        </div>

        <!-- Updated Transaction Card -->
        <div class="card animate expense-card">
            <h3>Recent Transactions</h3>
            <ul class="transaction-list">
                <?php
                $stmt = $conn->prepare("SELECT type, amount, date, note FROM transactions WHERE user_id = ? ORDER BY date DESC LIMIT 10");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<li>";
                        echo "<div class='transaction-header'>";
                        echo "<span class='transaction-type " . htmlspecialchars($row['type']) . "'>" . htmlspecialchars($row['type']) . "</span>";
                        echo "<span class='transaction-amount'>$" . number_format($row['amount'], 2) . "</span>";
                        echo "</div>";
                        echo "<div class='transaction-note'>" . htmlspecialchars($row['note']) . " — " . $row['date'] . "</div>";
                        echo "</li>";
                    }
                } else {
                    echo "<li>No transactions yet.</li>";
                }
                ?>
            </ul>
        </div>
    </div>

    <a href="logout.php" class="logout">Logout</a>
    <script src="scripts.js"></script>
</body>
</html>
