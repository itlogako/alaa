<?php
session_start();
include('config.php'); // Include your database connection

try {
    // Enable error reporting for debugging
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    // Check if the request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method.");
    }

    // Validate session
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        throw new Exception("User not logged in.");
    }

    // Collect form data
    $department = $_POST['department'] ?? null;
    $item_name = $_POST['item_name'] ?? null;
    $quantity = $_POST['quantity'] ?? null;
    $unit_of_measure = $_POST['unit_of_measure'] ?? null;
    $required_date = $_POST['required_date'] ?? null;
    $delivery_location = $_POST['delivery_location'] ?? null;
    $reason = $_POST['reason'] ?? null;
    $suggested_vendor = $_POST['suggested_vendor'] ?? null;

    // Validate required fields
    if (!$department || !$item_name || !$quantity || !$unit_of_measure || !$required_date || !$delivery_location) {
        throw new Exception("Missing required fields.");
    }

    // Handle file uploads
    $attachments = [];
    if (!empty($_FILES['attachments']['name'][0])) {
        foreach ($_FILES['attachments']['name'] as $key => $filename) {
            $file_tmp = $_FILES['attachments']['tmp_name'][$key];
            $file_path = "uploads/" . basename($filename);

            if (!move_uploaded_file($file_tmp, $file_path)) {
                throw new Exception("Failed to upload file: $filename");
            }

            $attachments[] = $file_path;
        }
    }
    $attachments_serialized = serialize($attachments);

    // Save draft to database
    $status = "Draft";
    $sql = "INSERT INTO requisitions (department, item_name, quantity, unit_of_measure, required_date, delivery_location, reason, suggested_vendor, attachments, status, user_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisssssssi", $department, $item_name, $quantity, $unit_of_measure, $required_date, $delivery_location, $reason, $suggested_vendor, $attachments_serialized, $status, $user_id);

    if (!$stmt->execute()) {
        throw new Exception("Database error: " . $stmt->error);
    }

    echo json_encode(['success' => true, 'message' => 'Draft saved successfully.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>