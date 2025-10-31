<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? '');
    $address = trim($_POST['customer_address'] ?? '');
    $phone = trim($_POST['customer_phone'] ?? '');
    $total = floatval($_POST['total'] ?? 0);

    if (strlen($name) < 3)
        $errors[] = "Name must be at least 3 characters.";
    if (strlen($address) < 5)
        $errors[] = "Address is too short.";
    if (!preg_match('/^[0-9]{8,15}$/', $phone))
        $errors[] = "Invalid phone number.";
    if ($total <= 0)
        $errors[] = "Cart total must be greater than zero.";

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO orders (customer_name, address, phone, total) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssd", $name, $address, $phone, $total);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Payment successful!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
        }

        $stmt->close();
        $conn->close();
    } else {
        echo json_encode(["status" => "error", "message" => implode("<br>", $errors)]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>