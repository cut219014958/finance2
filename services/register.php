<?php
require_once __DIR__ . '/../db.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => '', 'redirect' => ''];

if ($conn->connect_error) {
    $response['message'] = 'Database connection failed!';
    echo json_encode($response);
    exit;
}

if (isset($_POST['fullname'], $_POST['email'], $_POST['password'])) {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $raw_password = $_POST['password'];
    $role = 'user';

    if(empty($fullname) || empty($email) || empty($raw_password)){
        $response['message'] = 'Please fill in all fields!';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $response['message'] = 'Invalid email!';
    } else {
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_stmt->store_result();

        if($check_stmt->num_rows > 0){
            $response['message'] = 'Email already registered!';
            $check_stmt->close();
        } else {
           $password = password_hash($raw_password, PASSWORD_DEFAULT);

// Insert user
$stmt = $conn->prepare(
    "INSERT INTO users (fullname, name, email, password)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $fullname, $fullname, $email, $password);

if($stmt->execute()){
    $response['success'] = true;
    $response['message'] = 'User registered successfully!';
    $response['redirect'] = 'login.php';
} else {
    $response['message'] = 'Error registering user!';
}
$stmt->close();
        }
    }
}

$conn->close();
echo json_encode($response);
?>
