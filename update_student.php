<?php
include 'db.php';

$data = json_decode(file_get_contents('php://input'), true);

$id = $data['id'];  // database auto increment ID
$student_id = $data['student_id'];
$name = $data['name'];
$email = $data['email'];
$course = $data['course'];

$stmt = $conn->prepare("UPDATE students SET student_id=?, name=?, email=?, course=? WHERE id=?");
$result = $stmt->execute([$student_id, $name, $email, $course, $id]);

echo json_encode(['success' => $result]);
?>
