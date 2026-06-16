<?php
include "db.php";

header('Content-Type: application/json');
$response = ['success' => false];

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $response['success'] = true;
    } else {
        $response['error'] = $stmt->error;
    }
    $stmt->close();
    $conn->close();
} else {
    $response['error'] = "No valid row tracker parameter target defined.";
}

echo json_encode($response);
exit();
?>