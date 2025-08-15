<?php
session_start();
require_once '../controller/db_connection.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$activity_id = (int)$_GET['id'];
$connection = $conn;

$activity = null;

try {
    $query = "SELECT a.*, c.name as category_name, u.name as chef_name, u.bio as chef_bio, u.profilePicture as chef_image
              FROM Activity a 
              JOIN Category c ON a.categoryId = c.id 
              JOIN User u ON a.chefId = u.id 
              WHERE a.id = ?";
              
    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param($stmt, "i", $activity_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $activity = mysqli_fetch_assoc($result);
    } else {
        // Handle case where activity is not found
        header("Location: index.php?error=not_found");
        exit;
    }

} catch (Exception $e) {
    error_log("Activity detail page error: " . $e->getMessage());
    header("Location: index.php?error=dberror");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($activity['title']) ?> - Sekolah Memasak Prima</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hero-pattern {
            background-image: radial-gradient(circle at 1px 1px, rgba(255, 165, 0, 0.15) 1px, transparent 0);
            background-size: 20px 20px;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-lg shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <a href="index.php" class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-red-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-utensils text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-900">Sekolah Memasak Prima</span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="index.php#programs" class="text-gray-700 hover:text-orange-600 transition duration-300">Program</a>
                    <a href="index.php#chefs" class="text-gray-700 hover:text-orange-600 transition duration-300">Chef</a>
                    <?php if (isset($_SESSION['user_id'])) : ?>
                        <a href="dashboard-cooking.php" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-300">Dashboard</a>
                    <?php else : ?>
                        <a href="login.php" class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition duration-300">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-12 md:py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Activity Image -->
                <div class="h-64 md:h-80 bg-gradient-to-br from-orange-400 to-red-500 relative hero-pattern">
                    <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                        <h1 class="text-3xl md:text-5xl font-bold text-white text-center px-4"><?= htmlspecialchars($activity['title']) ?></h1>
                    </div>
                </div>

                <div class="p-6 md:p-10">
                    <!-- Meta Info -->
                    <div class="flex flex-wrap items-center gap-4 md:gap-6 text-gray-600 mb-6 border-b pb-6">
                        <div class="flex items-center">
                            <i class="fas fa-tag text-orange-500 mr-2"></i>
                            <span class="font-medium"><?= htmlspecialchars($activity['category_name']) ?></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-calendar-alt text-orange-500 mr-2"></i>
                            <span><?= date('l, d F Y', strtotime($activity['schedule'])) ?></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock text-orange-500 mr-2"></i>
                            <span><?= date('H:i', strtotime($activity['schedule'])) ?> WIB</span>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="prose max-w-none text-gray-700 mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Deskripsi Program</h2>
                        <p><?= nl2br(htmlspecialchars($activity['description'])) ?></p>
                    </div>

                    <!-- Chef Info -->
                    <div class="bg-orange-50 rounded-xl p-6 flex items-center gap-6 mb-8">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-white shadow-md">
                            <img src="../<?= htmlspecialchars($activity['chef_image']) ?>" alt="<?= htmlspecialchars($activity['chef_name']) ?>" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Instruktur: <?= htmlspecialchars($activity['chef_name']) ?></h3>
                            <p class="text-gray-600 mt-1"><?= htmlspecialchars($activity['chef_bio']) ?></p>
                        </div>
                    </div>

                    <!-- Details Grid -->
                    <div class="grid md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <h4 class="font-bold text-gray-800 mb-2">Harga</h4>
                            <p class="text-2xl font-bold text-orange-600">Rp <?= number_format($activity['price'], 0, ',', '.') ?></p>
                        </div>
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <h4 class="font-bold text-gray-800 mb-2">Kuota Tersedia</h4>
                            <p class="text-2xl font-bold text-orange-600"><?= htmlspecialchars($activity['quota']) ?> Peserta</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <!-- <div class="flex flex-col md:flex-row gap-4 mt-10">
                        <a href="#" class="w-full text-center bg-orange-600 text-white px-8 py-4 rounded-xl hover:bg-orange-700 transition duration-300 font-medium text-lg shadow-lg hover:shadow-xl">
                            Daftar Sekarang
                        </a>
                        <a href="index.php#programs" class="w-full text-center border-2 border-gray-300 text-gray-700 px-8 py-4 rounded-xl hover:bg-gray-100 transition duration-300 font-medium text-lg">
                            Kembali ke Program
                        </a>
                    </div> -->
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy; 2025 Sekolah Memasak Prima. All rights reserved.</p>
        </div>
    </footer>

</body>

</html>
<?php
if (isset($connection)) {
    mysqli_close($connection);
}
?>