<?php
require_once 'config.php';

// Get news articles
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

$result = $conn->query("SELECT n.*, u.full_name as author_name FROM news n LEFT JOIN users u ON n.author_id = u.id ORDER BY n.created_at DESC LIMIT $per_page OFFSET $offset");
$news = $result->fetch_all(MYSQLI_ASSOC);

// Get total news count for pagination
$total_result = $conn->query("SELECT COUNT(*) as total FROM news");
$total_news = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_news / $per_page);

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4">Berita Sekolah</h1>

            <?php if (empty($news)): ?>
                <div class="alert alert-info">Belum ada berita yang dipublikasikan.</div>
            <?php else: ?>
                <?php foreach ($news as $item): ?>
                    <div class="card mb-4">
                        <?php if ($item['image']): ?>
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['title']); ?>" style="height: 300px; object-fit: cover;">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="news_detail.php?id=<?php echo $item['id']; ?>" class="text-decoration-none">
                                    <?php echo htmlspecialchars($item['title']); ?>
                                </a>
                            </h5>
                            <p class="card-text"><?php echo htmlspecialchars(substr($item['content'], 0, 200)); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    Oleh: <?php echo htmlspecialchars($item['author_name'] ?? 'Admin'); ?> |
                                    <?php echo date('d M Y', strtotime($item['created_at'])); ?>
                                </small>
                                <a href="news_detail.php?id=<?php echo $item['id']; ?>" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="News pagination">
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

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Berita Terbaru</h5>
                </div>
                <div class="card-body">
                    <?php
                    $recent_news = $conn->query("SELECT id, title, created_at FROM news ORDER BY created_at DESC LIMIT 5");
                    while ($recent = $recent_news->fetch_assoc()):
                    ?>
                        <div class="mb-2">
                            <a href="news_detail.php?id=<?php echo $recent['id']; ?>" class="text-decoration-none">
                                <small><?php echo htmlspecialchars(substr($recent['title'], 0, 50)); ?>...</small>
                            </a>
                            <br>
                            <small class="text-muted"><?php echo date('d M Y', strtotime($recent['created_at'])); ?></small>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
