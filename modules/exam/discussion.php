<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
startSession();
requireLogin();

$exam_id = intval($_GET['exam_id'] ?? 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = $_POST['comment'];
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO exam_discussions (exam_id, user_id, comment, created_at) VALUES ($exam_id, $user_id, '$comment', NOW())";
    mysqli_query($conn, $query);

    header("Location: discussion.php?exam_id=$exam_id");
    exit;
}

$stmt = $conn->prepare("SELECT d.*, u.full_name FROM exam_discussions d JOIN users u ON d.user_id = u.id WHERE d.exam_id = ? ORDER BY d.created_at DESC");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$comments = $stmt->get_result();

$exam_stmt = $conn->prepare("SELECT title FROM exams WHERE id = ?");
$exam_stmt->bind_param("i", $exam_id);
$exam_stmt->execute();
$exam = $exam_stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diskusi - EduExam</title>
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
            <h1>&#128172; Forum Diskusi</h1>
            <p><?php echo sanitize($exam['title'] ?? 'Ujian'); ?></p>
        </div>
        <div class="card">
            <h2>Tulis Komentar</h2>
            <form method="POST">
                <div class="form-group">
                    <textarea name="comment" class="form-control" rows="3" placeholder="Tulis pertanyaan atau komentar..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">&#128228; Kirim</button>
            </form>
        </div>
        <div class="card">
            <h2>Komentar (<?php echo $comments->num_rows; ?>)</h2>
            <?php if ($comments->num_rows === 0): ?>
                <p style="color:#9ca3af;text-align:center;padding:24px;">Belum ada komentar.</p>
            <?php endif; ?>
            <?php while ($c = $comments->fetch_assoc()): ?>
            <div class="comment-item">
                <span class="comment-author"><?php echo sanitize($c['full_name']); ?></span>
                <span class="comment-date"><?php echo $c['created_at']; ?></span>
                <div class="comment-body"><?php echo $c['comment']; ?></div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
