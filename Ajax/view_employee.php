<?php
require_once("../config/database_connection.php");

if (!isset($_POST['id'])) {
    echo "Invalid request.";
    exit;
}

$id = (int) $_POST['id'];

$db = new Database();
$conn = $db->connection;

$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $statusText = $row['status'] == 1 ? 'Permanent' : 'Probation';

     if (isset($_POST['json']) && $_POST['json'] === '1') {
        header('Content-Type: application/json');
        echo json_encode($row);
        exit;
    }
    else{
        echo "<ul class='list-group'>
                <li class='list-group-item'><strong>Name:</strong> {$row['name']}</li>
                <li class='list-group-item'><strong>Email:</strong> {$row['email']}</li>
                <li class='list-group-item'><strong>Department:</strong> {$row['department']}</li>
                <li class='list-group-item'><strong>Manager:</strong> {$row['manager']}</li>
                <li class='list-group-item'><strong>Status:</strong> {$statusText}</li>
            </ul>";
    }
} else {
    echo "Employee not found.";
}


?>