<?php
// ============================================
// dashboard.php - Admin Dashboard
// ============================================
// Shows: Total, Available, and Assigned asset counts
// ============================================

session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// Include database connection
require_once 'db.php';

// ---- Fetch statistics from the assets table ----

// Total number of assets
$totalResult    = $conn->query("SELECT COUNT(*) AS total FROM assets");
$totalRow       = $totalResult->fetch_assoc();
$totalAssets    = $totalRow['total'];

// Assets currently available
$availResult    = $conn->query("SELECT COUNT(*) AS total FROM assets WHERE status = 'Available'");
$availRow       = $availResult->fetch_assoc();
$availAssets    = $availRow['total'];

// Assets currently in use
$usedResult     = $conn->query("SELECT COUNT(*) AS total FROM assets WHERE status = 'In Use'");
$usedRow        = $usedResult->fetch_assoc();
$usedAssets     = $usedRow['total'];

// ---- Recent transactions (last 5) ----
$recentQuery = "
    SELECT t.id, a.name AS asset_name, t.user_name, t.assigned_date, t.return_date
    FROM transactions t
    JOIN assets a ON t.asset_id = a.id
    ORDER BY t.id DESC
    LIMIT 5
";
$recentResult = $conn->query($recentQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Asset Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- ======= Top Navigation Bar ======= -->
    <?php include 'navbar.php'; ?>

    <div class="container">

        <div class="page-header">
            <h2>📊 Dashboard</h2>
            <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</p>
        </div>

        <!-- ======= Stat Cards ======= -->
        <div class="stats-grid">

            <div class="stat-card stat-total">
                <div class="stat-label">Total Assets</div>
                <div class="stat-bottom">
                    <div class="stat-value"><?= $totalAssets ?></div>
                    <div class="stat-icon">🗂️</div>
                </div>
            </div>

            <div class="stat-card stat-available">
                <div class="stat-label">Available</div>
                <div class="stat-bottom">
                    <div class="stat-value"><?= $availAssets ?></div>
                    <div class="stat-icon">✅</div>
                </div>
            </div>

            <div class="stat-card stat-inuse">
                <div class="stat-label">In Use</div>
                <div class="stat-bottom">
                    <div class="stat-value"><?= $usedAssets ?></div>
                    <div class="stat-icon">🔄</div>
                </div>
            </div>

        </div>

        <!-- ======= Quick Action Buttons ======= -->
        <div class="quick-actions">
            <h3>Quick Actions</h3>
            <div class="action-buttons">
                <a href="assets.php" class="btn btn-primary">📦 Manage Assets</a>
                <a href="assign.php" class="btn btn-secondary">🔁 Assign / Return</a>
            </div>
        </div>

        <!-- ======= Recent Transactions Table ======= -->
        <div class="section">
            <h3>🕒 Recent Transactions</h3>

            <?php if ($recentResult->num_rows > 0): ?>
                <div class="table-scroll"><table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Asset</th>
                            <th>User</th>
                            <th>Assigned Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recentResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['asset_name']) ?></td>
                            <td><?= htmlspecialchars($row['user_name']) ?></td>
                            <td><?= $row['assigned_date'] ?></td>
                            <td><?= $row['return_date'] ?? '—' ?></td>
                            <td>
                                <?php if ($row['return_date']): ?>
                                    <span class="badge badge-available">Returned</span>
                                <?php else: ?>
                                    <span class="badge badge-inuse">In Use</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table></div>
            <?php else: ?>
                <p class="empty-msg">No transactions yet. Assign an asset to get started.</p>
            <?php endif; ?>
        </div>

    </div><!-- /container -->

    <script src="script.js"></script>
</body>
</html>