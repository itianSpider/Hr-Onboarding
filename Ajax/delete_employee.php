<?php
    require_once("../config/database_connection.php");

    if (!isset($_POST['id'])) {
        echo "invalid";
        exit;
    }

    $id = (int) $_POST['id'];

    $db = new Database();
    $conn = $db->connection;

    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "deleted";
    } else {
        echo "error";
    }
?>
