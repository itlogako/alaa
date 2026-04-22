<?php
// Include database connection
include('config.php');

// Fetch counts from the database
$total_requisitions = $conn->query("SELECT COUNT(*) as count FROM requisitions")->fetch_assoc()['count'] ?? 0;
$pending_requisitions = $conn->query("SELECT COUNT(*) as count FROM requisitions WHERE status = 'Pending Approval'")->fetch_assoc()['count'] ?? 0;
$approved_requisitions = $conn->query("SELECT COUNT(*) as count FROM requisitions WHERE status = 'Approved'")->fetch_assoc()['count'] ?? 0;
$rejected_requisitions = $conn->query("SELECT COUNT(*) as count FROM requisitions WHERE status = 'Rejected'")->fetch_assoc()['count'] ?? 0;
$draft_requisitions = $conn->query("SELECT COUNT(*) as count FROM requisitions WHERE status = 'Draft'")->fetch_assoc()['count'] ?? 0;
?>
<div class="dashboard-container">
    <!-- Total Requisitions -->
    <div class="card" style="background-color: #007bff; color: white;">
        <h3><?php echo $total_requisitions; ?></h3>
        <p>Total Requisitions</p>
    </div>

    <!-- Pending Requisitions -->
    <div class="card" style="background-color: #ffc107; color: white;">
        <h3><?php echo $pending_requisitions; ?></h3>
        <p>Pending Requisitions</p>
    </div>

    <!-- Approved Requisitions -->
    <div class="card" style="background-color: #28a745; color: white;">
        <h3><?php echo $approved_requisitions; ?></h3>
        <p>Approved Requisitions</p>
    </div>

    <!-- Rejected Requisitions -->
    <div class="card" style="background-color: #dc3545; color: white;">
        <h3><?php echo $rejected_requisitions; ?></h3>
        <p>Rejected Requisitions</p>
    </div>

    <!-- Draft Requisitions -->
    <div class="card" style="background-color: #6c757d; color: white;">
        <h3><?php echo $draft_requisitions; ?></h3>
        <p>Draft Requisitions</p>
    </div>
</div>