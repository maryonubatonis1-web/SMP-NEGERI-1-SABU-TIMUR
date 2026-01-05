<?php
require_once 'config.php';

// Get gallery items
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;

$result = $conn->query("SELECT g.*, u.full_name as uploader_name FROM gallery g LEFT JOIN users u ON g.uploaded_by = u.id ORDER BY g.created_at DESC LIMIT $per_page OFFSET $offset");
$gallery_items = $result->fetch_all(MYSQLI_ASSOC);

// Get total gallery count for pagination
$total_result = $conn->query("SELECT COUNT(*) as total FROM gallery");
$total_items = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_items / $per_page);

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4 text-center">Galeri Sekolah</h1>
            <p class="text-center text-muted mb-5">Koleksi foto-foto kegiatan dan momen berharga di SMP N1 Sabu Timur</p>
        </div>
    </div>

    <?php if (empty($gallery_items)): ?>
        <div class="alert alert-info text-center">Belum ada foto yang diupload ke galeri.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($gallery_items as $item): ?>
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card h-100">
                        <div class="position-relative">
                            <img src="<?php echo htmlspecialchars($item['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['title']); ?>" style="height: 250px; object-fit: cover;">
                            <div class="card-img-overlay d-flex align-items-end p-0">
                                <div class="bg-dark bg-opacity-75 text-white w-100 p-3">
                                    <h6 class="card-title mb-1"><?php echo htmlspecialchars($item['title']); ?></h6>
                                    <small>Upload: <?php echo htmlspecialchars($item['uploader_name'] ?? 'Admin'); ?></small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="card-text"><?php echo htmlspecialchars(substr($item['description'], 0, 100)); ?>...</p>
                            <button class="btn btn-primary btn-sm w-100 view-image" data-image="<?php echo htmlspecialchars($item['image_path']); ?>" data-title="<?php echo htmlspecialchars($item['title']); ?>" data-description="<?php echo htmlspecialchars($item['description']); ?>" data-bs-toggle="modal" data-bs-target="#imageModal">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </button>
                        </div>
                        <div class="card-footer text-muted">
                            <small><?php echo date('d M Y', strtotime($item['created_at'])); ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav aria-label="Gallery pagination" class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="imageModalImage" src="" class="img-fluid mb-3" alt="">
                <p id="imageModalDescription"></p>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.view-image').forEach(btn => {
    btn.addEventListener('click', function() {
        const image = this.dataset.image;
        const title = this.dataset.title;
        const description = this.dataset.description;

        document.getElementById('imageModalTitle').textContent = title;
        document.getElementById('imageModalImage').src = image;
        document.getElementById('imageModalDescription').textContent = description;
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
