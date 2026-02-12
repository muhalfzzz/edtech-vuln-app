<?php
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_exam':
        $exam_id = intval($_GET['exam_id'] ?? 0);
        $stmt = $conn->prepare("SELECT id, title, subject, duration_minutes, status, scheduled_at FROM exams WHERE id = ?");
        $stmt->bind_param("i", $exam_id);
        $stmt->execute();
        $exam = $stmt->get_result()->fetch_assoc();
        echo json_encode(['data' => $exam]);
        break;

    case 'get_students':
        $result = mysqli_query($conn, "SELECT id, full_name, email FROM users WHERE role = 'student'");
        $students = [];
        while ($row = mysqli_fetch_assoc($result)) { $students[] = $row; }
        echo json_encode(['data' => $students, 'total' => count($students)]);
        break;

    case 'get_results':
        $exam_id = intval($_GET['exam_id'] ?? 0);
        $stmt = $conn->prepare("SELECT r.id, r.score, r.submitted_at, u.full_name FROM exam_results r JOIN users u ON r.student_id = u.id WHERE r.exam_id = ?");
        $stmt->bind_param("i", $exam_id);
        $stmt->execute();
        $results = [];
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) { $results[] = $row; }
        echo json_encode(['data' => $results]);
        break;

    case 'search':
        $q = $_GET['q'] ?? '';
        $query = "SELECT id, full_name, email, role FROM users WHERE full_name LIKE '%$q%' OR email LIKE '%$q%'";
        $result = mysqli_query($conn, $query);
        $users = [];
        while ($row = mysqli_fetch_assoc($result)) { $users[] = $row; }
        echo json_encode(['data' => $users]);
        break;

    default:
        echo json_encode(['message' => 'EduExam API v1.0', 'status' => 'ok']);
        break;
}
?>
