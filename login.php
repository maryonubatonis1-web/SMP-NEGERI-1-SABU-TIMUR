<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {C:\php\php.exe -v
        $error = 'Username dan password harus diisi.';
    } else {
        $stmt = $conn->prepare("SELECT id, password, role, status FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if ($user['status'] !== 'active') {
                $error = 'Akun Anda tidak aktif.';
            } elseif (password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $user['role'];

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    redirect('admin/dashboard.php');
                } elseif ($user['role'] === 'teacher') {
                    redirect('teacher/dashboard.php');
                } else {
                    redirect('student/dashboard.php');
                }
            } else {
                $error = 'Password salah.';
            }
        } else {
            $error = 'Username tidak ditemukan.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Login SMP N1 Sabu Timur — Akses aman ke sistem sekolah dengan tema digital modern.">
    <meta name="keywords" content="Login, SMP N1 Sabu Timur, Digital Theme, Username, Password">
    <meta name="author" content="SMP N1 Sabu Timur">
    <meta property="og:title" content="Login SMP N1 Sabu Timur" />
    <meta property="og:description" content="Halaman login untuk siswa, guru, dan staf SMP N1 Sabu Timur." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://example.org/login.php" />
    <meta property="og:image" content="https://via.placeholder.com/1200x630?text=Login+SMP+N1+Sabu+Timur" />
    <meta name="theme-color" content="#667eea">
    <title>Login SMP N1 Sabu Timur</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        :root { --accent: #667eea; --accent-2: #764ba2; --glass: rgba(255,255,255,0.06); --digital-bg: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%); --digital-text: #00ff88; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', 'Arial', sans-serif; background: var(--digital-bg); color: var(--digital-text); min-height: 100vh; display: flex; align-items: center; justify-content: center; overflow-x: hidden; }
        .login-container { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 15px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); max-width: 400px; width: 100%; border: 1px solid rgba(255,255,255,0.2); }
        .login-container h2 { font-family: 'Orbitron', monospace; text-align: center; margin-bottom: 30px; color: var(--digital-text); text-shadow: 0 0 10px var(--accent); }
        .form-control { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.3); color: var(--digital-text); border-radius: 8px; }
        .form-control:focus { background: rgba(255,255,255,0.2); border-color: var(--accent); box-shadow: 0 0 10px var(--accent); }
        .btn-login { background: linear-gradient(135deg, var(--accent) 0%, var(--accent-2) 100%); border: none; border-radius: 8px; padding: 12px; width: 100%; font-weight: 600; color: white; transition: all 0.3s; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); }
        .logo { text-align: center; margin-bottom: 20px; }
        .logo img { width: 80px; height: auto; filter: drop-shadow(0 0 10px var(--accent)); }
        .forgot-password { text-align: center; margin-top: 15px; }
        .forgot-password a { color: var(--digital-text); text-decoration: none; }
        .forgot-password a:hover { text-decoration: underline; }
        .back-link { position: absolute; top: 20px; left: 20px; color: var(--digital-text); text-decoration: none; font-size: 14px; }
        .back-link:hover { color: var(--accent); }
        .alert { margin-bottom: 20px; border-radius: 8px; }
        @media (max-width: 768px) { .login-container { padding: 30px 20px; } }
    </style>
</head>
<body>
    <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> WELCOME TO SMP NEGERI 1 SABU TIMUR </a>
    <div class="login-container animate__animated animate__fadeInUp">
        <div class="logo">
            <img src="logosmp.png" alt="Logo SMP N1 Sabu Timur" onerror="this.onerror=null;this.src='https://via.placeholder.com/80?text=Logo';">
        </div>
        <h2>Login Sistem</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-login">Masuk</button>
        </form>
        <div class="forgot-password">
            <a href="forgot-password.php">Lupa Password?</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="javascript.js" defer></script>
</body>
</html>
