<?php
// ============================================
// assets.php - Asset Management Page
// ============================================
// Shows all assets in a table.
// Includes an "Add Asset" form on the same page.
// Allows deleting assets.
// ============================================

session_start();

// Guard: redirect if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

// ---- Read success/error messages from URL (set by actions.php) ----
$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';

// ---- Fetch all assets from database ----
$assets = $conn->query("SELECT * FROM assets ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assets – Asset Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Shared Navigation -->
    <?php include 'navbar.php'; ?>

    <div class="container">

        <div class="page-header">
            <h2>📦 Asset Management</h2>
            <p>Add, view, and delete assets in the system.</p>
        </div>

        <!-- ======= Alert Messages ======= -->
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- ======= Two-Column Layout ======= -->
        <!-- col-side (form) first on mobile via CSS order -->
        <div class="two-col two-col-assets">

            <!-- FORM: Add Asset (shown first on mobile via order:-1) -->
            <div class="col-side">
                <div class="card">
                    <h3>➕ Add New Asset</h3>
                    <form method="POST" action="actions.php">
                        <input type="hidden" name="action" value="add_asset">
                        <div class="form-group">
                            <label for="asset_name">Asset Name</label>
                            <input
                                type="text"
                                id="asset_name"
                                name="asset_name"
                                placeholder="e.g. Dell Laptop #3"
                                required
                                maxlength="100"
                            >
                        </div>
                        <button type="submit" class="btn btn-primary btn-full">
                            ➕ Add Asset
                        </button>
                    </form>
                </div>
            </div><!-- /col-side -->

            <!-- TABLE: All Assets -->
            <div class="col-main">
                <h3>All Assets</h3>

                <?php if ($assets->num_rows > 0): ?>
                    <div class="table-scroll"><table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Asset Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $assets->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td>
                                    <?php if ($row['status'] === 'Available'): ?>
                                        <span class="badge badge-available">✅ Available</span>
                                    <?php else: ?>
                                        <span class="badge badge-inuse">🔄 In Use</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'Available'): ?>
                                        <form method="POST" action="actions.php"
                                              onsubmit="return confirmDelete()">
                                            <input type="hidden" name="action"   value="delete_asset">
                                            <input type="hidden" name="asset_id" value="<?= $row['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                🗑 Delete
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted">In Use</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table></div>
                <?php else: ?>
                    <p class="empty-msg">No assets found. Add one using the form above.</p>
                <?php endif; ?>
            </div><!-- /col-main -->

        </div><!-- /two-col -->

    </div><!-- /container -->

    <script src="script.js"></script>
</body>
</html>