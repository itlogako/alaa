<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Requisition</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Create Requisition</h1>

        <!-- Basic Information Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h2 class="h5">Basic Information</h2>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="item-name" class="form-label">Item Name/Description</label>
                    <input type="text" class="form-control" id="item-name" placeholder="Enter item name or description">
                </div>
                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" class="form-control" id="quantity" min="1" placeholder="Enter quantity">
                </div>
                <div class="mb-3">
                    <label for="unit-measure" class="form-label">Unit of Measure</label>
                    <select class="form-select" id="unit-measure">
                        <option value="each">Each</option>
                        <option value="box">Box</option>
                        <option value="set">Set</option>
                        <option value="kg">Kg</option>
                        <option value="liter">Liter</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Delivery Details Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h2 class="h5">Delivery Details</h2>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="delivery-date" class="form-label">Required Delivery Date</label>
                    <input type="date" class="form-control" id="delivery-date">
                </div>
                <div class="mb-3">
                    <label for="delivery-location" class="form-label">Delivery Location</label>
                    <input type="text" class="form-control" id="delivery-location" placeholder="Enter delivery location">
                </div>
            </div>
        </div>

        <!-- Budget Information Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h2 class="h5">Budget Information</h2>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="cost-center" class="form-label">Cost Center/Department</label>
                    <select class="form-select" id="cost-center">
                        <option value="finance">Finance</option>
                        <option value="hr">HR</option>
                        <option value="it">IT</option>
                        <option value="operations">Operations</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Optional Information Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h2 class="h5">Optional Information</h2>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="reason" class="form-label">Reason for Request</label>
                    <textarea class="form-control" id="reason" rows="4" placeholder="Enter reason for request"></textarea>
                </div>
                <div class="mb-3">
                    <label for="attachments" class="form-label">Attachments</label>
                    <input type="file" class="form-control" id="attachments" multiple>
                </div>
                <div class="mb-3">
                    <label for="vendor" class="form-label">Suggested Vendor</label>
                    <input type="text" class="form-control" id="vendor" placeholder="Enter suggested vendor">
                </div>
            </div>
        </div>

        <!-- Add Item Button -->
        <div class="text-center mb-4">
            <button class="btn btn-primary">+ Add Another Item</button>
        </div>

        <!-- Actions -->
        <div class="text-center">
            <button class="btn btn-success me-2">Submit Requisition</button>
            <button class="btn btn-warning me-2">Save as Draft</button>
            <button class="btn btn-danger">Cancel</button>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>