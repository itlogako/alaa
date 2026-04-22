<?php
session_start();
include('config.php');

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fetch form data
    $department = $_POST['department'] ?? null; // Updated from 'cost_center'
    $item_name = $_POST['item_name'] ?? '';
    $quantity = $_POST['quantity'] ?? 0;
    $unit_of_measure = $_POST['unit_of_measure'] ?? '';
    $required_date = $_POST['required_date'] ?? '';
    $delivery_location = $_POST['delivery_location'] ?? '';
    $reason = $_POST['reason'] ?? '';
    $suggested_vendor = $_POST['suggested_vendor'] ?? '';
    $user_id = $_SESSION['user_id'] ?? null; // Ensure user_id is set
    $status = "Pending Approval";

    // Validate required fields
    if (!$department) {
        die("Error: Department cannot be null.");
    }
    if (!$user_id) {
        die("Error: User not logged in.");
    }

    // Handle file uploads
    $attachments = [];
    if (!empty($_FILES['attachments']['name'][0])) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        foreach ($_FILES['attachments']['name'] as $key => $filename) {
            $file_tmp = $_FILES['attachments']['tmp_name'][$key];
            $file_path = $upload_dir . basename($filename);
            if (is_uploaded_file($file_tmp)) {
                if (move_uploaded_file($file_tmp, $file_path)) {
                    $attachments[] = $file_path;
                } else {
                    echo "Failed to move uploaded file: " . $filename;
                }
            } else {
                echo "File upload error: " . $filename;
            }
        }
    }

    // Serialize attachments for storage
    $attachments_serialized = serialize($attachments);

    // Generate unique requisition number
    $requisition_number = "REQ-" . time();

    // Save requisition to database
    $sql = "INSERT INTO requisitions (department, item_name, quantity, unit_of_measure, required_date, delivery_location, reason, suggested_vendor, attachments, status, user_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisssssssi", $department, $item_name, $quantity, $unit_of_measure, $required_date, $delivery_location, $reason, $suggested_vendor, $attachments_serialized, $status, $user_id);

    if ($stmt->execute()) {
        echo "Requisition submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>