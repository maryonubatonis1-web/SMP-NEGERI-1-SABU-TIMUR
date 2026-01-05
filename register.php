<?php
require_once 'config.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']); // username
    $email = sanitize($_POST['email']);       // optional, bisa kosong
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = sanitize($_POST['role']);
    $nis = $role === 'student' ? sanitize($_POST['nis']) : null;

    // Validasi username
    if (empty($username)) {
        $message = "Username harus diisi!";
    }
    // Validasi password
    elseif ($password !== $confirm_password) {
        $message = "Password dan konfirmasi password tidak cocok!";
    } else {
        // Hash password
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        // Cek username sudah ada
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "Username sudah terdaftar!";
        } else {
            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, nis, status) VALUES (?, ?, ?, ?, ?, 'active')");
            $stmt->bind_param("sssss", $username, $email, $password_hashed, $role, $nis);

            if ($stmt->execute()) {
                $user_id = $conn->insert_id;

                // Jika siswa, insert ke tabel students
                if ($role === 'student' && $nis) {
                    $stmt2 = $conn->prepare("INSERT INTO students (user_id, nis, full_name, status) VALUES (?, ?, ?, 'active')");
                    $stmt2->bind_param("iss", $user_id, $nis, $username);
                    $stmt2->execute();
                }

                $success = true;
                $message = "Pendaftaran berhasil! Silakan <a href='login.php'>login</a>.";
            } else {
                $message = "Terjadi kesalahan, silakan coba lagi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - SMP N1 Sabu Timur</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Form Pendaftaran Akun</h4>
                </div>
                <div class="card-body">
                    <?php if($message): ?>
                        <div class="alert alert-<?php echo $success ? 'success':'danger'; ?>"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" id="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email (opsional)</label>
                            <input type="email" class="form-control" name="email" id="email">
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Peran</label>
                            <select class="form-control" name="role" id="role" required onchange="toggleNIS(this.value)">
                                <option value="">Pilih Peran</option>
                                <option value="student">Siswa</option>
                                <option value="teacher">Guru</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="mb-3" id="nisField" style="display:none;">
                            <label for="nis" class="form-label">NIS (Nomor Induk Siswa)</label>
                            <input type="text" class="form-control" name="nis" id="nis">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" id="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" name="confirm_password" id="confirm_password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Daftar</button>
                    </form>
                    <div class="text-center mt-3">
                        Sudah punya akun? <a href="login.php">Login di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleNIS(role){
    const nisField = document.getElementById('nisField');
    document.getElementById('nis').required = role==='student';
    nisField.style.display = role==='student' ? 'block':'none';
}
</script>
</body>
</html>
