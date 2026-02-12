<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
startSession();
requireLogin();

$exam_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT e.*, u.full_name as teacher_name FROM exams e JOIN users u ON e.created_by = u.id WHERE e.id = ?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$exam = $stmt->get_result()->fetch_assoc();

if (!$exam) {
    echo "<p>Ujian tidak ditemukan.</p>";
    exit;
}

$stmt2 = $conn->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY question_order");
$stmt2->bind_param("i", $exam_id);
$stmt2->execute();
$questions = $stmt2->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo sanitize($exam['title']); ?> - EduExam</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="../student/dashboard.php" class="brand">&#128218; EduExam</a>
        <nav>
            <a href="../student/dashboard.php">Dashboard</a>
            <a href="../auth/login.php?logout=1">Logout</a>
        </nav>
    </div>
    <div class="container" style="max-width:800px;">
        <div class="page-header">
            <h1><?php echo sanitize($exam['title']); ?></h1>
            <p>Guru: <?php echo sanitize($exam['teacher_name']); ?> &bull; Durasi: <?php echo $exam['duration_minutes']; ?> menit</p>
        </div>
        <form method="POST" action="submit_exam.php">
            <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
            <?php $num = 1; while ($q = $questions->fetch_assoc()): ?>
            <div class="question-card">
                <div class="q-number">Soal <?php echo $num; ?></div>
                <h3><?php echo sanitize($q['question_text']); ?></h3>
                <input type="hidden" name="correct_<?php echo $q['id']; ?>" value="<?php echo $q['correct_answer']; ?>">
                <?php foreach (['A' => 'option_a', 'B' => 'option_b', 'C' => 'option_c', 'D' => 'option_d'] as $letter => $col): ?>
                <div class="option">
                    <input type="radio" name="answer_<?php echo $q['id']; ?>" value="<?php echo $letter; ?>" id="q<?php echo $q['id'] . strtolower($letter); ?>">
                    <label for="q<?php echo $q['id'] . strtolower($letter); ?>"><?php echo $letter; ?>. <?php echo sanitize($q[$col]); ?></label>
                </div>
                <?php endforeach; ?>
            </div>
            <?php $num++; endwhile; ?>
            <button type="submit" class="btn btn-primary">&#10003; Submit Jawaban</button>
        </form>
    </div>
</body>
</html>
