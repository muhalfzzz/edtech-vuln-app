<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
startSession();
requireLogin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exam_id = intval($_POST['exam_id']);
    $student_id = $_SESSION['user_id'];

    if (isset($_FILES['submission']) && $_FILES['submission']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['submission'];
        $filename = time() . '_' . $file['name'];
        $upload_path = __DIR__ . '/../../public/uploads/' . $filename;

        if ($file['size'] > MAX_FILE_SIZE) {
            $error = "Ukuran file terlalu besar. Maksimal 10MB.";
        } else {
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                $stmt = $conn->prepare("INSERT INTO submissions (exam_id, student_id, file_path, uploaded_at) VALUES (?, ?, ?, NOW())");
                $stmt->bind_param("iis", $exam_id, $student_id, $filename);
                $stmt->execute();
                $success = "File berhasil diupload!";
            } else {
                $error = "Gagal mengupload file.";
            }
        }
    } else {
        $error = "Pilih file terlebih dahulu.";
    }
}

// Get user's submissions
$stmt = $conn->prepare("SELECT s.*, e.title as exam_title FROM submissions s LEFT JOIN exams e ON s.exam_id = e.id WHERE s.student_id = ? ORDER BY s.uploaded_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$submissions = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Tugas - EduExam</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="../student/dashboard.php" class="brand">&#128218; EduExam</a>
        <nav>
            <a href="../student/dashboard.php">Dashboard</a>
            <a href="../student/grades.php">Nilai</a>
            <a href="submit_assignment.php">Upload</a>
            <a href="../auth/login.php?logout=1">Logout</a>
        </nav>
    </div>
    <div class="container" style="max-width:700px;">
        <div class="page-header">
            <h1>&#128228; Upload Tugas</h1>
            <p>Upload jawaban atau tugas dalam format PDF, DOC, atau gambar</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>Upload File</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Exam ID</label>
                    <input type="number" name="exam_id" class="form-control" placeholder="Masukkan ID ujian" value="<?php echo $_GET['exam_id'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>File Jawaban</label>
                    <input type="file" name="submission" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">&#128228; Upload</button>
            </form>
        </div>

        <div class="card">
            <h2>&#128196; Riwayat Upload</h2>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Ujian</th><th>File</th><th>Tanggal</th></tr></thead>
                    <tbody>
                    <?php while ($s = $submissions->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo sanitize($s['exam_title'] ?? '-'); ?></td>
                            <td><a href="../../public/uploads/<?php echo $s['file_path']; ?>" class="btn-link"><?php echo sanitize($s['file_path']); ?></a></td>
                            <td><?php echo $s['uploaded_at']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
