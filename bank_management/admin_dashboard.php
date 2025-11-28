<?php
session_start();
require_once 'config.php';

// Admin user (static welcome message)
$admin_name = "Admin";

// Fetch totals
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$totalTransactions = $conn->query("SELECT COUNT(*) as total FROM transactions")->fetch_assoc()['total'];
$totalRequests = $conn->query("SELECT COUNT(*) as total FROM requests")->fetch_assoc()['total'];

// Fetch Transactions for bar chart (monthly totals)
$months = [];
$depositData = [];
$withdrawData = [];
$transferData = [];
for($m=1;$m<=12;$m++){
    $months[] = date("M", mktime(0,0,0,$m,1));

    $deposit = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE type='deposit' AND MONTH(created_at)=$m")->fetch_assoc()['total'] ?? 0;
    $withdraw = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE type='withdraw' AND MONTH(created_at)=$m")->fetch_assoc()['total'] ?? 0;
    $transfer = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE type='transfer' AND MONTH(created_at)=$m")->fetch_assoc()['total'] ?? 0;

    $depositData[] = $deposit;
    $withdrawData[] = $withdraw;
    $transferData[] = $transfer;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="styles.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* Dashboard CSS */
.grid { display: grid; grid-template-columns: 3fr 1fr; grid-auto-rows: 500px; gap: 20px; margin-top: 20px; }
.card.bar-chart-card canvas { width:100% !important; height:400px !important; display:block; margin:0 auto; object-fit:contain; }
.card h3 { margin-top:0; font-size:20px; margin-bottom:15px; }
.summary-item { display:flex; justify-content:space-between; margin-bottom:15px; font-size:16px; }
.summary-item span { font-weight:bold; color:#22c55e; }

/* Table CSS */
.table-container { display: flex; justify-content: center; margin: 20px 0; }
table { width: 90%; max-width: 1000px; border-collapse: collapse; font-family: Arial, sans-serif; color: white; }
table thead { background: linear-gradient(90deg, #3b82f6, #22c55e); font-weight: bold; text-align: left; }
table thead th { padding: 10px 15px; border-bottom: 2px solid #334155; text-shadow: 1px 1px 2px rgba(0,0,0,0.3); }
table tbody tr { background: rgba(30, 41, 59, 0.85); transition: background 0.3s; }
table tbody tr:nth-child(even) { background: rgba(30, 41, 59, 0.7); }
table tbody tr:hover { background: rgba(59, 130, 246, 0.2); }
table tbody td { padding: 10px 15px; border-bottom:1px solid #334155; }
.deleteSelected { float:right; margin-bottom:10px; padding:5px 10px; background:#ef4444; color:white; border:none; border-radius:5px; cursor:pointer; }
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">Smartbank</div>
    <button id="dashboardBtn" class="active">🏠</button>
    <button id="usersBtn">🧍</button>
    <button id="transactionsBtn">💳</button>
    <button id="requestsBtn">📄</button>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="main">
    <header>
        <h2>Welcome Back, <?php echo $admin_name; ?> 👋</h2>
        <input type="text" placeholder="Search...">
    </header>

    <!-- Dashboard Section -->
    <div id="dashboardSection" class="dashboard-section">
        <div class="grid">
            <div class="card bar-chart-card">
                <h3>Monthly Transactions</h3>
                <canvas id="barChart"></canvas>
            </div>
            <div class="card">
                <h3>Summary</h3>
                <div class="summary-item"><span>Total Users</span><span><?php echo $totalUsers; ?></span></div>
                <div class="summary-item"><span>Total Transactions</span><span><?php echo $totalTransactions; ?></span></div>
                <div class="summary-item"><span>Total Requests</span><span><?php echo $totalRequests; ?></span></div>
            </div>
        </div>
    </div>

    <!-- Users Section -->
    <div id="usersSection" class="dashboard-section" style="display:none;">
        <h3>User List</h3>
        <button class="deleteSelected" data-table="users">🗑 Delete Selected</button>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox" class="selectAll"></th>
                        <th>ID</th><th>Username</th><th>Email</th><th>Balance</th><th>Location</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $users = $conn->query("SELECT * FROM users ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
                foreach($users as $u): ?>
                    <tr data-id="<?php echo $u['id']; ?>">
                        <td><input type="checkbox" class="rowCheckbox"></td>
                        <td><?php echo $u['id']; ?></td>
                        <td><?php echo $u['username']; ?></td>
                        <td><?php echo $u['email']; ?></td>
                        <td>$<?php echo number_format($u['balance'],2); ?></td>
                        <td><?php echo $u['location']; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Transactions Section -->
    <div id="transactionsSection" class="dashboard-section" style="display:none;">
        <h3>Transactions</h3>
        <button class="deleteSelected" data-table="transactions">🗑 Delete Selected</button>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox" class="selectAll"></th>
                        <th>ID</th><th>User</th><th>Type</th><th>Amount</th><th>Account</th><th>Note</th><th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $transactions = $conn->query("SELECT t.*, u.username FROM transactions t JOIN users u ON t.user_id=u.id ORDER BY t.created_at DESC")->fetch_all(MYSQLI_ASSOC);
                foreach($transactions as $t): ?>
                    <tr data-id="<?php echo $t['id']; ?>">
                        <td><input type="checkbox" class="rowCheckbox"></td>
                        <td><?php echo $t['id']; ?></td>
                        <td><?php echo $t['username']; ?></td>
                        <td><?php echo ucfirst($t['type']); ?></td>
                        <td>$<?php echo number_format($t['amount'],2); ?></td>
                        <td><?php echo $t['account_number']; ?></td>
                        <td><?php echo $t['note']; ?></td>
                        <td><?php echo $t['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Requests Section -->
    <div id="requestsSection" class="dashboard-section" style="display:none;">
        <h3>Requests</h3>
        <button class="deleteSelected" data-table="requests">🗑 Delete Selected</button>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox" class="selectAll"></th>
                        <th>ID</th><th>User</th><th>Type</th><th>Details</th><th>Created</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $requests = $conn->query("SELECT r.*, u.username FROM requests r JOIN users u ON r.user_id=u.id ORDER BY r.created_at DESC")->fetch_all(MYSQLI_ASSOC);
                foreach($requests as $r): ?>
                    <tr data-id="<?php echo $r['id']; ?>">
                        <td><input type="checkbox" class="rowCheckbox"></td>
                        <td><?php echo $r['id']; ?></td>
                        <td><?php echo $r['username']; ?></td>
                        <td><?php echo ucfirst($r['type']); ?></td>
                        <td><?php echo $r['details']; ?></td>
                        <td><?php echo $r['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
// Chart.js Bar Chart
const ctx = document.getElementById('barChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($months); ?>,
        datasets: [
            { label: 'Deposit', data: <?php echo json_encode($depositData); ?>, backgroundColor:'#22c55e' },
            { label: 'Withdraw', data: <?php echo json_encode($withdrawData); ?>, backgroundColor:'#ef4444' },
            { label: 'Transfer', data: <?php echo json_encode($transferData); ?>, backgroundColor:'#3b82f6' }
        ]
    },
    options: { responsive:true, scales: { y: { beginAtZero:true } } }
});

// Sidebar navigation
const dashboardBtn = document.getElementById('dashboardBtn');
const usersBtn = document.getElementById('usersBtn');
const transactionsBtn = document.getElementById('transactionsBtn');
const requestsBtn = document.getElementById('requestsBtn');
const sections = {
    dashboardBtn: document.getElementById('dashboardSection'),
    usersBtn: document.getElementById('usersSection'),
    transactionsBtn: document.getElementById('transactionsSection'),
    requestsBtn: document.getElementById('requestsSection')
};
function hideAllSections() {
    Object.values(sections).forEach(sec => sec.style.display='none');
    document.querySelectorAll('.sidebar button').forEach(btn=>btn.classList.remove('active'));
}
dashboardBtn.onclick = ()=>{ hideAllSections(); sections.dashboardBtn.style.display='block'; dashboardBtn.classList.add('active'); }
usersBtn.onclick = ()=>{ hideAllSections(); sections.usersBtn.style.display='block'; usersBtn.classList.add('active'); }
transactionsBtn.onclick = ()=>{ hideAllSections(); sections.transactionsBtn.style.display='block'; transactionsBtn.classList.add('active'); }
requestsBtn.onclick = ()=>{ hideAllSections(); sections.requestsBtn.style.display='block'; requestsBtn.classList.add('active'); }

// Select all checkboxes
document.querySelectorAll('.selectAll').forEach(selectAll => {
    selectAll.addEventListener('change', function() {
        const rows = this.closest('.dashboard-section').querySelectorAll('.rowCheckbox');
        rows.forEach(cb => cb.checked = this.checked);
    });
});

// Delete selected rows
document.querySelectorAll('.deleteSelected').forEach(button => {
    button.addEventListener('click', function(){
        const section = this.closest('.dashboard-section');
        const tableName = this.getAttribute('data-table');
        const selected = Array.from(section.querySelectorAll('.rowCheckbox:checked'));
        if(selected.length === 0) return alert('Select at least one row');

        if(!confirm('Are you sure you want to delete selected rows?')) return;

        const ids = selected.map(cb => cb.closest('tr').getAttribute('data-id'));

        fetch('delete.php', {
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body: JSON.stringify({ids:ids, table:tableName})
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.success){
                selected.forEach(cb => cb.closest('tr').remove());
            } else { alert('Delete failed'); }
        });
    });
});
</script>

</body>
</html>
