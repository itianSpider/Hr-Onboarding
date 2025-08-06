<?php 
session_start();
require_once("../config/database_connection.php");

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$db = new Database();
$conn = $db->connection;

$sql = "SELECT * FROM users WHERE user_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['user_password'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['user_name'],
            'email' => $user['user_email'],
        ];
        echo "true";
    } else {
        echo "false";
    }
} else {
    echo "false";
}
?>