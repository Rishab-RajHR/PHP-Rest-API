<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode([
      'message' => 'Invalid JSON input',
      'status'  => false
    ]);
    exit;
}

$name = $data['sname'] ?? '';
$age = $data['sage'] ?? '';
$city= $data['scity'] ?? '';

include "config.php";

$stmt = mysqli_prepare($conn, "INSERT INTO students(student_name, age, city) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sis", $name, $age, $city);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        'message' => 'Student Record Inserted.',
        'status' => true
    ]);
} else {
   echo json_encode([
      'message' => 'Student Record not inserted.',
      'status' => false
   ]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);


?>