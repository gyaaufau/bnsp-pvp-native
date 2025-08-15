<?php
// Pastikan file ini hanya di-include, bukan dijalankan langsung
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    exit('File ini tidak untuk diakses langsung.');
}

// Pastikan koneksi dan fungsi sudah ada, jika belum, panggil
if (!function_exists('getAllUsers')) {
    require_once __DIR__ . '/../controller/db_connection.php';
    require_once __DIR__ . '/../controller/users_crud.php';
    require_once __DIR__ . '/../controller/activities_crud.php';
}

// Logika untuk menangani form submission (Create, Update, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action_url = 'dashboard-cooking.php?page=users';
    
    if (isset($_POST['add_user'])) {
        handlePost($_POST);
        header("Location: $action_url&status=added");
        exit;
    } elseif (isset($_POST['edit_user'])) {
        handlePut($_POST);
        header("Location: $action_url&status=updated");
        exit;
    }
}

// Logika untuk menghapus user
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    handleDelete(['id' => $_GET['id']]);
    header("Location: dashboard-cooking.php?page=users&status=deleted");
    exit;
}

// Ambil data semua user untuk ditampilkan
$searchTerm = $_GET['search'] ?? '';
$users = getAllUsers($searchTerm);
$edit_user_data = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $edit_user_data = getUserById($_GET['id']);
}
$all_activities = getAllActivities();
?>

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Manajemen Pengguna</h1>

    <?php if (isset($_GET['status'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">
                <?php
                if ($_GET['status'] === 'added') echo 'Pengguna berhasil ditambahkan.';
                if ($_GET['status'] === 'updated') echo 'Pengguna berhasil diperbarui.';
                if ($_GET['status'] === 'deleted') echo 'Pengguna berhasil dihapus.';
                ?>
            </span>
        </div>
    <?php endif; ?>

    <div class="mb-4">
        <a href="dashboard-cooking.php?page=add_user" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            Tambah Pengguna Baru
        </a>
    </div>

    <?php if ($edit_user_data): ?>
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <h2 class="text-xl font-semibold mb-4">Edit Pengguna</h2>
        <form action="dashboard-cooking.php?page=edit_user" method="POST">
            <input type="hidden" name="id" value="<?php echo $edit_user_data['id']; ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="<?php echo htmlspecialchars($edit_user_data['name'] ?? ''); ?>" required>
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="<?php echo htmlspecialchars($edit_user_data['email'] ?? ''); ?>" required>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" id="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                    <select name="role" id="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="STUDENT" <?php echo ($edit_user_data['role'] === 'STUDENT') ? 'selected' : ''; ?>>Student</option>
                        <option value="CHEF" <?php echo ($edit_user_data['role'] === 'CHEF') ? 'selected' : ''; ?>>Chef</option>
                        <option value="ADMIN" <?php echo ($edit_user_data['role'] === 'ADMIN') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="bio" class="block text-sm font-medium text-gray-700">Bio</label>
                    <textarea name="bio" id="bio" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"><?php echo htmlspecialchars($edit_user_data['bio'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" name="edit_user" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Update Pengguna</button>
                <a href="dashboard-cooking.php?page=users" class="ml-4 text-sm text-gray-600">Batal Edit</a>
            </div>
        </form>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const activitiesField = document.getElementById('activities-field');

    function toggleActivitiesField() {
        if (roleSelect.value === 'STUDENT') {
            activitiesField.style.display = 'block';
        } else {
            activitiesField.style.display = 'none';
        }
    }

    // Initial check
    toggleActivitiesField();

    // Listen for changes
    roleSelect.addEventListener('change', toggleActivitiesField);
});
</script>
<!-- Tabel Daftar Pengguna -->
    <!-- Search Form -->
    <div class="mb-6">
        <form action="dashboard-cooking.php" method="GET">
            <input type="hidden" name="page" value="users">
            <div class="flex">
                <input type="text" name="search" class="w-full px-4 py-2 border rounded-l-md" placeholder="Cari pengguna berdasarkan nama atau email..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700">Cari</button>
            </div>
        </form>
    </div>

    <!-- User List (Card-based Rows) -->
    <div class="space-y-4">
        <?php if (empty($users)): ?>
            <div class="text-center py-8 text-gray-500 bg-white rounded-lg shadow-md">
                 <p>
                    <?php if (!empty($searchTerm)): ?>
                        Pengguna dengan nama atau email "<?php echo htmlspecialchars($searchTerm); ?>" tidak ditemukan.
                    <?php else: ?>
                        Belum ada pengguna.
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>
            <?php foreach ($users as $user): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center">
                        <div class="flex items-center mb-4 sm:mb-0">
                            <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center mr-4 flex-shrink-0">
                                <span class="text-xl font-bold text-gray-600"><?php echo strtoupper(substr($user['name'], 0, 1)); ?></span>
                            </div>
                            <div class="flex-grow">
                                <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($user['name']); ?></h3>
                                <p class="text-sm text-gray-500"><?php echo htmlspecialchars($user['email']); ?></p>
                                <p class="text-xs text-gray-500 mt-1 hidden md:block"><?php echo htmlspecialchars($user['bio'] ?? 'Tidak ada bio.'); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4 ml-auto sm:ml-0">
                             <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                <?php
                                    if ($user['role'] == 'ADMIN') echo 'bg-red-100 text-red-800';
                                    elseif ($user['role'] == 'CHEF') echo 'bg-yellow-100 text-yellow-800';
                                    else echo 'bg-green-100 text-green-800'; // Student as green
                                ?>
                            ">
                                <?php echo htmlspecialchars($user['role']); ?>
                            </span>
                            <div class="flex space-x-3">
                                <a href="dashboard-cooking.php?page=users&action=edit&id=<?php echo $user['id']; ?>" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Edit</a>
                                <a href="dashboard-cooking.php?page=users&action=delete&id=<?php echo $user['id']; ?>" class="text-sm font-medium text-red-600 hover:text-red-800" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">Hapus</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>