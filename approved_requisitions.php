<?php
// Start the session only if it's not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Sample static data to simulate approved requisitions
// Replace this with a database query in a real application
$approved_requisitions = [
    ['req_number' => 'REQ-001', 'requester' => 'John Doe', 'item_name' => 'Laptop', 'quantity' => 2, 'approval_date' => '2025-04-25'],
    ['req_number' => 'REQ-002', 'requester' => 'Jane Smith', 'item_name' => 'Office Chairs', 'quantity' => 10, 'approval_date' => '2025-04-20'],
    ['req_number' => 'REQ-003', 'requester' => 'Chris Brown', 'item_name' => 'Projector', 'quantity' => 1, 'approval_date' => '2025-04-18'],
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Approved Requisitions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">View Approved Requisitions</h1>

        <!-- Approved Requisitions Table -->
        <div class="card">
            <div class="card-header">
                <h2 class="h5">Approved Requisitions</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="generate_po.php">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col"><input type="checkbox" id="select-all"></th> <!-- Checkbox for selecting all -->
                                <th scope="col">Requisition Number</th>
                                <th scope="col">Requester</th>
                                <th scope="col">Item Name</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Approval Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($approved_requisitions as $req): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="selected_requisitions[]" value="<?= $req['req_number'] ?>">
                                    </td>
                                    <td><?= $req['req_number'] ?></td>
                                    <td><?= $req['requester'] ?></td>
                                    <td><?= $req['item_name'] ?></td>
                                    <td><?= $req['quantity'] ?></td>
                                    <td><?= $req['approval_date'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Generate Purchase Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Select/Deselect all checkboxes
        document.getElementById('select-all').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('input[name="selected_requisitions[]"]');
            for (let checkbox of checkboxes) {
                checkbox.checked = this.checked;
            }
        });
    </script>
</body>
</html>