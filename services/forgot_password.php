<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING); // hide notices/warnings
require_once __DIR__ . '/../db.php';
header('Content-Type: application/json');

$response = ['success'=>false,'message'=>''];

if(empty($_POST['email'])){
    $response['message'] = 'Please enter your email.';
    echo json_encode($response);
    exit;
}

$email = trim($_POST['email']);

// Check if user exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows === 0){
    // Do not reveal email existence
    $response['success'] = true;
    $response['message'] = 'If the email exists, a reset link has been sent.';
    echo json_encode($response);
    exit;
}

$stmt->bind_result($userId);
$stmt->fetch();
$stmt->close();

// Generate raw token and expiry
$token = bin2hex(random_bytes(32)); // raw token
$expiry = date('Y-m-d H:i:s', strtotime('+1 day'));
 // extend for testing

$update = $conn->prepare("UPDATE users SET reset_token=?, reset_expiry=? WHERE id=?");
$update->bind_param("ssi", $token, $expiry, $userId);
$update->execute();
$update->close();
// Reset link (clickable in toast for testing)
$link = "http://localhost/finance2/reset_password.php?token=$token";

$response['success'] = true;
$response['message'] = "Reset link (test): <a href='$link' target='_blank'>$link</a>";

echo json_encode($response);
exit;
