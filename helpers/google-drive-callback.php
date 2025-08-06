<?php

require_once '../libs/google-api-php-client/vendor/autoload.php';
session_start();

$client = new Google_Client();
$client->setAuthConfig('../config/credentials.json');
$client->setRedirectUri('http://localhost/hr-onboarding/helpers/google-drive-callback.php');
$client->addScope(Google_Service_Drive::DRIVE_FILE);
$client->setAccessType('offline');


if (!isset($_GET['code'])) {

    if (!isset($_SESSION['upload_path'], $_SESSION['employee_id'], $_SESSION['original_file_name'])) {
        echo "Session data missing. Cannot proceed.";
        exit;
    }

    header('Location: ' . $client->createAuthUrl());
    exit;
}

try {
    $client->authenticate($_GET['code']);
    $token = $client->getAccessToken();
    $client->setAccessToken($token);

    $driveService = new Google_Service_Drive($client);

    $filePath = $_SESSION['upload_path'];
    $fileName = $_SESSION['original_file_name'];

    $fileMeta = new Google_Service_Drive_DriveFile([
        'name' => $fileName,
        'parents' => ['root']
    ]);

    $content = file_get_contents($filePath);

    $uploadedFile = $driveService->files->create($fileMeta, [
        'data' => $content,
        'uploadType' => 'multipart',
        'fields' => 'id'
    ]);

    $fileId = $uploadedFile->id;
    $fileLink = "https://drive.google.com/file/d/{$fileId}/view";

    require_once '../config/database_connection.php';
    $db = new Database();
    $conn = $db->connection;

    $emp_id = $_SESSION['employee_id'];
    $stmt = $conn->prepare("INSERT INTO employee_documents (employee_id, file_url) VALUES (?, ?)");
    $stmt->bind_param("is", $emp_id, $fileLink);
    $stmt->execute();

    require_once '../config/mongo_connection.php';
    $mongo = getMongoManager();
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->insert([
        'action' => 'UPLOAD_DOCUMENT',
        'employee_id' => $emp_id,
        'file_name' => $fileName,
        'timestamp' => date("Y-m-d H:i:s")
    ]);
    $mongo->executeBulkWrite('Hr-onboarding.logs', $bulk);


    if (file_exists($filePath)) {
        unlink($filePath);
    }
    unset($_SESSION['upload_path'], $_SESSION['employee_id'], $_SESSION['original_file_name']);
    header("Location: ../dashboard.php?upload=success");
    exit;

} catch (Exception $e) {
    echo "Upload failed: " . $e->getMessage();
}
