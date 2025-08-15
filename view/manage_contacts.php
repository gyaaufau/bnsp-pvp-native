<?php
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    exit('File ini tidak untuk diakses langsung.');
}
require_once __DIR__ . '/../controller/db_connection.php';
require_once __DIR__ . '/../controller/contacts_crud.php';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action_url = 'dashboard-cooking.php?page=contacts';
    if ($_GET['action'] === 'delete') {
        deleteContact($_GET['id']);
        header("Location: $action_url&status=deleted");
        exit;
    }
    if ($_GET['action'] === 'update_status' && isset($_GET['status'])) {
        updateContactStatus($_GET['id'], $_GET['status']);
        header("Location: $action_url&status=updated");
        exit;
    }
}

$searchTerm = $_GET['search'] ?? '';
$contacts = getAllContacts($searchTerm);
?>

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Manajemen Kontak Masuk</h1>

     <?php if (isset($_GET['status'])): ?>
        <div class="bg-green-100 border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php
            if ($_GET['status'] === 'added') echo 'Kontak berhasil ditambahkan.';
            if ($_GET['status'] === 'updated') echo 'Status kontak berhasil diperbarui.';
            if ($_GET['status'] === 'deleted') echo 'Pesan kontak berhasil dihapus.';
            ?>
        </div>
    <?php endif; ?>

    <div class="mb-4">
        <a href="dashboard-cooking.php?page=add_contact" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            Tambah Kontak Manual
        </a>
    </div>

    <div class="mb-6">
        <form action="dashboard-cooking.php" method="GET">
            <input type="hidden" name="page" value="contacts">
            <div class="flex">
                <input type="text" name="search" class="w-full px-4 py-2 border rounded-l-md" placeholder="Cari berdasarkan nama atau email..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700">Cari</button>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        <?php if (empty($contacts)): ?>
            <div class="text-center py-8 text-gray-500 bg-white rounded-lg shadow-md">
                <p>
                    <?php if (!empty($searchTerm)): ?>
                        Kontak dengan nama atau email "<?php echo htmlspecialchars($searchTerm); ?>" tidak ditemukan.
                    <?php else: ?>
                        Belum ada pesan masuk.
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>
            <?php foreach ($contacts as $contact): ?>
                 <div class="bg-white p-4 rounded-lg shadow-md">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                        <div class="flex items-center mb-4 sm:mb-0">
                           <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center mr-4 flex-shrink-0">
                               <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="flex-grow">
                                <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($contact['name']); ?> <span class="font-normal text-sm text-gray-500"><<?php echo htmlspecialchars($contact['email']); ?>></span></h3>
                                <p class="text-sm text-gray-500">Pada: <?php echo date('d M Y, H:i', strtotime($contact['submittedAt'])); ?></p>
                            </div>
                        </div>
                         <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                            <?php
                                if ($contact['status'] == 'PENDING') echo 'bg-yellow-100 text-yellow-800';
                                elseif ($contact['status'] == 'REPLIED') echo 'bg-green-100 text-green-800';
                                else echo 'bg-gray-100 text-gray-800';
                            ?>
                        ">
                            <?php echo htmlspecialchars($contact['status']); ?>
                        </span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <p class="text-gray-700 mb-4"><?php echo nl2br(htmlspecialchars($contact['message'])); ?></p>
                        <div class="flex justify-end space-x-3 text-sm font-medium">
                            <a href="dashboard-cooking.php?page=contacts&action=update_status&id=<?php echo $contact['id']; ?>&status=REPLIED" class="text-green-600 hover:text-green-800">Tandai Sudah Dibalas</a>
                            <a href="dashboard-cooking.php?page=contacts&action=update_status&id=<?php echo $contact['id']; ?>&status=ARCHIVED" class="text-gray-600 hover:text-gray-800">Arsipkan</a>
                            <a href="dashboard-cooking.php?page=contacts&action=delete&id=<?php echo $contact['id']; ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>