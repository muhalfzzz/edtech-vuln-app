<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
startSession();
requireLogin();

$result_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT r.*, e.title as exam_title, u.full_name as student_name, u.email as student_email FROM exam_results r JOIN exams e ON r.exam_id = e.id JOIN users u ON r.student_id = u.id WHERE r.id = ?");
$stmt->bind_param("i", $result_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    echo "<p>Hasil tidak ditemukan.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Ujian - EduExam</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="../student/dashboard.php" class="brand">&#128218; EduExam</a>
        <nav>
            <a href="../student/dashboard.php">Dashboard</a>
            <a href="../student/grades.php">Nilai</a>
            <a href="../auth/login.php?logout=1">Logout</a>
        </nav>
    </div>
    <div class="container" style="max-width:700px;">
        <div class="page-header">
            <h1>Hasil Ujian</h1>
            <p><?php echo sanitize($data['exam_title']); ?></p>
        </div>
        <div class="score-display">
            <div class="score-value"><?php echo $data['score']; ?></div>
            <div class="score-label">Nilai</div>
        </div>
        <div class="card">
            <h2>&#128203; Detail</h2>
            <table>
                <tr><td style="font-weight:600;width:40%;">Nama Siswa</td><td><?php echo sanitize($data['student_name']); ?></td></tr>
                <tr><td style="font-weight:600;">Email</td><td><?php echo sanitize($data['student_email']); ?></td></tr>
                <tr><td style="font-weight:600;">Waktu Submit</td><td><?php echo $data['submitted_at']; ?></td></tr>
            </table>
        </div>
        <div style="display:flex;gap:12px;">
            <a href="export_result.php?file=results/<?php echo $result_id; ?>.pdf" class="btn btn-secondary">&#128196; Download PDF</a>
            <a href="../student/dashboard.php" class="btn btn-primary">&#8592; Kembali</a>
        </div>
    </div>
</body>
</html>
