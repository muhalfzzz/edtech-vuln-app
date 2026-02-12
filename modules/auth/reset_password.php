<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT id, email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $reset_token = md5($user['email'] . time());

        $update_stmt = $conn->prepare("UPDATE users SET reset_token = ? WHERE id = ?");
        $update_stmt->bind_param("si", $reset_token, $user['id']);
        $update_stmt->execute();

        // In production, this would be sent via email
        $reset_link = APP_URL . "/modules/auth/new_password.php?token=$reset_token&email=$email";
        $success = "Link reset password telah dikirim ke email Anda.";
    } else {
        $error = "Email tidak ditemukan dalam sistem";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - EduExam</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <div class="logo">&#128272;</div>
                <h1>Reset Password</h1>
                <p>Masukkan email untuk menerima link reset</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;">Kirim Link Reset</button>
            </form>

            <div class="login-footer">
                <p><a href="login.php">&larr; Kembali ke Login</a></p>
            </div>
        </div>
    </div>
</body>
</html>
