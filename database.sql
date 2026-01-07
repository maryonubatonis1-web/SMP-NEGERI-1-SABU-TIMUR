-- Database schema for SMP N1 Sabu Timur
-- Run this SQL to create the database structure

CREATE DATABASE IF NOT EXISTS smp_negeri_1_sabu_timur;
USE smp_negeri_1_sabu_timur;

-- Users table for authentication
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'teacher', 'student') NOT NULL DEFAULT 'student',
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Staff table
CREATE TABLE staff (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    photo VARCHAR(255),
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- News table
CREATE TABLE news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    author_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Achievements table
CREATE TABLE achievements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    date_achieved DATE,
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Gallery table
CREATE TABLE gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    description TEXT,
    uploaded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students table (for student management)
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,
    nis VARCHAR(20) UNIQUE,
    nisn VARCHAR(20) UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    birth_date DATE,
    gender ENUM('L', 'P'),
    address TEXT,
    phone VARCHAR(20),
    parent_name VARCHAR(100),
    parent_phone VARCHAR(20),
    class VARCHAR(10),
    enrollment_year YEAR,
    status ENUM('active', 'inactive', 'graduated') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Teachers table (for teacher management)
CREATE TABLE teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,
    nip VARCHAR(20) UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    birth_date DATE,
    gender ENUM('L', 'P'),
    address TEXT,
    phone VARCHAR(20),
    subject VARCHAR(100),
    hire_date DATE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Classes table
CREATE TABLE classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_name VARCHAR(20) NOT NULL,
    grade INT NOT NULL,
    academic_year VARCHAR(10) NOT NULL,
    homeroom_teacher_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (homeroom_teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

-- Subjects table
CREATE TABLE subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(10) UNIQUE NOT NULL,
    description TEXT,
    teacher_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

-- Grades table
CREATE TABLE grades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    class_id INT NOT NULL,
    academic_year VARCHAR(10) NOT NULL,
    semester ENUM('1', '2') NOT NULL,
    grade DECIMAL(5,2),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
);

-- Events table
CREATE TABLE events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    event_time TIME,
    location VARCHAR(255),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Announcements table
CREATE TABLE announcements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    target_audience ENUM('all', 'students', 'teachers', 'parents') DEFAULT 'all',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert default admin user
INSERT INTO users (username, password, full_name, role, status) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', 'active'),
('spenzasatim', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Spenza Satim', 'admin', 'active');

-- Insert sample staff
INSERT INTO staff (name, position, bio) VALUES
('Dr. Ahmad Santoso, M.Pd.', 'Kepala Sekolah', 'Kepala sekolah dengan pengalaman lebih dari 15 tahun di bidang pendidikan.'),
('Siti Nurhaliza, S.Pd.', 'Wakil Kepala Sekolah', 'Berpengalaman dalam manajemen sekolah dan pengembangan kurikulum.'),
('Budi Prasetyo, S.Pd.', 'Guru Matematika', 'Guru matematika berlisensi dengan metode pengajaran inovatif.'),
('Maya Sari, S.Pd.', 'Guru Bahasa Indonesia', 'Ahli dalam pengembangan literasi dan bahasa.'),
('Rudi Hartono, S.Pd.', 'Guru IPA', 'Spesialis sains dengan fokus pada eksperimen praktis.');

-- Insert sample achievements
INSERT INTO achievements (title, value, description) VALUES
('Juara Umum OSN', 5, 'Juara umum olimpiade sains nasional'),
('Medali Emas Porprov', 12, 'Medali emas pada porprov kabupaten'),
('Siswa Berprestasi', 25, 'Siswa yang mendapat penghargaan akademik'),
('Tim Robotik', 3, 'Penghargaan kompetisi robotik nasional');

-- Insert sample news
INSERT INTO news (title, content, author_id) VALUES
('Penerimaan Siswa Baru 2024', 'Pendaftaran siswa baru untuk tahun ajaran 2024/2025 telah dibuka. Silakan daftar secara online melalui portal siswa.', 1),
('Workshop Pengembangan Guru', 'Sekolah mengadakan workshop pengembangan profesionalisme guru dengan tema "Pendidikan Abad 21".', 1),
('Kunjungan Industri ke PT. Teknologi Maju', 'Siswa kelas 9 mengikuti kunjungan industri untuk memahami dunia kerja.', 1);

-- Insert sample gallery
INSERT INTO gallery (title, image_path, description) VALUES
('Kegiatan Belajar Mengajar', 'https://via.placeholder.com/400x300?text=KBM', 'Aktivitas belajar mengajar di kelas'),
('Lomba Olahraga', 'https://via.placeholder.com/400x300?text=Olahraga', 'Kompetisi olahraga antar kelas'),
('Pentas Seni', 'https://via.placeholder.com/400x300?text=Seni', 'Pertunjukan seni siswa'),
('Kunjungan Tamu', 'https://via.placeholder.com/400x300?text=Kunjungan', 'Kunjungan tamu kehormatan'),
('Praktikum IPA', 'https://via.placeholder.com/400x300?text=Praktikum', 'Kegiatan praktikum di laboratorium'),
('Kegiatan Ekstrakurikuler', 'https://via.placeholder.com/400x300?text=Ekskul', 'Berbagai kegiatan ekstrakurikuler siswa');

-- Insert sample subjects
INSERT INTO subjects (subject_name, subject_code, description) VALUES
('Bahasa Indonesia', 'BIND', 'Mata pelajaran bahasa dan sastra Indonesia'),
('Matematika', 'MTK', 'Ilmu matematika dan logika'),
('IPA', 'IPA', 'Ilmu Pengetahuan Alam'),
('IPS', 'IPS', 'Ilmu Pengetahuan Sosial'),
('Bahasa Inggris', 'BING', 'Bahasa Inggris sebagai bahasa asing'),
('Pendidikan Agama Islam', 'PAI', 'Pendidikan agama dan moral'),
('Pendidikan Kewarganegaraan', 'PKN', 'Pendidikan kewarganegaraan'),
('Seni Budaya', 'SENI', 'Pendidikan seni dan budaya'),
('Prakarya', 'PRAK', 'Keterampilan dan karya'),
('Penjasorkes', 'PJOK', 'Pendidikan jasmani dan olahraga');

-- Create indexes for better performance
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_news_created_at ON news(created_at);
CREATE INDEX idx_events_date ON events(event_date);
CREATE INDEX idx_grades_student ON grades(student_id);
CREATE INDEX idx_grades_subject ON grades(subject_id);
