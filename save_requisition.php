<?php
session_start(); // You likely need to start the session to access user information

$conn = new mysqli("sql12.freesqldatabase.com", "sql12779990", "pEyrCQHMbp", "sql12779990");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Assuming you have the user's ID stored in a session variable like $_SESSION['user_id']
if (!isset($_SESSION['user_id'])) {
    die("User not logged in."); // Or handle this appropriately
}
$user_id = $_SESSION['user_id'];

$item_names = $_POST['item_name'];
$quantities = $_POST['quantity'];
$unit_measures = $_POST['unit_measure'];
$delivery_date = $_POST['delivery_date'];
$delivery_location = $_POST['delivery_location'];
$cost_center = $_POST['cost_center'];
$reason = $_POST['reason'];
$vendor = $_POST['vendor'];

// Handle attachments (optional)
$attachments = [];
if (isset($_FILES['attachments'])) {
    $uploadDir = "uploads/"; // Make sure this directory exists and is writable
    foreach ($_FILES['attachments']['tmp_name'] as $key => $tmpName) {
        if (!empty($tmpName)) {
            $fileName = basename($_FILES['attachments']['name'][$key]);
            $targetPath = $uploadDir . uniqid() . "_" . $fileName;
            if (move_uploaded_file($tmpName, $targetPath)) {
                $attachments[] = $targetPath;
            }
        }
    }
}
$attachments_str = !empty($attachments) ? implode(",", $attachments) : null;

$requisition_saved = false; // Flag to track if the requisition was saved

// Insert requisition (main record) - INCLUDE user_id
$stmt = $conn->prepare("INSERT INTO requisitions (user_id, delivery_date, delivery_location, cost_center, reason, vendor, attachments) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssss", $user_id, $delivery_date, $delivery_location, $cost_center, $reason, $vendor, $attachments_str); // Note the 'i' for integer user_id
if ($stmt->execute()) {
    $requisition_id = $stmt->insert_id;
    $stmt->close();

    $items_saved = true;
    // Insert each item
    $stmt = $conn->prepare("INSERT INTO requisition_items (requisition_id, item_name, quantity, unit_measure) VALUES (?, ?, ?, ?)");
    for ($i = 0; $i < count($item_names); $i++) {
        $stmt->bind_param("isis", $requisition_id, $item_names[$i], $quantities[$i], $unit_measures[$i]);
        if (!$stmt->execute()) {
            $items_saved = false;
            echo '<div class="alert alert-danger" role="alert">Error saving item: ' . $stmt->error . '</div>';
            break;
        }
    }
    $stmt->close();

    if ($items_saved) {
        $requisition_saved = true;
    }
} else {
    echo '<div class="alert alert-danger" role="alert">Error saving requisition: ' . $stmt->error . '</div>';
}

$conn->close();

if ($requisition_saved):
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Requisition Status</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-success" role="alert">
            Requisition saved successfully!
        </div>
        </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
<?php
endif;
?>