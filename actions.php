<?php
// ============================================
// actions.php - Backend Action Handler
// ============================================
// Handles all form POST actions:
//   - add_asset
//   - delete_asset
//   - assign_asset
//   - return_asset
//
// After each action, redirects back with a
// success or error message in the URL.
// ============================================

session_start();

// Guard: must be logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// Guard: must be a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit();
}

require_once 'db.php';

// Read which action to perform
$action = $_POST['action'] ?? '';

// ============================================
// ACTION: Add a new asset
// ============================================
if ($action === 'add_asset') {

    // Sanitize the input
    $name = trim($conn->real_escape_string($_POST['asset_name'] ?? ''));

    if (empty($name)) {
        redirect('assets.php', '', 'Asset name cannot be empty.');
    }

    // Insert into assets table with default status "Available"
    $sql = "INSERT INTO assets (name, status) VALUES ('$name', 'Available')";

    if ($conn->query($sql)) {
        redirect('assets.php', 'Asset added successfully!');
    } else {
        redirect('assets.php', '', 'Failed to add asset: ' . $conn->error);
    }
}

// ============================================
// ACTION: Delete an asset
// ============================================
elseif ($action === 'delete_asset') {

    $asset_id = intval($_POST['asset_id'] ?? 0);

    if ($asset_id <= 0) {
        redirect('assets.php', '', 'Invalid asset ID.');
    }

    // Safety check: don't allow deleting assets that are "In Use"
    $check = $conn->query("SELECT status FROM assets WHERE id = $asset_id");
    if ($check->num_rows === 0) {
        redirect('assets.php', '', 'Asset not found.');
    }

    $asset = $check->fetch_assoc();
    if ($asset['status'] === 'In Use') {
        redirect('assets.php', '', 'Cannot delete an asset that is currently In Use. Return it first.');
    }

    // Delete the asset (transactions are cascade-deleted via FK)
    if ($conn->query("DELETE FROM assets WHERE id = $asset_id")) {
        redirect('assets.php', 'Asset deleted successfully.');
    } else {
        redirect('assets.php', '', 'Failed to delete: ' . $conn->error);
    }
}

// ============================================
// ACTION: Assign an asset to a user
// ============================================
elseif ($action === 'assign_asset') {

    $asset_id  = intval($_POST['asset_id']  ?? 0);
    $user_name = trim($conn->real_escape_string($_POST['user_name'] ?? ''));
    $date      = date('Y-m-d'); // Today's date

    if ($asset_id <= 0 || empty($user_name)) {
        redirect('assign.php', '', 'Please select an asset and enter a user name.');
    }

    // Check that the asset exists and is Available
    $check = $conn->query("SELECT status FROM assets WHERE id = $asset_id");
    if ($check->num_rows === 0) {
        redirect('assign.php', '', 'Asset not found.');
    }

    $asset = $check->fetch_assoc();
    if ($asset['status'] !== 'Available') {
        redirect('assign.php', '', 'This asset is already In Use. Please choose an available asset.');
    }

    // Begin transaction to ensure both queries succeed together
    $conn->begin_transaction();
    try {
        // 1) Create a transaction record
        $conn->query(
            "INSERT INTO transactions (asset_id, user_name, assigned_date)
             VALUES ($asset_id, '$user_name', '$date')"
        );

        // 2) Update asset status to "In Use"
        $conn->query("UPDATE assets SET status = 'In Use' WHERE id = $asset_id");

        $conn->commit();
        redirect('assign.php', 'Asset assigned successfully to ' . htmlspecialchars($user_name) . '!');

    } catch (Exception $e) {
        $conn->rollback();
        redirect('assign.php', '', 'Assignment failed: ' . $e->getMessage());
    }
}

// ============================================
// ACTION: Return an asset
// ============================================
elseif ($action === 'return_asset') {

    $transaction_id = intval($_POST['transaction_id'] ?? 0);

    if ($transaction_id <= 0) {
        redirect('assign.php', '', 'Invalid transaction.');
    }

    // Get the transaction to find asset_id
    $result = $conn->query(
        "SELECT * FROM transactions WHERE id = $transaction_id AND return_date IS NULL"
    );

    if ($result->num_rows === 0) {
        redirect('assign.php', '', 'Transaction not found or already returned.');
    }

    $txn      = $result->fetch_assoc();
    $asset_id = intval($txn['asset_id']);
    $today    = date('Y-m-d');

    // Begin transaction for atomicity
    $conn->begin_transaction();
    try {
        // 1) Set return_date on the transaction record
        $conn->query(
            "UPDATE transactions SET return_date = '$today'
             WHERE id = $transaction_id"
        );

        // 2) Set asset status back to "Available"
        $conn->query("UPDATE assets SET status = 'Available' WHERE id = $asset_id");

        $conn->commit();
        redirect('assign.php', 'Asset returned successfully!');

    } catch (Exception $e) {
        $conn->rollback();
        redirect('assign.php', '', 'Return failed: ' . $e->getMessage());
    }
}

// Unknown action
else {
    redirect('dashboard.php', '', 'Unknown action.');
}

// ============================================
// Helper: Redirect with optional message
// ============================================
function redirect($page, $success = '', $error = '') {
    $params = [];
    if ($success) $params[] = 'success=' . urlencode($success);
    if ($error)   $params[] = 'error='   . urlencode($error);
    $query = $params ? '?' . implode('&', $params) : '';
    header("Location: $page$query");
    exit();
}
?>