<?php
// Mulai Sesi untuk menyimpan status login
session_start();

// Pastikan file koneksi.php sudah di-include
// Menggunakan jalur relatif: keluar dari folder 'auth', keluar dari folder 'pages', baru cari koneksi.php
include __DIR__ . '/../../koneksi.php'; 

$error = '';

if (isset($_POST['login'])) {
    $username_or_email = htmlspecialchars($_POST['username_or_email']);
    $password = $_POST['password'];

    // 1. Ambil data user berdasarkan username atau email
    $query = "SELECT id, username, password, role FROM users WHERE username = ? OR email = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username_or_email, $username_or_email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user) {
        // 2. Verifikasi Password
        if (password_verify($password, $user['password'])) {
            // Login Berhasil! Set Sesi
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; 

            // Redirect ke halaman utama (index.php atau dashboard)
            header("Location: " . $baseURL . "/index.php"); 
            exit();

        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Username atau Email tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">
<div class="card shadow" style="width: 100%; max-width: 400px;">
    <div class="card-header text-center bg-success text-white">
        <h4>Login Sistem Faktur</h4>
    </div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="username_or_email" class="form-label">Username atau Email</label>
                <input type="text" name="username_or_email" class="form-control" required value="<?php echo isset($_POST['username_or_email']) ? htmlspecialchars($_POST['username_or_email']) : ''; ?>">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="d-grid">
                <button type="submit" name="login" class="btn btn-success">Login</button>
            </div>
            <p class="mt-3 text-center">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
        </form>
    </div>
</div>
</body>
</html>