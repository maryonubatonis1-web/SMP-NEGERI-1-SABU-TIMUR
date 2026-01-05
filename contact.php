<?php
require_once 'config.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message_content = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message_content)) {
        $message = 'Semua field harus diisi.';
        $message_type = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Format email tidak valid.';
        $message_type = 'danger';
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message_content);

        if ($stmt->execute()) {
            $message = 'Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.';
            $message_type = 'success';
        } else {
            $message = 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.';
            $message_type = 'danger';
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4">Hubungi Kami</h1>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subjek *</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan *</label>
                            <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Informasi Kontak</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <i class="fas fa-map-marker-alt text-primary"></i>
                        <strong>Alamat:</strong><br>
                        Jl. Pendidikan No. 1<br>
                        Sabu Timur, NTT<br>
                        Indonesia
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-phone text-primary"></i>
                        <strong>Telepon:</strong><br>
                        (0388) 123-4567
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-envelope text-primary"></i>
                        <strong>Email:</strong><br>
                        info@smpn1sabutimur.sch.id
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-clock text-primary"></i>
                        <strong>Jam Kerja:</strong><br>
                        Senin - Jumat: 07:00 - 15:00<br>
                        Sabtu: 08:00 - 12:00
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Lokasi Sekolah</h5>
                </div>
                <div class="card-body">
                    <div class="ratio ratio-4x3">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.123456789012!2d124.123456789!3d-10.123456789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTDCsDA3JzI0LjQiUyAxMjTCsDA3JzI0LjQiRQ!5e0!3m2!1sen!2sid!4v1234567890123!5m2!1sen!2sid" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
