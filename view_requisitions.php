<?php
// Start the session only if it's not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View My Requisitions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">View My Requisitions</h1>

        <!-- Search Bar -->
        <div class="input-group mb-4">
            <input type="text" class="form-control" placeholder="Search requisitions (e.g., REQ-001, Laptop)" id="search-bar" aria-label="Search Requisitions">
            <button class="btn btn-primary" type="button" id="search-button">Search</button>
        </div>

        <!-- Filters Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h2 class="h5">Filters</h2>
            </div>
            <div class="card-body">
                <form class="row g-3">
                    <div class="col-md-4">
                        <label for="status-filter" class="form-label">Status</label>
                        <select class="form-select" id="status-filter">
                            <option value="">All</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="start-date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start-date">
                    </div>
                    <div class="col-md-4">
                        <label for="end-date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end-date">
                    </div>
                    <div class="col-12 text-end">
                        <button type="button" class="btn btn-primary">Apply Filters</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Requisitions Table -->
        <div class="card">
            <div class="card-header">
                <h2 class="h5">My Requisitions</h2>
            </div>
            <div class="card-body">
                <table class="table table-hover" id="requisitions-table">
                    <thead>
                        <tr>
                            <th scope="col">Requisition Number</th>
                            <th scope="col">Item Name</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Status</th>
                            <th scope="col">Submission Date</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Example Rows -->
                        <tr>
                            <td>REQ-001</td>
                            <td>Laptop</td>
                            <td>2</td>
                            <td>Pending</td>
                            <td>2025-04-25</td>
                            <td>
                                <button class="btn btn-sm btn-info text-white">View Details</button>
                            </td>
                        </tr>
                        <tr>
                            <td>REQ-002</td>
                            <td>Office Chairs</td>
                            <td>10</td>
                            <td>Approved</td>
                            <td>2025-04-20</td>
                            <td>
                                <button class="btn btn-sm btn-info text-white">View Details</button>
                            </td>
                        </tr>
                        <tr>
                            <td>REQ-003</td>
                            <td>Projector</td>
                            <td>1</td>
                            <td>Rejected</td>
                            <td>2025-04-18</td>
                            <td>
                                <button class="btn btn-sm btn-info text-white">View Details</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Example search functionality for the front end
        document.getElementById('search-button').addEventListener('click', () => {
            const searchTerm = document.getElementById('search-bar').value.toLowerCase();
            const table = document.getElementById('requisitions-table').getElementsByTagName('tbody')[0];
            const rows = table.getElementsByTagName('tr');

            for (let row of rows) {
                const cells = row.getElementsByTagName('td');
                let match = false;

                for (let cell of cells) {
                    if (cell.textContent.toLowerCase().includes(searchTerm)) {
                        match = true;
                        break;
                    }
                }

                row.style.display = match ? '' : 'none';
            }
        });
    </script>
</body>
</html>