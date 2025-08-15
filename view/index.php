<?php
session_start();
// Get landing page data
require_once '../controller/db_connection.php';

// Use the correct connection variable name from db_connection.php
$connection = $conn;

$activities = [];
$chefs = [];
$news = [];
$stats = [];

try {
    // Get latest activities/programs
    $activities_query = "SELECT a.*, c.name as category_name, u.name as chef_name 
                        FROM Activity a 
                        JOIN Category c ON a.categoryId = c.id 
                        JOIN User u ON a.chefId = u.id 
                        ORDER BY a.schedule ASC 
                        LIMIT 6";
    $activities_result = mysqli_query($connection, $activities_query);
    if ($activities_result) {
        while ($row = mysqli_fetch_assoc($activities_result)) {
            $activities[] = $row;
        }
    }

    // Get chef instructors
    $chefs_query = "SELECT * FROM User WHERE role = 'CHEF' ORDER BY name ASC";
    $chefs_result = mysqli_query($connection, $chefs_query);
    if ($chefs_result) {
        while ($row = mysqli_fetch_assoc($chefs_result)) {
            $chefs[] = $row;
        }
    }

    // Get latest news articles
    $news_query = "SELECT n.*, u.name as author_name, c.name as category_name 
                   FROM NewsArticle n 
                   JOIN User u ON n.authorId = u.id 
                   JOIN Category c ON n.categoryId = c.id 
                   ORDER BY n.publishedAt DESC 
                   LIMIT 3";
    $news_result = mysqli_query($connection, $news_query);
    if ($news_result) {
        while ($row = mysqli_fetch_assoc($news_result)) {
            $news[] = $row;
        }
    }

    // Get statistics
    $activity_count_result = mysqli_query($connection, "SELECT COUNT(*) as count FROM Activity");
    $chef_count_result = mysqli_query($connection, "SELECT COUNT(*) as count FROM User WHERE role = 'CHEF'");
    $category_count_result = mysqli_query($connection, "SELECT COUNT(*) as count FROM Category");
    $article_count_result = mysqli_query($connection, "SELECT COUNT(*) as count FROM NewsArticle");
    
    $stats = [
        'total_activities' => $activity_count_result ? mysqli_fetch_assoc($activity_count_result)['count'] : 0,
        'total_chefs' => $chef_count_result ? mysqli_fetch_assoc($chef_count_result)['count'] : 0,
        'total_categories' => $category_count_result ? mysqli_fetch_assoc($category_count_result)['count'] : 0,
        'total_articles' => $article_count_result ? mysqli_fetch_assoc($article_count_result)['count'] : 0
    ];

} catch (Exception $e) {
    // Handle database errors gracefully
    error_log("Landing page database error: " . $e->getMessage());
    // Set default values if database fails
    $stats = [
        'total_activities' => 0,
        'total_chefs' => 0,
        'total_categories' => 0,
        'total_articles' => 0
    ];
}

// Handle success/error messages
$success_message = '';
$error_message = '';

if (isset($_GET['success'])) {
    $success_message = 'Terima kasih! Pesan Anda telah berhasil dikirim. Kami akan menghubungi Anda segera.';
}

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'missing_fields':
            $error_message = 'Mohon lengkapi semua field yang diperlukan.';
            break;
        case 'invalid_email':
            $error_message = 'Format email tidak valid.';
            break;
        case 'submit_failed':
            $error_message = 'Gagal mengirim pesan. Silakan coba lagi.';
            break;
        default:
            $error_message = 'Terjadi kesalahan sistem. Silakan coba lagi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sekolah Memasak Prima - Belajar Memasak dari Chef Profesional</title>
    <meta name="description"
        content="Belajar memasak dari chef profesional di Sekolah Memasak Prima. Workshop, kelas memasak, dan program kuliner terbaik untuk pemula hingga profesional.">
    <meta name="keywords" content="sekolah memasak, kelas masak, chef profesional, kuliner, workshop memasak">
    <meta name="author" content="Sekolah Memasak Prima">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="">
    <meta property="og:title" content="Sekolah Memasak Prima - Belajar Memasak dari Chef Profesional">
    <meta property="og:description" content="Belajar memasak dari chef profesional dengan program kuliner terbaik">
    <meta property="og:image" content="">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="">
    <meta property="twitter:title" content="Sekolah Memasak Prima">
    <meta property="twitter:description" content="Belajar memasak dari chef profesional">
    <meta property="twitter:image" content="">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Config -->
    <script src="../assets/js/tailwind-config.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <style>
        .hero-pattern {
            background-image: radial-gradient(circle at 1px 1px, rgba(255, 165, 0, 0.15) 1px, transparent 0);
            background-size: 20px 20px;
        }

        .text-gradient {
            background: linear-gradient(135deg, #f97316 0%, #dc2626 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-10px);
        }

        .scroll-smooth {
            scroll-behavior: smooth;
        }

        .navbar-blur {
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .program-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .chef-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.8) 100%);
        }
    </style>
</head>

<body class="scroll-smooth">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 navbar-blur bg-white/80 border-b border-orange-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-red-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-utensils text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-bold text-gray-900">Sekolah Memasak Prima</span>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-gray-700 hover:text-orange-600 transition duration-300">Beranda</a>
                    <a href="#programs" class="text-gray-700 hover:text-orange-600 transition duration-300">Program</a>
                    <a href="#chefs" class="text-gray-700 hover:text-orange-600 transition duration-300">Chef</a>
                    <a href="#about" class="text-gray-700 hover:text-orange-600 transition duration-300">Tentang</a>
                    <a href="#contact" class="text-gray-700 hover:text-orange-600 transition duration-300">Kontak</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard-cooking.php" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-300">
                            Ke Dashboard
                        </a>
                        <a href="../controller/logout.php" class="text-gray-700 hover:text-orange-600 transition duration-300">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition duration-300">
                            Login Admin
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 hover:text-orange-600 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden hidden bg-white border-t border-orange-100">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="#home" class="block px-3 py-2 text-gray-700 hover:text-orange-600 transition duration-300">Beranda</a>
                    <a href="#programs" class="block px-3 py-2 text-gray-700 hover:text-orange-600 transition duration-300">Program</a>
                    <a href="#chefs" class="block px-3 py-2 text-gray-700 hover:text-orange-600 transition duration-300">Chef</a>
                    <a href="#about" class="block px-3 py-2 text-gray-700 hover:text-orange-600 transition duration-300">Tentang</a>
                    <a href="#contact" class="block px-3 py-2 text-gray-700 hover:text-orange-600 transition duration-300">Kontak</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard-cooking.php" class="block px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-300 text-center">
                            Ke Dashboard
                        </a>
                        <a href="../controller/logout.php" class="block px-3 py-2 text-gray-700 hover:text-orange-600 transition duration-300 text-center">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="block px-3 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition duration-300 text-center">
                            Login Admin
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-red-50 hero-pattern relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-orange-600/10 to-red-600/10"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center min-h-screen py-20">
                <!-- Text Content -->
                <div class="space-y-8 animate-slide-up">
                    <div class="space-y-4">
                        <span class="inline-block px-4 py-2 bg-orange-100 text-orange-800 rounded-full text-sm font-medium">
                            🍳 Sekolah Memasak Terbaik
                        </span>
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                            Belajar Memasak dari
                            <span class="text-gradient">
                                Chef Profesional
                            </span>
                        </h1>
                        <p class="text-xl text-gray-600 leading-relaxed">
                            Wujudkan impian menjadi chef profesional dengan belajar langsung dari para ahli kuliner berpengalaman internasional di fasilitas modern yang lengkap.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <button onclick="scrollToSection('programs')" class="bg-orange-600 text-white px-8 py-4 rounded-xl hover:bg-orange-700 transition duration-300 font-medium text-lg shadow-lg hover:shadow-xl">
                            Lihat Program
                        </button>
                        <button onclick="scrollToSection('contact')" class="border-2 border-orange-600 text-orange-600 px-8 py-4 rounded-xl hover:bg-orange-50 transition duration-300 font-medium text-lg">
                            Hubungi Kami
                        </button>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-8">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-orange-600"><?= $stats['total_activities'] ?? 0 ?>+</div>
                            <div class="text-gray-600 text-sm">Program Kelas</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-orange-600"><?= $stats['total_chefs'] ?? 0 ?></div>
                            <div class="text-gray-600 text-sm">Chef Expert</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-orange-600">500+</div>
                            <div class="text-gray-600 text-sm">Alumni</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-orange-600">98%</div>
                            <div class="text-gray-600 text-sm">Kepuasan</div>
                        </div>
                    </div>
                </div>

                <!-- Image/Visual Content -->
                <div class="relative animate-fade-in">
                    <div class="relative z-10 bg-white rounded-3xl p-8 shadow-2xl">
                        <div class="space-y-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-graduation-cap text-orange-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Sertifikasi Internasional</h3>
                                    <p class="text-gray-600 text-sm">Diakui industri kuliner global</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-users text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Kelas Kecil</h3>
                                    <p class="text-gray-600 text-sm">Maksimal 12 siswa per kelas</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-utensils text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Fasilitas Modern</h3>
                                    <p class="text-gray-600 text-sm">Equipment professional grade</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Elements -->
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-br from-orange-400 to-red-500 rounded-full animate-float opacity-80"></div>
                    <div class="absolute -bottom-6 -left-6 w-16 h-16 bg-gradient-to-br from-green-400 to-blue-500 rounded-full animate-float animation-delay-1000 opacity-80"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-2 bg-orange-100 text-orange-800 rounded-full text-sm font-medium mb-4">
                    Program Unggulan
                </span>
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Pilih Program Sesuai Kebutuhan</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Dari pemula hingga profesional, kami memiliki program yang tepat untuk mengembangkan skill kuliner Anda
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach (array_slice($activities, 0, 6) as $activity): ?>
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition duration-300 overflow-hidden card-hover">
                    <div class="h-48 bg-gradient-to-br from-orange-400 to-red-500 relative">
                        <div class="absolute inset-0 bg-black/20"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-utensils text-white text-4xl"></i>
                        </div>
                        <div class="absolute top-4 left-4 bg-white/90 text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
                            <?= htmlspecialchars($activity['category_name']) ?>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?= htmlspecialchars($activity['title']) ?></h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            <?= htmlspecialchars(substr($activity['description'], 0, 100)) ?>...
                        </p>
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-user-tie text-orange-500 w-4 mr-2"></i>
                                <span><?= htmlspecialchars($activity['chef_name']) ?></span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-calendar text-orange-500 w-4 mr-2"></i>
                                <span><?= date('d M Y, H:i', strtotime($activity['schedule'])) ?></span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-orange-600">Rp <?= number_format($activity['price'], 0, ',', '.') ?></span>
                            <a href="activity_detail.php?id=<?= $activity['id'] ?>" class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition duration-300">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Chefs Section -->
    <section id="chefs" class="py-20 bg-gradient-to-br from-orange-50 to-red-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-2 bg-orange-100 text-orange-800 rounded-full text-sm font-medium mb-4">
                    Tim Pengajar
                </span>
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Chef Berpengalaman</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Belajar langsung dari chef profesional dengan pengalaman internasional
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($chefs as $index => $chef): ?>
                <?php 
                $gradients = [
                    'from-orange-400 to-red-500',
                    'from-pink-400 to-purple-500',
                    'from-green-400 to-blue-500',
                    'from-yellow-400 to-orange-500',
                    'from-blue-400 to-indigo-500',
                    'from-purple-400 to-pink-500'
                ];
                $gradient = $gradients[$index % count($gradients)];
                ?>
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition duration-300 overflow-hidden group chef-card">
                    <div class="h-64 bg-gradient-to-br <?= $gradient ?> relative">
                        <div class="absolute inset-0 bg-black/20"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <?php if ($chef['profilePicture'] && file_exists('.' . $chef['profilePicture'])): ?>
                                <img src="<?= htmlspecialchars($chef['profilePicture']) ?>" alt="<?= htmlspecialchars($chef['name']) ?>" class="w-24 h-24 rounded-full border-4 border-white object-cover">
                            <?php else: ?>
                                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-tie text-orange-600 text-3xl"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?= htmlspecialchars($chef['name']) ?></h3>
                        <p class="text-orange-600 font-medium mb-3">Chef Instructor</p>
                        <p class="text-gray-600 text-sm mb-4">
                            <?= htmlspecialchars(substr($chef['bio'] ?? 'Chef profesional dengan pengalaman internasional', 0, 80)) ?>...
                        </p>
                        <div class="flex justify-center space-x-4">
                            <a href="#" class="text-orange-500 text-lg hover:text-orange-600 transition duration-300">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="text-orange-500 text-lg hover:text-orange-600 transition duration-300">
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <a href="#" class="text-orange-500 text-lg hover:text-orange-600 transition duration-300">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div>
                        <span class="inline-block px-4 py-2 bg-orange-100 text-orange-800 rounded-full text-sm font-medium mb-4">
                            Tentang Kami
                        </span>
                        <h2 class="text-4xl font-bold text-gray-900 mb-6">
                            Membentuk Chef Terbaik Indonesia
                        </h2>
                        <p class="text-xl text-gray-600 leading-relaxed mb-6">
                            Sekolah Memasak Prima didirikan dengan visi menciptakan chef-chef handal yang mampu bersaing di kancah internasional. Dengan fasilitas modern dan kurikulum yang terintegrasi dengan standar dunia.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center p-4">
                            <div class="text-3xl font-bold text-orange-600 mb-2">500+</div>
                            <div class="text-gray-600">Alumni Sukses</div>
                        </div>
                        <div class="text-center p-4">
                            <div class="text-3xl font-bold text-orange-600 mb-2">98%</div>
                            <div class="text-gray-600">Tingkat Kepuasan</div>
                        </div>
                        <div class="text-center p-4">
                            <div class="text-3xl font-bold text-orange-600 mb-2"><?= $stats['total_chefs'] ?? 0 ?></div>
                            <div class="text-gray-600">Chef Profesional</div>
                        </div>
                        <div class="text-center p-4">
                            <div class="text-3xl font-bold text-orange-600 mb-2"><?= $stats['total_activities'] ?? 0 ?>+</div>
                            <div class="text-gray-600">Program Kelas</div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="text-gray-700">Fasilitas dapur modern dengan peralatan profesional</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="text-gray-700">Kurikulum berstandar internasional</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="text-gray-700">Program magang di hotel dan restoran ternama</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="text-gray-700">Sertifikasi resmi yang diakui industri</span>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="bg-gradient-to-br from-orange-100 to-red-100 rounded-3xl p-8">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white rounded-2xl p-6 text-center shadow-lg">
                                <i class="fas fa-utensils text-orange-600 text-3xl mb-4"></i>
                                <h4 class="font-bold text-gray-900">Modern Kitchen</h4>
                                <p class="text-sm text-gray-600 mt-2">Fasilitas dapur dengan teknologi terkini</p>
                            </div>
                            <div class="bg-white rounded-2xl p-6 text-center shadow-lg">
                                <i class="fas fa-certificate text-orange-600 text-3xl mb-4"></i>
                                <h4 class="font-bold text-gray-900">Certified</h4>
                                <p class="text-sm text-gray-600 mt-2">Sertifikat resmi berstandar internasional</p>
                            </div>
                            <div class="bg-white rounded-2xl p-6 text-center shadow-lg">
                                <i class="fas fa-users text-orange-600 text-3xl mb-4"></i>
                                <h4 class="font-bold text-gray-900">Expert Team</h4>
                                <p class="text-sm text-gray-600 mt-2">Tim chef berpengalaman internasional</p>
                            </div>
                            <div class="bg-white rounded-2xl p-6 text-center shadow-lg">
                                <i class="fas fa-star text-orange-600 text-3xl mb-4"></i>
                                <h4 class="font-bold text-gray-900">Quality</h4>
                                <p class="text-sm text-gray-600 mt-2">Standar kualitas tinggi dalam pembelajaran</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <?php if (!empty($news)): ?>
    <section class="py-20 bg-gradient-to-br from-orange-50 to-red-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-2 bg-orange-100 text-orange-800 rounded-full text-sm font-medium mb-4">
                    Berita & Update
                </span>
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Kabar Terbaru</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Dapatkan informasi terbaru seputar dunia kuliner dan program sekolah
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach (array_slice($news, 0, 3) as $article): ?>
                <article class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition duration-300 overflow-hidden">
                    <div class="h-48 bg-gradient-to-br from-orange-400 to-red-500 relative">
                        <div class="absolute inset-0 bg-black/20"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-4xl"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <span><?= htmlspecialchars($article['author_name']) ?></span>
                            <span class="mx-2">•</span>
                            <span><?= date('d M Y', strtotime($article['publishedAt'])) ?></span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
                            <?= htmlspecialchars($article['title']) ?>
                        </h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            <?= htmlspecialchars(substr(strip_tags($article['content']), 0, 120)) ?>...
                        </p>
                        <a href="#" class="text-orange-600 font-medium hover:text-orange-700 transition duration-300">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-2 bg-orange-100 text-orange-800 rounded-full text-sm font-medium mb-4">
                    Hubungi Kami
                </span>
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Mulai Perjalanan Kuliner Anda</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Siap memulai petualangan kuliner? Hubungi kami untuk konsultasi gratis atau daftar program
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Contact Info -->
                <div class="space-y-8">
                    <div class="bg-gradient-to-br from-orange-100 to-red-100 rounded-2xl p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Informasi Kontak</h3>
                        <div class="space-y-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-orange-600 rounded-full flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">Alamat</h4>
                                    <p class="text-gray-600">Jl. Kuliner Raya No. 123, Jakarta Selatan 12345</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-orange-600 rounded-full flex items-center justify-center">
                                    <i class="fas fa-phone text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">Telepon</h4>
                                    <p class="text-gray-600">+62-21-1234-5678</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-orange-600 rounded-full flex items-center justify-center">
                                    <i class="fas fa-envelope text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">Email</h4>
                                    <p class="text-gray-600">info@cookingschool.com</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Operating Hours -->
                    <div class="bg-gray-50 rounded-2xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Jam Operasional</h3>
                        <div class="space-y-2 text-gray-600">
                            <div class="flex justify-between">
                                <span>Senin - Jumat</span>
                                <span>08:00 - 20:00</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Sabtu</span>
                                <span>08:00 - 17:00</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Minggu</span>
                                <span>09:00 - 15:00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <?php if ($success_message): ?>
                    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?= htmlspecialchars($success_message) ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                    <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?= htmlspecialchars($error_message) ?>
                    </div>
                    <?php endif; ?>

                    <form action="../controller/contact_submit.php" method="POST" class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="email" name="email" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                            <textarea id="message" name="message" rows="5" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                placeholder="Ceritakan minat Anda atau ajukan pertanyaan..."></textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700 transition duration-300 font-medium">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- Logo & Description -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-red-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-utensils text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-bold">Sekolah Memasak Prima</span>
                    </div>
                    <p class="text-gray-400 mb-6">
                        Menghadirkan pendidikan kuliner terbaik dengan standar internasional untuk menciptakan chef-chef profesional Indonesia.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-orange-500 transition duration-300">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-orange-500 transition duration-300">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-orange-500 transition duration-300">
                            <i class="fab fa-youtube text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-orange-500 transition duration-300">
                            <i class="fab fa-linkedin text-xl"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold mb-4">Quick Links</h4>
                    <div class="space-y-2">
                        <a href="#home" class="block text-gray-400 hover:text-white transition duration-300">Beranda</a>
                        <a href="#programs" class="block text-gray-400 hover:text-white transition duration-300">Program</a>
                        <a href="#chefs" class="block text-gray-400 hover:text-white transition duration-300">Chef</a>
                        <a href="#about" class="block text-gray-400 hover:text-white transition duration-300">Tentang</a>
                        <a href="#contact" class="block text-gray-400 hover:text-white transition duration-300">Kontak</a>
                    </div>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-bold mb-4">Kontak</h4>
                    <div class="space-y-2 text-gray-400">
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Jakarta Selatan, Indonesia</p>
                        <p><i class="fas fa-phone mr-2"></i>+62-21-1234-5678</p>
                        <p><i class="fas fa-envelope mr-2"></i>info@cookingschool.com</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Sekolah Memasak Prima. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="../assets/js/landing-page.js"></script>
</body>

</html>
<?php
// Close database connection
if (isset($connection)) {
    mysqli_close($connection);
}
?>
