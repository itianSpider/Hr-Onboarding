<?php 

require_once("../config/database_connection.php");
require_once("../config/mongo_connection.php");
require_once("../helpers/send_email.php");
session_start();
$mongoManager = getMongoManager(); 
$bulk = new MongoDB\Driver\BulkWrite;

$db = new Database();
$conn = $db->connection;

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$department = trim($_POST['department'] ?? '');
$manager = trim($_POST['manager'] ?? '');
$status = (int) ($_POST['status'] ?? 0);

$id = trim($_POST['id'] ?? '');
$isEdit = !empty($id);

$status = $status == 1 ? "Permenent" : "Probation";

if (empty($name) || empty($email) || empty($department) || empty($manager)) {
    echo "Please fill in all required fields.";
    exit;
}

if ($isEdit) {
    $sql = "UPDATE employees SET name=?, email=?, department=?, manager=?, status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $name, $email, $department, $manager, $status, $id);
} else {
    $sql = "INSERT INTO employees (name, email, department, manager, status) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $department, $manager, $status);
}

// $sql = "INSERT INTO employees (name, email, department, manager, status) VALUES (?, ?, ?, ?, ?)";
// $stmt = $conn->prepare($sql);
// $stmt->bind_param("sssss", $name, $email, $department, $manager, $status);

if ($stmt->execute()) {

    $action = $isEdit ? 'UPDATE_EMPLOYEE' : 'CREATE_EMPLOYEE';
    $empLogId = $isEdit ? (int)$id : $stmt->insert_id;

    $bulk->insert([
        'action' => $action,
        'employee_id' => $empLogId,
        'timestamp' => date("Y-m-d H:i:s")
    ]);

     try {
        $mongoManager->executeBulkWrite('Hr-onboarding.logs', $bulk);
    } catch (MongoDB\Driver\Exception\Exception $e) {
        echo "saved_but_log_failed";
        exit;
    }

    
    //sending Email Notification 

    if(!$isEdit){
        $subject = "New Employee Added to HR System";

        $subject = "New Employee Added to HR System";
        $body = "
            <h3>Employee Created</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Department:</strong> $department</p>
            <p><strong>Status:</strong> $status</p>
        ";

        $cc = "ManagerTestEMail@yopmail.com"; // Fetech Manager's Email from DB 

        sendEmail("$email", $subject, $body , $cc);

    }


     if (isset($_FILES['document'])) {

        $fileName = $_FILES['document']['name'];
        $tmpPath = $_FILES['document']['tmp_name'];
        $storagePath = "../uploads/" . time() . "_" . basename($fileName);

        if (move_uploaded_file($tmpPath, $storagePath)) {
            $_SESSION['upload_path'] = $storagePath;
            $_SESSION['employee_id'] = $empLogId;
            $_SESSION['original_file_name'] = $fileName;

            echo json_encode([
                "status" => "redirect",
                "redirect_url" => "../hr-onboarding/helpers/google-drive-callback.php"
            ]);
            exit;
        }
    }else{
        echo "File upload failed.";
        exit;
    }
    
} else {
    echo "Error adding employee.";
}

?>