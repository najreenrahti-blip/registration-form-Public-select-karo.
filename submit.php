<?php
header('Content-Type: application/json');
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$course = trim($_POST['course'] ?? '');
if ($name === '' || $course === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !preg_match('/^[6-9][0-9]{9}$/', $phone)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}
echo json_encode(['Name' => $name, 'Email' => $email, 'Mobile' => $phone, 'Course' => $course]);