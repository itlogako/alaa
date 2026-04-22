<?php
// Start the session only if it's not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Sample static data (replace with actual requisition data from the database)
$selected_requisitions = [
    ['item_name' => 'Laptop', 'quantity' => 2, 'delivery_location' => '123 Office St', 'unit_price' => 1000],
    ['item_name' => 'Office Chairs', 'quantity' => 10, 'delivery_location' => '123 Office St', 'unit_price' => 150],
];

// Generate PO Number (in a real application, generate this dynamically from the database)
$po_number = 'PO-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
$po_date = date('Y-m-d'); // Current date
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Purchase Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Generate Purchase Order</h1>

        <form action="save_po.php" method="POST">
            <!-- PO Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="h5">Purchase Order Details</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="po-number" class="form-label">PO Number</label>
                            <input type="text" class="form-control" id="po-number" name="po_number" value="<?= $po_number ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="po-date" class="form-label">PO Date</label>
                            <input type="date" class="form-control" id="po-date" name="po_date" value="<?= $po_date ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="shipping-address" class="form-label">Shipping Address</label>
                            <input type="text" class="form-control" id="shipping-address" name="shipping_address" value="<?= $selected_requisitions[0]['delivery_location'] ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="billing-address" class="form-label">Billing Address</label>
                            <input type="text" class="form-control" id="billing-address" name="billing_address" placeholder="Enter Billing Address">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vendor Selection -->
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="h5">Vendor Information</h2>
                </div>
                <div class="card-body">
                    <label for="vendor" class="form-label">Select Vendor</label>
                    <input type="text" class="form-control" id="vendor" name="vendor" placeholder="Search and select a vendor">
                </div>
            </div>

            <!-- Items Table -->
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="h5">Items</h2>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $grand_total = 0;
                            foreach ($selected_requisitions as $req): 
                                $total_price = $req['quantity'] * $req['unit_price'];
                                $grand_total += $total_price;
                            ?>
                                <tr>
                                    <td><?= $req['item_name'] ?></td>
                                    <td><?= $req['quantity'] ?></td>
                                    <td>
                                        <input type="number" class="form-control" name="unit_price[]" value="<?= $req['unit_price'] ?>" step="0.01">
                                    </td>
                                    <td><?= number_format($total_price, 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Grand Total</th>
                                <th><?= number_format($grand_total, 2) ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="h5">Additional Information</h2>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="payment-terms" class="form-label">Payment Terms</label>
                        <input type="text" class="form-control" id="payment-terms" name="payment_terms" placeholder="Enter Payment Terms">
                    </div>
                    <div class="mb-3">
                        <label for="shipping-terms" class="form-label">Shipping Terms</label>
                        <input type="text" class="form-control" id="shipping-terms" name="shipping_terms" placeholder="Enter Shipping Terms">
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes/Special Instructions</label>
                        <textarea class="form-control" id="notes" name="notes" rows="4" placeholder="Enter any additional notes or instructions"></textarea>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="text-end">
                <button type="submit" class="btn btn-success">Save as Draft</button>
                <button type="button" class="btn btn-primary" onclick="previewPO()">Preview PO</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewPO() {
            alert("Preview functionality is not implemented yet!");
        }
    </script>
</body>
</html>