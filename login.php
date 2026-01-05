<?php
require_once 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = sanitize($_POST['identifier']); // Can be username or email
    $password = $_POST['password'];

    if (empty($identifier) || empty($password)) {
        $message = "Username/Email dan password harus diisi.";
    } else {
        // Check if identifier is email or username
        $is_email = filter_var($identifier, FILTER_VALIDATE_EMAIL);

        if ($is_email) {
            $stmt = $conn->prepare(
                "SELECT id, username, password, role, status
                 FROM users
                 WHERE email = ?"
            );
        } else {
            $stmt = $conn->prepare(
                "SELECT id, username, password, role, status
                 FROM users
                 WHERE username = ?"
            );
        }

        $stmt->bind_param("s", $identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if ($user['status'] !== 'active') {
                $message = "Akun tidak aktif.";
            } elseif (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: admin/dashboard.php");
                } elseif ($user['role'] === 'teacher') {
                    header("Location: teacher/dashboard.php");
                } else {
                    header("Location: student/dashboard.php");
                }
                exit;

            } else {
                $message = "Password salah.";
            }
        } else {
            $message = "Username/Email tidak ditemukan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - SMP N1 Sabu Timur</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0" style="border-radius: 15px; overflow: hidden;">
                <div class="card-header bg-gradient-primary text-white text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h4 class="mb-0">Masuk ke Akun Anda</h4>
                    <p class="mb-0 opacity-75">SMP Negeri 1 Sabu Timur</p>
                </div>
                <div class="card-body p-4">
                    <?php if($message): ?>
                        <div class="alert alert-danger border-0 shadow-sm" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-4">
                            <label for="identifier" class="form-label fw-semibold">Username atau Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" name="identifier" id="identifier" class="form-control border-start-0 ps-0"
                                       placeholder="Masukkan username atau email Anda" required>
                                <div class="invalid-feedback">
                                    Username atau email diperlukan.
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" name="password" id="password" class="form-control border-start-0 ps-0"
                                       placeholder="Masukkan password Anda" required>
                                <div class="invalid-feedback">
                                    Password diperlukan.
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold shadow-sm"
                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </form>
                    <div class="text-center mt-4">
                        <span class="text-muted">Belum punya akun?</span>
                        <a href="register.php" class="text-decoration-none fw-semibold ms-1"
                           style="color: #667eea;">Daftar di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
