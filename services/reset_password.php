<?php
require_once __DIR__ . '/../db.php';
header('Content-Type: application/json');

$response = ['success'=>false,'message'=>''];

if(empty($_POST['token']) || empty($_POST['password']) || empty($_POST['password_confirm'])){
    $response['message'] = 'Invalid request.';
    echo json_encode($response);
    exit;
}

if($_POST['password'] !== $_POST['password_confirm']){
    $response['message'] = 'Passwords do not match.';
    echo json_encode($response);
    exit;
}

$token = $_POST['token'];
$newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Verify token
$token = $_POST['token'];
$stmt = $conn->prepare("SELECT id, reset_expiry FROM users WHERE reset_token=?");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->bind_result($userId, $expiry);
$stmt->fetch();
$stmt->close();

if(!$userId){
    $response['message'] = "Token not found in DB.";
    echo json_encode($response);
    exit;
}

// Check expiry manually
if(strtotime($expiry) < time()){
    $response['message'] = "Token is expired. DB expiry: $expiry, server time: " . date('Y-m-d H:i:s');
    echo json_encode($response);
    exit;
}


// Update password and clear token
$newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
$update = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expiry=NULL WHERE id=?");
$update->bind_param("si", $newPassword, $userId);
$update->execute();
$update->close();
$response['success'] = true;
$response['message'] = 'Password reset successful!';
echo json_encode($response);
exit;
