<?php
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    exit('File ini tidak untuk diakses langsung.');
}
require_once __DIR__ . '/../controller/db_connection.php';
require_once __DIR__ . '/../controller/categories_crud.php';

$error_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action_url = 'dashboard-cooking.php?page=categories';
    if (isset($_POST['add_category'])) {
        if (!createCategory($_POST)) {
            $error_message = 'Gagal menambahkan kategori. Nama atau slug mungkin sudah ada.';
        } else {
            header("Location: $action_url&status=added");
            exit;
        }
    } elseif (isset($_POST['edit_category'])) {
        if (!updateCategory($_POST)) {
            $error_message = 'Gagal memperbarui kategori. Nama atau slug mungkin sudah ada.';
        } else {
            header("Location: $action_url&status=updated");
            exit;
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    if (!deleteCategory($_GET['id'])) {
        header("Location: dashboard-cooking.php?page=categories&status=error_in_use");
    } else {
        header("Location: dashboard-cooking.php?page=categories&status=deleted");
    }
    exit;
}

$searchTerm = $_GET['search'] ?? '';
$categories = getAllCategories($searchTerm);
$edit_category_data = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $edit_category_data = getCategoryById($_GET['id']);
}
?>

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Manajemen Kategori</h1>

    <?php if (isset($_GET['status'])): ?>
        <div class="bg-green-100 border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php
            if ($_GET['status'] === 'added') echo 'Kategori berhasil ditambahkan.';
            if ($_GET['status'] === 'updated') echo 'Kategori berhasil diperbarui.';
            if ($_GET['status'] === 'deleted') echo 'Kategori berhasil dihapus.';
            ?>
        </div>
    <?php endif; ?>
     <?php if ((isset($_GET['status']) && $_GET['status'] === 'error_in_use') || !empty($error_message)): ?>
        <div class="bg-red-100 border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo $error_message ?: 'Gagal menghapus: Kategori sedang digunakan oleh artikel atau aktivitas.'; ?>
        </div>
    <?php endif; ?>


    <div class="mb-4">
        <a href="dashboard-cooking.php?page=add_category" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            Tambah Kategori Baru
        </a>
    </div>

    <?php if ($edit_category_data): ?>
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <h2 class="text-xl font-semibold mb-4">Edit Kategori</h2>
        <form action="dashboard-cooking.php?page=edit_category" method="POST" class="flex items-center space-x-4">
            <input type="hidden" name="id" value="<?php echo $edit_category_data['id']; ?>">
            <input type="text" name="name" placeholder="Nama Kategori" class="flex-grow mt-1 block w-full rounded-md border-gray-300" value="<?php echo htmlspecialchars($edit_category_data['name'] ?? ''); ?>" required>
            <div>
                <button type="submit" name="edit_category" class="bg-indigo-600 text-white py-2 px-4 rounded">Update</button>
                <a href="dashboard-cooking.php?page=categories" class="ml-2 text-gray-600">Batal</a>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <div class="mb-6">
        <form action="dashboard-cooking.php" method="GET">
            <input type="hidden" name="page" value="categories">
            <div class="flex">
                <input type="text" name="search" class="w-full px-4 py-2 border rounded-l-md" placeholder="Cari kategori berdasarkan nama..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700">Cari</button>
            </div>
        </form>
    </div>

    <div class="space-y-4">
         <?php if (empty($categories)): ?>
            <div class="text-center py-8 text-gray-500 bg-white rounded-lg shadow-md">
                <p>
                    <?php if (!empty($searchTerm)): ?>
                        Kategori dengan nama "<?php echo htmlspecialchars($searchTerm); ?>" tidak ditemukan.
                    <?php else: ?>
                        Belum ada kategori.
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>
            <?php foreach ($categories as $category): ?>
                <div class="bg-white p-4 rounded-lg shadow-md">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                        <div class="flex items-center mb-4 sm:mb-0">
                            <div class="w-12 h-12 rounded-md bg-green-100 flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                            </div>
                            <div class="flex-grow">
                                <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($category['name']); ?></h3>
                                <p class="text-sm text-gray-500">
                                    <?php echo $category['activity_count']; ?> Aktivitas, <?php echo $category['article_count']; ?> Artikel
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4 ml-auto sm:ml-0">
                            <div class="flex space-x-3">
                                <a href="dashboard-cooking.php?page=categories&action=edit&id=<?php echo $category['id']; ?>" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Edit</a>
                                <a href="dashboard-cooking.php?page=categories&action=delete&id=<?php echo $category['id']; ?>" class="text-sm font-medium text-red-600 hover:text-red-800" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>