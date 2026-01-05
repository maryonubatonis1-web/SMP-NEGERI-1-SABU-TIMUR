<?php
require_once 'config.php';

// Sample data for users
$users = [
    ['username' => 'admin', 'full_name' => 'Admin Utama', 'email' => 'admin@smpn1sabutimur.sch.id', 'password' => password_hash('2026', PASSWORD_DEFAULT), 'role' => 'admin'],
    ['username' => 'atinormiati', 'full_name' => 'Atinormiati Ludji', 'email' => 'kepala@smpn1sabutimur.sch.id', 'password' => password_hash('2026', PASSWORD_DEFAULT), 'role' => 'teacher'],
    ['username' => 'mesrina', 'full_name' => 'Mesrina Ly', 'email' => 'mesrina@smpn1sabutimur.sch.id', 'password' => password_hash('2026', PASSWORD_DEFAULT), 'role' => 'teacher'],
    ['username' => 'maritje', 'full_name' => 'Maritje J Lokay', 'email' => 'maritje@smpn1sabutimur.sch.id', 'password' => password_hash('2026', PASSWORD_DEFAULT), 'role' => 'teacher'],
    ['username' => 'ahmad', 'full_name' => 'Ahmad Siswa', 'email' => 'ahmad@student.sch.id', 'password' => password_hash('2026', PASSWORD_DEFAULT), 'role' => 'student'],
    ['username' => 'siti', 'full_name' => 'Siti Siswi', 'email' => 'siti@student.sch.id', 'password' => password_hash('2026', PASSWORD_DEFAULT), 'role' => 'student'],
];

// Insert users
foreach ($users as $user) {
    $stmt = $conn->prepare("INSERT INTO users (username, full_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $user['username'], $user['full_name'], $user['email'], $user['password'], $user['role']);
    $stmt->execute();
}

// Insert teachers
$teachers = [
    ['user_id' => 2, 'nip' => '1980010112345678', 'full_name' => 'Atinormiati Ludji', 'subject' => 'Administrasi'],
    ['user_id' => 3, 'nip' => '1980020212345678', 'full_name' => 'Mesrina Ly', 'subject' => 'Matematika'],
    ['user_id' => 4, 'nip' => '1980030312345678', 'full_name' => 'Maritje J Lokay', 'subject' => 'IPA'],
];

foreach ($teachers as $teacher) {
    $stmt = $conn->prepare("INSERT INTO teachers (user_id, nip, full_name, subject) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $teacher['user_id'], $teacher['nip'], $teacher['full_name'], $teacher['subject']);
    $stmt->execute();
}

// Insert students
$students = [
    ['user_id' => 5, 'nis' => '2024001', 'nisn' => '1234567890', 'full_name' => 'Ahmad Siswa', 'class' => '9A'],
    ['user_id' => 6, 'nis' => '2024002', 'nisn' => '1234567891', 'full_name' => 'Siti Siswi', 'class' => '9A'],
];

foreach ($students as $student) {
    $stmt = $conn->prepare("INSERT INTO students (user_id, nis, nisn, full_name, class) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $student['user_id'], $student['nis'], $student['nisn'], $student['full_name'], $student['class']);
    $stmt->execute();
}

// Sample data for staff
$staff = [
    ['name' => 'Atinormiati Ludji', 'position' => 'Kepala Sekolah', 'image' => 'kepsek.png', 'bio' => 'Kepala Sekolah dengan pengalaman 15+ tahun dalam administrasi dan kurikulum.', 'email' => 'kepala@smpn1sabutimur.sch.id'],
    ['name' => 'Mesrina Ly, S. Si, Gr', 'position' => 'Guru Matematika', 'image' => 'mesri.png', 'bio' => 'Guru Matematika dengan fokus pada problem solving dan kompetisi.', 'email' => 'mesrina@smpn1sabutimur.sch.id'],
    ['name' => 'Maritje J Lokay', 'position' => 'Guru IPA', 'image' => 'maritje.png', 'bio' => 'Guru IPA yang memimpin praktikum laboratorium dan eksperimen.', 'email' => 'maritje@smpn1sabutimur.sch.id'],
    ['name' => 'Norianti Rihi, S. Pd. Gr', 'position' => 'Guru IPS', 'image' => 'norsa.png', 'bio' => 'Guru IPS dengan minat pada studi budaya lokal dan sejarah.', 'email' => 'norianti@smpn1sabutimur.sch.id'],
    ['name' => 'Arison Modjo Djami, S. Pd. Gr', 'position' => 'Guru PJOK', 'image' => 'aris.png', 'bio' => 'Guru PJOK yang memimpin pembinaan olahraga sekolah.', 'email' => 'arison@smpn1sabutimur.sch.id'],
    ['name' => 'Reni Banga, S. Pd. Gr', 'position' => 'Guru Bahasa Indonesia', 'image' => 'reni.png', 'bio' => 'Guru Bahasa Indonesia dengan pendekatan komunikasi efektif.', 'email' => 'reni@smpn1sabutimur.sch.id'],
    ['name' => 'Kirenius Labu Ipi, S.Pd. Gr', 'position' => 'Guru IPA', 'image' => 'kire.png', 'bio' => 'Guru IPA dengan spesialisasi biologi dan ekologi.', 'email' => 'kirenius@smpn1sabutimur.sch.id'],
    ['name' => 'Albertina Tari, S. Pd. Gr', 'position' => 'Guru Agama', 'image' => 'albert.png', 'bio' => 'Guru Agama yang membimbing pengembangan karakter spiritual.', 'email' => 'albertina@smpn1sabutimur.sch.id'],
    ['name' => 'Jublina Talo S.Pd. Gr', 'position' => 'Guru Bahasa Inggris', 'image' => 'jubliana.png', 'bio' => 'Guru Bahasa Inggris dengan pendekatan komunikasi praktis.', 'email' => 'jublina@smpn1sabutimur.sch.id'],
    ['name' => 'Esti Giri, S. Pd. Gr', 'position' => 'Guru BK', 'image' => 'esti.png', 'bio' => 'Guru BK yang membantu pengembangan karakter dan konseling siswa.', 'email' => 'esti@smpn1sabutimur.sch.id'],
    ['name' => 'Evo Pandual', 'position' => 'Guru Informatika', 'image' => 'evo.png', 'bio' => 'Guru Informatika yang mengajarkan programming dan teknologi digital.', 'email' => 'evo@smpn1sabutimur.sch.id'],
    ['name' => 'Sumartince Haba Radja, S.Pd. Gr', 'position' => 'Guru Seni Budaya', 'image' => 'sumar.png', 'bio' => 'Guru Seni yang memimpin ekskul seni dan pameran karya siswa.', 'email' => 'sumartince@smpn1sabutimur.sch.id'],
    ['name' => 'Aprianus Riwu Djami, S. Pd. Gr', 'position' => 'Guru PJOK', 'image' => 'apri pjok.png', 'bio' => 'Guru PJOK yang fokus pada kesehatan dan kebugaran siswa.', 'email' => 'aprianus@smpn1sabutimur.sch.id'],
];

// Insert staff
foreach ($staff as $member) {
    $stmt = $conn->prepare("INSERT INTO staff (name, position, image, bio, email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $member['name'], $member['position'], $member['image'], $member['bio'], $member['email']);
    $stmt->execute();
}

// Sample news
$news = [
    [
        'title' => 'Pesta Olahraga Sekolah Berhasil Digelar',
        'content' => 'Pesta olahraga sekolah yang diselenggarakan pada tanggal 15 Oktober 2023 berjalan sukses dengan partisipasi penuh dari seluruh siswa. Berbagai cabang olahraga seperti sepak bola, basket, dan atletik ditampilkan dengan semangat tinggi.',
        'image' => 'fotogedung.jpg',
        'author_id' => 1
    ],
    [
        'title' => 'Tim Lomba Sains Raih Juara 2 Tingkat Kabupaten',
        'content' => 'Tim lomba sains SMP N1 Sabu Timur berhasil meraih juara 2 dalam kompetisi sains tingkat kabupaten. Prestasi ini membanggakan dan menunjukkan kemampuan siswa dalam bidang sains.',
        'image' => 'fotogedung.jpg',
        'author_id' => 1
    ],
    [
        'title' => 'Perayaan Hari Kemerdekaan 17 Agustus',
        'content' => 'Perayaan Hari Kemerdekaan 17 Agustus berlangsung meriah dengan berbagai kegiatan seperti upacara bendera, lomba tradisional, dan pentas seni siswa.',
        'image' => 'fotogedung.jpg',
        'author_id' => 1
    ],
    [
        'title' => 'Pelatihan Guru Kurikulum Merdeka',
        'content' => 'Para guru mengikuti pelatihan intensif tentang implementasi Kurikulum Merdeka. Pelatihan ini bertujuan untuk meningkatkan kualitas pembelajaran dan metodologi pengajaran modern.',
        'image' => 'fotogedung.jpg',
        'author_id' => 1
    ],
    [
        'title' => 'Donasi Perpustakaan dari Alumni',
        'content' => 'Alumni SMP N1 Sabu Timur memberikan donasi buku untuk memperkaya koleksi perpustakaan sekolah. Donasi ini sangat bermanfaat untuk meningkatkan minat baca siswa.',
        'image' => 'fotogedung.jpg',
        'author_id' => 1
    ],
    [
        'title' => 'Proyek Kewirausahaan Siswa',
        'content' => 'Siswa kelas 9 mengembangkan proyek kewirausahaan dengan membuat produk kreatif. Proyek ini mengajarkan siswa tentang dunia bisnis sejak dini.',
        'image' => 'fotogedung.jpg',
        'author_id' => 1
    ],
];

// Insert news
foreach ($news as $item) {
    $stmt = $conn->prepare("INSERT INTO news (title, content, image, author_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $item['title'], $item['content'], $item['image'], $item['author_id']);
    $stmt->execute();
}

// Sample gallery
$gallery = [
    ['title' => 'Kelas Modern', 'image_path' => 'fotogedung.jpg', 'description' => 'Ruang kelas dengan fasilitas modern'],
    ['title' => 'Lab Komputer', 'image_path' => 'fotogedung.jpg', 'description' => 'Laboratorium komputer untuk pembelajaran IT'],
    ['title' => 'Lapangan Olahraga', 'image_path' => 'fotogedung.jpg', 'description' => 'Lapangan olahraga untuk kegiatan jasmani'],
    ['title' => 'Perpustakaan', 'image_path' => 'fotogedung.jpg', 'description' => 'Perpustakaan dengan koleksi buku lengkap'],
    ['title' => 'Laboratorium IPA', 'image_path' => 'fotogedung.jpg', 'description' => 'Lab IPA untuk praktikum sains'],
    ['title' => 'Ruang Seni', 'image_path' => 'fotogedung.jpg', 'description' => 'Ruang seni untuk kegiatan kreatif'],
    ['title' => 'Kegiatan Ekstrakurikuler', 'image_path' => 'fotogedung.jpg', 'description' => 'Kegiatan pramuka dan olahraga'],
    ['title' => 'Pameran Seni', 'image_path' => 'fotogedung.jpg', 'description' => 'Pameran karya seni siswa'],
];

// Insert gallery
foreach ($gallery as $item) {
    $stmt = $conn->prepare("INSERT INTO gallery (title, image_path, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $item['title'], $item['image_path'], $item['description']);
    $stmt->execute();
}

// Sample achievements
$achievements = [
    ['title' => 'Juara 1 Lomba Matematika Tingkat Provinsi', 'description' => 'Tim matematika meraih juara 1 dalam kompetisi matematika tingkat provinsi NTT', 'date_achieved' => '2023-11-15', 'category' => 'Akademik'],
    ['title' => 'Juara 2 Lomba Sains Tingkat Kabupaten', 'description' => 'Tim sains berhasil meraih juara 2 dalam kompetisi sains tingkat kabupaten', 'date_achieved' => '2023-10-20', 'category' => 'Akademik'],
    ['title' => 'Juara 1 Lomba Seni Tari', 'description' => 'Grup tari tradisional meraih juara 1 dalam festival seni budaya', 'date_achieved' => '2023-09-10', 'category' => 'Seni'],
    ['title' => 'Juara 3 Basket Putra', 'description' => 'Tim basket putra meraih juara 3 dalam kejuaraan basket antar sekolah', 'date_achieved' => '2023-08-25', 'category' => 'Olahraga'],
    ['title' => 'Penghargaan Sekolah Adiwiyata', 'description' => 'Sekolah mendapat penghargaan Adiwiyata tingkat kabupaten', 'date_achieved' => '2023-07-05', 'category' => 'Lingkungan'],
];

// Insert achievements
foreach ($achievements as $achievement) {
    $stmt = $conn->prepare("INSERT INTO achievements (title, description, date_achieved, category) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $achievement['title'], $achievement['description'], $achievement['date_achieved'], $achievement['category']);
    $stmt->execute();
}

// Sample subjects
$subjects = [
    ['name' => 'Matematika', 'teacher_id' => 2],
    ['name' => 'Bahasa Indonesia', 'teacher_id' => 2],
    ['name' => 'Bahasa Inggris', 'teacher_id' => 2],
    ['name' => 'IPA', 'teacher_id' => 3],
    ['name' => 'IPS', 'teacher_id' => 4],
    ['name' => 'PJOK', 'teacher_id' => 5],
    ['name' => 'Seni Budaya', 'teacher_id' => 12],
    ['name' => 'Informatika', 'teacher_id' => 11],
    ['name' => 'Agama', 'teacher_id' => 8],
    ['name' => 'PKN', 'teacher_id' => 2],
];

// Insert subjects
foreach ($subjects as $subject) {
    $stmt = $conn->prepare("INSERT INTO subjects (name, teacher_id) VALUES (?, ?)");
    $stmt->bind_param("si", $subject['name'], $subject['teacher_id']);
    $stmt->execute();
}

// Sample grades for students
$grades = [
    ['student_id' => 5, 'subject_id' => 1, 'grade' => 85, 'semester' => 'Ganjil 2023/2024'],
    ['student_id' => 5, 'subject_id' => 2, 'grade' => 88, 'semester' => 'Ganjil 2023/2024'],
    ['student_id' => 5, 'subject_id' => 3, 'grade' => 82, 'semester' => 'Ganjil 2023/2024'],
    ['student_id' => 5, 'subject_id' => 4, 'grade' => 90, 'semester' => 'Ganjil 2023/2024'],
    ['student_id' => 6, 'subject_id' => 1, 'grade' => 87, 'semester' => 'Ganjil 2023/2024'],
    ['student_id' => 6, 'subject_id' => 2, 'grade' => 85, 'semester' => 'Ganjil 2023/2024'],
    ['student_id' => 6, 'subject_id' => 3, 'grade' => 89, 'semester' => 'Ganjil 2023/2024'],
    ['student_id' => 6, 'subject_id' => 4, 'grade' => 86, 'semester' => 'Ganjil 2023/2024'],
];

// Insert grades
foreach ($grades as $grade) {
    $stmt = $conn->prepare("INSERT INTO grades (student_id, subject_id, grade, semester) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $grade['student_id'], $grade['subject_id'], $grade['grade'], $grade['semester']);
    $stmt->execute();
}

echo "Database populated successfully with sample data!";
echo "<br><br>";
echo "<strong>Login Credentials:</strong><br>";
echo "Admin: admin / 2026<br>";
echo "Teacher: mesrina / 2026<br>";
echo "Teacher: atinormiati / 2026<br>";
echo "Teacher: maritje / 2026<br>";
echo "Student: ahmad / 2026<br>";
echo "Student: siti / 2026<br>";
?>
