<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
startSession();
requireLogin();

if (!isAdmin()) {
    echo '<div class="alert alert-error">Access denied. Admin only.</div>';
}

// Stats
$stats = mysqli_fetch_assoc(mysqli_query($conn, "SELECT (SELECT COUNT(*) FROM users WHERE role='student') as total_students, (SELECT COUNT(*) FROM exams) as total_exams, (SELECT COUNT(*) FROM exam_results) as total_submissions"));

// Users
$users_result = mysqli_query($conn, "SELECT id, username, email, full_name, role FROM users ORDER BY id");

// Handle bulk grade update
$bulk_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_grade') {
        $student_id = intval($_POST['student_id']);
        $new_score = floatval($_POST['new_score']);
        $exam_id = intval($_POST['exam_id']);

        $stmt = $conn->prepare("UPDATE exam_results SET score = ? WHERE student_id = ? AND exam_id = ?");
        $stmt->bind_param("dii", $new_score, $student_id, $exam_id);
        if ($stmt->execute()) {
            $bulk_message = "Nilai berhasil diupdate.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EduExam</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php" class="brand">&#128218; EduExam <span class="badge badge-danger" style="margin-left:8px;">Admin</span></a>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="../auth/login.php?logout=1">Logout</a>
        </nav>
    </div>
    <div class="container">
        <div class="page-header">
            <h1>&#128736; Admin Dashboard</h1>
            <p>Kelola sistem ujian dan data pengguna</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total_students']; ?></div>
                <div class="stat-label">&#128100; Total Siswa</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total_exams']; ?></div>
                <div class="stat-label">&#128203; Total Ujian</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total_submissions']; ?></div>
                <div class="stat-label">&#128196; Total Pengumpulan</div>
            </div>
        </div>

        <div class="card">
            <h2>&#128101; Daftar User</h2>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>ID</th><th>Username</th><th>Nama</th><th>Email</th><th>Role</th></tr></thead>
                    <tbody>
                    <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><strong><?php echo sanitize($user['username']); ?></strong></td>
                            <td><?php echo sanitize($user['full_name']); ?></td>
                            <td><?php echo sanitize($user['email']); ?></td>
                            <td>
                                <?php if ($user['role'] === 'admin'): ?>
                                    <span class="badge badge-danger"><?php echo $user['role']; ?></span>
                                <?php elseif ($user['role'] === 'teacher'): ?>
                                    <span class="badge badge-info"><?php echo $user['role']; ?></span>
                                <?php else: ?>
                                    <span class="badge badge-success"><?php echo $user['role']; ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h2>&#128221; Update Nilai Siswa</h2>
            <?php if ($bulk_message): ?>
                <div class="alert alert-success"><?php echo $bulk_message; ?></div>
            <?php endif; ?>
            <form method="POST" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
                <input type="hidden" name="action" value="update_grade">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Student ID</label>
                    <input type="number" name="student_id" class="form-control" style="width:120px;" required>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Exam ID</label>
                    <input type="number" name="exam_id" class="form-control" style="width:120px;" required>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Nilai Baru</label>
                    <input type="number" name="new_score" class="form-control" style="width:120px;" min="0" max="100" step="0.01" required>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>

        <div class="footer-info">
            Server: <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'N/A'; ?> |
            PHP: <?php echo phpversion(); ?> |
            MySQL: <?php echo mysqli_get_server_info($conn); ?>
        </div>
    </div>
</body>
</html>
