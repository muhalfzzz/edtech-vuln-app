<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
startSession();
requireLogin();

$student_id = isset($_GET['id']) ? intval($_GET['id']) : $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $bio = $_POST['bio'];
    $phone = trim($_POST['phone']);

    $update = $conn->prepare("UPDATE users SET full_name = ?, email = ?, bio = ?, phone = ? WHERE id = ?");
    $update->bind_param("ssssi", $name, $email, $bio, $phone, $student_id);

    if ($update->execute()) {
        $success = "Profil berhasil diupdate!";
        // Refresh
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
    } else {
        $error = "Gagal mengupdate profil.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - EduExam</title>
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
    <div class="container" style="max-width:700px;">
        <div class="page-header">
            <h1>&#128100; Profil Saya</h1>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>Informasi Profil</h2>
            <table>
                <tr><td style="font-weight:600;width:30%;">Nama</td><td><?php echo sanitize($student['full_name']); ?></td></tr>
                <tr><td style="font-weight:600;">Email</td><td><?php echo sanitize($student['email']); ?></td></tr>
                <tr><td style="font-weight:600;">Telepon</td><td><?php echo sanitize($student['phone']); ?></td></tr>
                <tr><td style="font-weight:600;">Bio</td><td><?php echo $student['bio']; ?></td></tr>
            </table>
        </div>

        <div class="card">
            <h2>Edit Profil</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo sanitize($student['full_name']); ?>">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo sanitize($student['email']); ?>">
                </div>
                <div class="form-group">
                    <label>Telepon</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo sanitize($student['phone']); ?>">
                </div>
                <div class="form-group">
                    <label>Bio</label>
                    <textarea name="bio" class="form-control"><?php echo $student['bio']; ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">&#128190; Simpan</button>
            </form>
        </div>
    </div>
</body>
</html>
