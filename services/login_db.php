<?php
session_start();
require_once __DIR__ . '/../db.php';
header('Content-Type: application/json');

$response = ['success'=>false,'message'=>''];

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if(!$email || !$password){
    $response['message'] = 'Please enter email and password.';
    echo json_encode($response);
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, name, password FROM users WHERE email=? LIMIT 1"
);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($userId, $name, $hashedPassword);
$stmt->fetch();
$stmt->close();

if(!$userId){
    $response['message'] = 'Invalid email or password.';
    echo json_encode($response);
    
    exit;
}

if(password_verify($password, $hashedPassword)){
    $_SESSION['user_id']   = $userId;
    $_SESSION['user_name'] = $name; // THIS LINE IS THE FIX

    $response['success'] = true;
    $response['message'] = 'Login successful!';
}else{
    $response['message'] = 'Invalid email or password.';
}

echo json_encode($response);
exit;
