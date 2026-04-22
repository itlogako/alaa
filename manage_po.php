<?php
// Start the session only if it's not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Sample static data (replace with actual data from the database)
$purchase_orders = [
    [
        'po_number' => 'PO-001',
        'vendor' => 'ABC Supplies',
        'status' => 'Draft',
        'creation_date' => '2025-04-25',
        'total_amount' => 2000.00
    ],
    [
        'po_number' => 'PO-002',
        'vendor' => 'XYZ Office Solutions',
        'status' => 'Sent',
        'creation_date' => '2025-04-20',
        'total_amount' => 1500.00
    ],
    [
        'po_number' => 'PO-003',
        'vendor' => 'Office Essentials Co.',
        'status' => 'Draft',
        'creation_date' => '2025-04-18',
        'total_amount' => 500.00
    ],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Purchase Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Manage Purchase Orders</h1>

        <!-- Purchase Orders Table -->
        <div class="card">
            <div class="card-header">
                <h2 class="h5">Generated Purchase Orders</h2>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>PO Number</th>
                            <th>Vendor</th>
                            <th>Status</th>
                            <th>Creation Date</th>
                            <th>Total Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($purchase_orders as $po): ?>
                            <tr>
                                <td><?= $po['po_number'] ?></td>
                                <td><?= $po['vendor'] ?></td>
                                <td>
                                    <span class="badge bg-<?= $po['status'] === 'Sent' ? 'success' : 'secondary' ?>">
                                        <?= $po['status'] ?>
                                    </span>
                                </td>
                                <td><?= $po['creation_date'] ?></td>
                                <td>$<?= number_format($po['total_amount'], 2) ?></td>
                                <td>
                                    <a href="view_po.php?po_number=<?= $po['po_number'] ?>" class="btn btn-sm btn-info text-white">View</a>
                                    <?php if ($po['status'] === 'Draft'): ?>
                                        <a href="send_po.php?po_number=<?= $po['po_number'] ?>" class="btn btn-sm btn-primary">Send</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>