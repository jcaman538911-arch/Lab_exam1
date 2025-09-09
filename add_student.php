<?php
include 'db.php';
$data = json_decode(file_get_contents('php://input'), true);
$student_id = $data['student_id'];
$name = $data['name'];
$email = $data['email'];
$course = $data['course'];
$stmt = $conn->prepare("INSERT INTO students (student_id, name, email, course) VALUES (?, ?, ?, ?)");
$result = $stmt->execute([$student_id, $name, $email, $course]);
echo json_encode(['success' => $result]);
?>