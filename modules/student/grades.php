<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
startSession();
requireLogin();

$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : $_SESSION['user_id'];

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="grades_' . $student_id . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Ujian', 'Mata Pelajaran', 'Nilai', 'Tanggal']);

    $stmt = $conn->prepare("SELECT r.score, r.submitted_at, e.title, e.subject FROM exam_results r JOIN exams e ON r.exam_id = e.id WHERE r.student_id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $export = $stmt->get_result();
    while ($row = $export->fetch_assoc()) { fputcsv($output, $row); }
    fclose($output);
    exit;
}

$stmt = $conn->prepare("SELECT r.*, e.title as exam_title, e.subject FROM exam_results r JOIN exams e ON r.exam_id = e.id WHERE r.student_id = ? ORDER BY r.submitted_at DESC");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$results = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilai - EduExam</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php" class="brand">&#128218; EduExam</a>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="grades.php">Nilai</a>
            <a href="profile.php">Profil</a>
            <a href="../auth/login.php?logout=1">Logout</a>
        </nav>
    </div>
    <div class="container">
        <div class="page-header">
            <h1>&#127942; Daftar Nilai</h1>
            <p>Riwayat semua ujian yang sudah dikerjakan</p>
        </div>
        <div class="card">
            <div style="display:flex;justify-content:flex-end;margin-bottom:16px;">
                <a href="?student_id=<?php echo $student_id; ?>&export=csv" class="btn btn-secondary btn-sm">&#128196; Export CSV</a>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Ujian</th><th>Mata Pelajaran</th><th>Nilai</th><th>Tanggal</th></tr></thead>
                    <tbody>
                    <?php while ($row = $results->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo sanitize($row['exam_title']); ?></strong></td>
                            <td><?php echo sanitize($row['subject']); ?></td>
                            <td>
                                <?php if ($row['score'] >= 80): ?>
                                    <span class="badge badge-success"><?php echo $row['score']; ?></span>
                                <?php elseif ($row['score'] >= 60): ?>
                                    <span class="badge badge-warning"><?php echo $row['score']; ?></span>
                                <?php else: ?>
                                    <span class="badge badge-danger"><?php echo $row['score']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $row['submitted_at']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
