<?php
include "db.php";

header('Content-Type: application/json');
$response = ['success' => false];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $department = $_POST['department'] ?? '';
    $salary = $_POST['salary'] ?? 0; 

    if(!empty($name) && !empty($email)) {
        $stmt = $conn->prepare("INSERT INTO employees (name, email, department, salary) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssd", $name, $email, $department, $salary);

        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['error'] = $stmt->error;
        }
        $stmt->close();
    } else {
        $response['error'] = "Required form fields are missing.";
    }
    $conn->close();
}

echo json_encode($response);
exit();
?>