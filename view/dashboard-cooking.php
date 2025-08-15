<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
ob_start();
?>

<div class="flex min-h-screen bg-gray-50">
    <!-- Mobile menu overlay -->
    <div id="mobile-menu-overlay" class="fixed inset-0 z-40 lg:hidden hidden bg-black bg-opacity-50"></div>
    
    <!-- Sidebar -->
    <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-xl transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:relative lg:z-auto lg:shadow-lg lg:flex lg:flex-col">
        <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200 lg:justify-center">
            <div class="flex items-center space-x-2">
                <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <h1 class="text-lg font-bold text-gray-900">Cooking School</h1>
            </div>
            <button id="close-sidebar" class="lg:hidden text-gray-500 hover:text-gray-700">
                 <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <nav class="flex-1 mt-4 px-4 pb-4 overflow-y-auto">
            <div class="space-y-1">
                <?php
                if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'CHEF') {
                    echo '<a href="dashboard-cooking.php?page=dashboard" class="nav-item w-full flex items-center px-4 py-3 text-left text-gray-700 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition-colors">Dashboard</a>';
                
                }
                ?>

                <?php
                if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'CHEF'){
                    echo '<a href="dashboard-cooking.php?page=activities" class="nav-item w-full flex items-center px-4 py-3 text-left text-gray-700 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition-colors">Aktivitas</a>';
                }
                ?>
                
                <?php if ($_SESSION['role'] == 'ADMIN') {
                    echo '<a href="dashboard-cooking.php?page=articles" class="nav-item w-full flex items-center px-4 py-3 text-left text-gray-700 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition-colors">Artikel</a>';
                }
                ?>

                <?php 
                if ($_SESSION['role'] == 'ADMIN'){
                    echo '<a href="dashboard-cooking.php?page=categories" class="nav-item w-full flex items-center px-4 py-3 text-left text-gray-700 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition-colors">Kategori</a>';
                }
                ?>

                <?php if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'CHEF') {

                    echo '<a href="dashboard-cooking.php?page=students" class="nav-item w-full flex items-center px-4 py-3 text-left text-gray-700 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition-colors">Siswa</a>';
                } ?>

                <?php if ($_SESSION['role']== 'ADMIN') {
                    echo '<a href="dashboard-cooking.php?page=users" class="nav-item w-full flex items-center px-4 py-3 text-left text-gray-700 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition-colors">Pengguna</a>';
                } ?>
                
                <?php if ($_SESSION['role'] == 'ADMIN') {
                    echo '<a href="dashboard-cooking.php?page=contacts" class="nav-item w-full flex items-center px-4 py-3 text-left text-gray-700 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition-colors">Kontak</a>';
                } ?>

                <?php if ($_SESSION['role'] == 'STUDENT') {
                    echo '<a href="dashboard-cooking.php?page=enrollment" class="nav-item w-full flex items-center px-4 py-3 text-left text-gray-700 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition-colors">Enrollment</a>';
                } ?>
                
                
            </div>
        </nav>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
            <div class="px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center">
                        <button id="open-sidebar" class="lg:hidden text-gray-500 hover:text-gray-700 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                        <h1 class="text-xl font-semibold text-gray-900">Dashboard</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="index.php" class="bg-gray-200 text-gray-800 px-3 py-2 rounded-lg hover:bg-gray-300">Kembali ke Beranda</a>
                        <a href="../controller/logout.php" class="bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700">Logout</a>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto">
            <?php
            $page = $_GET['page'] ?? 'dashboard';
            $allowed_pages = [
                'dashboard' => 'dashboard_content.php',
                'activities' => 'manage_activities.php',
                'articles' => 'manage_articles.php',
                'categories' => 'manage_categories.php',
                'users' => 'manage_users.php',
                'contacts' => 'manage_contacts.php',
                'students' => 'manage_students.php',
                'enrollment' => 'manage_enrollment.php',

                // Create Enrollment
                'create_enrollment' => '../controller/create_enrollment.php',
                
                // Add Article
                'add_article' => 'add_article.php',
                'create_article' => '../controller/create_article.php',
                'edit_article' => '../controller/edit_article.php',

                // Add Category
                'add_category' => 'add_category.php',
                'create_category' => '../controller/create_category.php',
                'edit_category' => '../controller/edit_category.php',

                // Add Activity
                'add_activity' => 'add_activity.php',
                'create_activity' => '../controller/create_activity.php',
                'edit_activity' => '../controller/edit_activity.php',

                // Add Student
                'add_student' => 'add_student.php',
                'create_student' => '../controller/create_student.php',

                // Add User
                'add_user' => 'add_user.php',
                'create_user' => '../controller/create_user.php',
                'edit_user' => '../controller/edit_user.php',

                // Add Contact
                'add_contact' => 'add_contact.php',
                'create_contact' => '../controller/create_contact.php',
            ];

            if (array_key_exists($page, $allowed_pages) && file_exists($allowed_pages[$page])) {
                include $allowed_pages[$page];
            } else {
                echo '<div class="bg-red-100 text-red-700 p-4 rounded-lg">Halaman tidak ditemukan.</div>';
            }
            ?>
        </main>
    </div>
</div>

<script>
// Responsive sidebar script
const sidebar = document.getElementById('sidebar');
const openSidebarBtn = document.getElementById('open-sidebar');
const closeSidebarBtn = document.getElementById('close-sidebar');
const overlay = document.getElementById('mobile-menu-overlay');

openSidebarBtn.addEventListener('click', () => {
    sidebar.classList.remove('-translate-x-full');
    overlay.classList.remove('hidden');
});

closeSidebarBtn.addEventListener('click', () => {
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
});

overlay.addEventListener('click', () => {
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
});


// Simple script to fetch stats
document.addEventListener('DOMContentLoaded', function() {
    const statsContainer = document.getElementById('totalActivities');
    if (statsContainer) { // Only run if on the main dashboard page
        fetch('/controller/get_stats.php')
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    document.getElementById('totalActivities').textContent = result.data.totalActivities;
                    document.getElementById('totalArticles').textContent = result.data.totalArticles;
                    document.getElementById('totalUsers').textContent = result.data.totalUsers;
                    document.getElementById('totalContacts').textContent = result.data.totalContacts;
                }
            });
    }
});
</script>

<?php
$content = ob_get_clean();
include 'layout.php'; // Pindahkan include ke sini
renderLayout('Dashboard - Sekolah Memasak Prima', $content);
?>