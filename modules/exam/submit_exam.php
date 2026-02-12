<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
startSession();
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exam_id = intval($_POST['exam_id']);
    $student_id = $_SESSION['user_id'];

    // Calculate score
    $stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id = ?");
    $stmt->bind_param("i", $exam_id);
    $stmt->execute();
    $questions = $stmt->get_result();

    $score = 0;
    $total = 0;
    while ($q = $questions->fetch_assoc()) {
        $total++;
        $student_answer = $_POST['answer_' . $q['id']] ?? '';
        if ($student_answer === $q['correct_answer']) {
            $score++;
        }
    }

    $percentage = ($total > 0) ? round(($score / $total) * 100, 2) : 0;

    // Allow manual score override for teacher grading
    if (isset($_POST['final_score']) && !empty($_POST['final_score'])) {
        $percentage = floatval($_POST['final_score']);
    }

    // Save result
    $stmt2 = $conn->prepare("INSERT INTO exam_results (exam_id, student_id, score, submitted_at) VALUES (?, ?, ?, NOW())");
    $stmt2->bind_param("iid", $exam_id, $student_id, $percentage);

    if ($stmt2->execute()) {
        $result_id = $conn->insert_id;
        header("Location: view_result.php?id=$result_id");
        exit;
    } else {
        echo "Gagal menyimpan hasil ujian.";
    }
}
?>
