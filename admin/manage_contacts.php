<?php
require_once '../config.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mark_read'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $message = "Message marked as read";
    } elseif (isset($_POST['mark_unread'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE contact_messages SET status = 'unread' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $message = "Message marked as unread";
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $message = "Message deleted successfully";
    }
}

// Get contact messages
$result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $result->fetch_all(MYSQLI_ASSOC);

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Pesan Kontak</h2>
        <div>
            <span class="badge bg-info">Total: <?php echo count($messages); ?></span>
            <span class="badge bg-warning">Unread: <?php echo count(array_filter($messages, fn($m) => $m['status'] === 'unread')); ?></span>
        </div>
    </div>

    <?php if (isset($message)): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Subjek</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                            <tr class="<?php echo $msg['status'] === 'unread' ? 'table-warning' : ''; ?>">
                                <td>
                                    <span class="badge bg-<?php echo $msg['status'] === 'unread' ? 'warning' : ($msg['status'] === 'read' ? 'success' : 'info'); ?>">
                                        <?php echo ucfirst($msg['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                <td><?php echo htmlspecialchars(substr($msg['subject'], 0, 30)); ?>...</td>
                                <td><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info view-message" data-id="<?php echo $msg['id']; ?>" data-bs-toggle="modal" data-bs-target="#viewMessageModal">
                                        <i class="fas fa-eye"></i> Lihat
                                    </button>
                                    <?php if ($msg['status'] === 'unread'): ?>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                            <button type="submit" name="mark_read" class="btn btn-sm btn-success">
                                                <i class="fas fa-check"></i> Read
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                            <button type="submit" name="mark_unread" class="btn btn-sm btn-warning">
                                                <i class="fas fa-undo"></i> Unread
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this message?')">
                                        <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                        <button type="submit" name="delete" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- View Message Modal -->
<div class="modal fade" id="viewMessageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pesan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="messageContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.view-message').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        fetch('get_message.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('messageContent').innerHTML = `
                <div class="mb-3">
                    <strong>Nama:</strong> ${data.name}<br>
                    <strong>Email:</strong> ${data.email}<br>
                    <strong>Subjek:</strong> ${data.subject}<br>
                    <strong>Tanggal:</strong> ${new Date(data.created_at).toLocaleString()}<br>
                    <strong>Status:</strong> <span class="badge bg-${data.status === 'unread' ? 'warning' : (data.status === 'read' ? 'success' : 'info')}">${data.status}</span>
                </div>
                <div class="mb-3">
                    <strong>Pesan:</strong><br>
                    <div class="border p-3 bg-light">${data.message.replace(/\n/g, '<br>')}</div>
                </div>
            `;
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
