<div class="col-md-3">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Admin Panel</h5>
        </div>
        <div class="list-group list-group-flush">
            <a href="dashboard.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="manage_staff.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'manage_staff.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Kelola Staf & Guru
            </a>
            <a href="manage_news.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'manage_news.php' ? 'active' : ''; ?>">
                <i class="fas fa-newspaper"></i> Kelola Berita
            </a>
            <a href="manage_gallery.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'manage_gallery.php' ? 'active' : ''; ?>">
                <i class="fas fa-images"></i> Kelola Galeri
            </a>
            <a href="manage_achievements.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'manage_achievements.php' ? 'active' : ''; ?>">
                <i class="fas fa-trophy"></i> Kelola Prestasi
            </a>
            <a href="manage_contacts.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'manage_contacts.php' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> Pesan Kontak
            </a>
            <a href="manage_users.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'active' : ''; ?>">
                <i class="fas fa-user-cog"></i> Kelola Pengguna
            </a>
            <a href="../logout.php" class="list-group-item list-group-item-action text-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</div>
