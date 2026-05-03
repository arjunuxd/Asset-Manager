<?php
// ============================================
// assign.php - Assign & Return Assets
// ============================================
// Left panel: Assign an available asset to a user.
// Right panel: View active assignments and return them.
// ============================================

session_start();

// Guard: redirect if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

// ---- Read messages passed from actions.php ----
$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';

// ---- Fetch only AVAILABLE assets (for the assign dropdown) ----
$available = $conn->query(
    "SELECT id, name FROM assets WHERE status = 'Available' ORDER BY name ASC"
);

// ---- Fetch all ACTIVE assignments (return_date is NULL = still out) ----
$active = $conn->query("
    SELECT t.id AS txn_id, a.name AS asset_name, t.user_name, t.assigned_date
    FROM transactions t
    JOIN assets a ON t.asset_id = a.id
    WHERE t.return_date IS NULL
    ORDER BY t.assigned_date DESC
");

// ---- Fetch completed transactions (for history section) ----
$history = $conn->query("
    SELECT t.id, a.name AS asset_name, t.user_name, t.assigned_date, t.return_date
    FROM transactions t
    JOIN assets a ON t.asset_id = a.id
    WHERE t.return_date IS NOT NULL
    ORDER BY t.return_date DESC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign / Return – Asset Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Shared Navigation -->
    <?php include 'navbar.php'; ?>

    <div class="container">

        <div class="page-header">
            <h2>🔁 Assign / Return Assets</h2>
            <p>Assign available assets to users or mark them as returned.</p>
        </div>

        <!-- ======= Alert Messages ======= -->
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- ======= Two-Column Layout ======= -->
        <div class="two-col">

            <!-- LEFT: Assign Asset Form -->
            <div class="col-side">
                <div class="card">
                    <h3>📤 Assign Asset</h3>

                    <?php if ($available->num_rows > 0): ?>
                        <form method="POST" action="actions.php">

                            <!-- Tell actions.php this is an assignment -->
                            <input type="hidden" name="action" value="assign_asset">

                            <div class="form-group">
                                <label for="asset_id">Select Asset</label>
                                <select id="asset_id" name="asset_id" required>
                                    <option value="">-- Choose Asset --</option>
                                    <?php while ($row = $available->fetch_assoc()): ?>
                                        <option value="<?= $row['id'] ?>">
                                            <?= htmlspecialchars($row['name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="user_name">User / Student Name</label>
                                <input
                                    type="text"
                                    id="user_name"
                                    name="user_name"
                                    placeholder="e.g. Rahul Kumar"
                                    required
                                    maxlength="100"
                                >
                            </div>

                            <button type="submit" class="btn btn-primary btn-full">
                                📤 Assign Asset
                            </button>

                        </form>
                    <?php else: ?>
                        <!-- No assets are available right now -->
                        <div class="empty-msg">
                            ⚠️ No assets are currently available.<br>
                            <a href="assets.php">Add more assets →</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div><!-- /col-side -->

            <!-- RIGHT: Active Assignments -->
            <div class="col-main">
                <h3>📋 Currently Assigned Assets</h3>

                <?php if ($active->num_rows > 0): ?>
                    <div class="table-scroll"><table>
                        <thead>
                            <tr>
                                <th>Asset</th>
                                <th>Assigned To</th>
                                <th>Assigned Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $active->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['asset_name']) ?></td>
                                <td><?= htmlspecialchars($row['user_name']) ?></td>
                                <td><?= $row['assigned_date'] ?></td>
                                <td>
                                    <!-- Return button — sends transaction ID to actions.php -->
                                    <form method="POST" action="actions.php"
                                          onsubmit="return confirmReturn()">
                                        <input type="hidden" name="action"         value="return_asset">
                                        <input type="hidden" name="transaction_id" value="<?= $row['txn_id'] ?>">
                                        <button type="submit" class="btn btn-warning btn-sm">
                                            📥 Return
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table></div>
                <?php else: ?>
                    <p class="empty-msg">No assets are currently assigned.</p>
                <?php endif; ?>
            </div><!-- /col-main -->

        </div><!-- /two-col -->

        <!-- ======= Transaction History ======= -->
        <div class="section">
            <h3>📜 Return History (Last 10)</h3>

            <?php if ($history->num_rows > 0): ?>
                <div class="table-scroll"><table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Asset</th>
                            <th>User</th>
                            <th>Assigned</th>
                            <th>Returned</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $history->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['asset_name']) ?></td>
                            <td><?= htmlspecialchars($row['user_name']) ?></td>
                            <td><?= $row['assigned_date'] ?></td>
                            <td><?= $row['return_date'] ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table></div>
            <?php else: ?>
                <p class="empty-msg">No returned assets yet.</p>
            <?php endif; ?>
        </div>

    </div><!-- /container -->

    <script src="script.js"></script>
</body>
</html>