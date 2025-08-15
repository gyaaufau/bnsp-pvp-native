-- =============================================
-- SCRIPT PEMBUATAN TABEL UNTUK WEBSITE SEKOLAH MEMASAK
-- Dialek: MySQL
-- =============================================

-- Tabel untuk Pengguna (Admin, Chef, Author)
CREATE TABLE `User` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('ADMIN', 'CHEF', 'STUDENT') NOT NULL DEFAULT 'STUDENT',
    `bio` TEXT,
    `profilePicture` VARCHAR(255)
);

-- Tabel untuk Kategori (dipakai untuk Aktivitas dan Berita)
CREATE TABLE `Category` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) UNIQUE NOT NULL,
    `slug` VARCHAR(255) UNIQUE NOT NULL
);

-- Tabel untuk Aktivitas (Workshop, Demo Masak, dll.)
CREATE TABLE `Activity` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) UNIQUE NOT NULL,
    `description` TEXT NOT NULL,
    `schedule` DATETIME NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `imageUrl` VARCHAR(255) NULL,
    `quota` INT NOT NULL DEFAULT 0,
    `chefId` INT NULL,
    `categoryId` INT NULL,
    FOREIGN KEY (`chefId`) REFERENCES `User`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`categoryId`) REFERENCES `Category`(`id`) ON DELETE SET NULL
);

-- Tabel Pendaftaran (menghubungkan User dan Activity)
CREATE TABLE `Enrollment` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `studentId` INT NOT NULL,
    `activityId` INT NOT NULL,
    `enrolledAt` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`studentId`) REFERENCES `User`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`activityId`) REFERENCES `Activity`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_enrollment` (`studentId`, `activityId`)
);

-- Tabel untuk Berita atau Artikel
CREATE TABLE `NewsArticle` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) UNIQUE NOT NULL,
    `content` TEXT NOT NULL,
    `imageUrl` VARCHAR(255),
    `publishedAt` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `authorId` INT,
    `categoryId` INT,
    FOREIGN KEY (`authorId`) REFERENCES `User`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`categoryId`) REFERENCES `Category`(`id`) ON DELETE SET NULL
);


-- Tabel untuk pesan dari form kontak
CREATE TABLE `ContactSubmission` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `submittedAt` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('PENDING', 'REPLIED', 'ARCHIVED') NOT NULL DEFAULT 'PENDING'
);

-- Menambahkan beberapa index untuk performa query yang lebih cepat
CREATE INDEX `idx_activity_chefId` ON `Activity`(`chefId`);
CREATE INDEX `idx_activity_categoryId` ON `Activity`(`categoryId`);
CREATE INDEX `idx_newsarticle_authorId` ON `NewsArticle`(`authorId`);
CREATE INDEX `idx_newsarticle_categoryId` ON `NewsArticle`(`categoryId`);