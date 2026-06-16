<?php
include "db.php";


header('Content-Type: application/json');

$response = ['success' => false];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $department = isset($_POST['department']) ? trim($_POST['department']) : '';
    $salary = isset($_POST['salary']) ? floatval($_POST['salary']) : 0;

    
    if ($id > 0 && !empty($name) && !empty($email)) {
        
        
        $stmt = $conn->prepare("UPDATE employees SET name=?, email=?, department=?, salary=? WHERE id=?");
        $stmt->bind_param("sssdi", $name, $email, $department, $salary, $id);

        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['error'] = "Database updated failure execution: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        $response['error'] = "Required form parameter fields are missing or invalid.";
    }
    
    $conn->close();
} else {
    $response['error'] = "Invalid system request method.";
}


echo json_encode($response);
exit();
?>