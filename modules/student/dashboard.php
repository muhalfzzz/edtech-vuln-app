<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
startSession();
requireLogin();

$student_id = $_SESSION['user_id'];
$name = $_SESSION['full_name'] ?? $_SESSION['username'];

// Get available exams
$stmt = $conn->prepare("SELECT e.*, (SELECT COUNT(*) FROM exam_results r WHERE r.exam_id = e.id AND r.student_id = ?) as already_taken FROM exams e WHERE e.status = 'published' ORDER BY e.scheduled_at DESC");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$exams = $stmt->get_result();

// Get recent results
$stmt2 = $conn->prepare("SELECT r.*, e.title as exam_title FROM exam_results r JOIN exams e ON r.exam_id = e.id WHERE r.student_id = ? ORDER BY r.submitted_at DESC LIMIT 5");
$stmt2->bind_param("i", $student_id);
$stmt2->execute();
$recent_results = $stmt2->get_result();

// Stats
$stmt3 = $conn->prepare("SELECT AVG(score) as avg_score, COUNT(*) as total_exams FROM exam_results WHERE student_id = ?");
$stmt3->bind_param("i", $student_id);
$stmt3->execute();
$avg = $stmt3->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EduExam</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php" class="brand">&#128218; EduExam</a>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="grades.php">Nilai</a>
            <a href="profile.php">Profil</a>
            <a href="../upload/submit_assignment.php">Upload</a>
            <a href="../auth/login.php?logout=1">Logout</a>
        </nav>
    </div>
    <div class="container">
        <div class="page-header">
            <h1>Selamat datang, <?php echo sanitize($name); ?>! &#128075;</h1>
            <p>Berikut ringkasan aktivitas ujian kamu</p>
        </div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $avg['total_exams'] ?? 0; ?></div>
                <div class="stat-label">Ujian Dikerjakan</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo round($avg['avg_score'] ?? 0, 1); ?></div>
                <div class="stat-label">Rata-rata Nilai</div>
            </div>
        </div>
        <div class="card">
            <h2>&#128203; Ujian Tersedia</h2>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Ujian</th><th>Mata Pelajaran</th><th>Durasi</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php while ($exam = $exams->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo sanitize($exam['title']); ?></strong></td>
                            <td><?php echo sanitize($exam['subject']); ?></td>
                            <td><?php echo $exam['duration_minutes']; ?> menit</td>
                            <td><?php echo $exam['scheduled_at']; ?></td>
                            <td><?php echo $exam['already_taken'] > 0 ? '<span class="badge badge-success">Selesai</span>' : '<span class="badge badge-warning">Belum</span>'; ?></td>
                            <td>
                                <a href="../exam/view_exam.php?id=<?php echo $exam['id']; ?>" class="btn-link">Kerjakan</a>
                                <a href="../exam/discussion.php?exam_id=<?php echo $exam['id']; ?>" class="btn-link">Diskusi</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <h2>&#127942; Nilai Terakhir</h2>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Ujian</th><th>Nilai</th><th>Tanggal</th><th>Detail</th></tr></thead>
                    <tbody>
                    <?php while ($r = $recent_results->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo sanitize($r['exam_title']); ?></td>
                            <td><strong><?php echo $r['score']; ?></strong></td>
                            <td><?php echo $r['submitted_at']; ?></td>
                            <td><a href="../exam/view_result.php?id=<?php echo $r['id']; ?>" class="btn-link">Lihat</a></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
