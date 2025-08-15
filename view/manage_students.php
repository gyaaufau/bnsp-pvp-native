<?php
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    exit('File ini tidak untuk diakses langsung.');
}
require_once __DIR__ . '/../controller/db_connection.php';
require_once __DIR__ . '/../controller/students_crud.php';

$searchTerm = $_GET['search'] ?? '';
$activities_with_students = getActivitiesWithEnrolledStudents($searchTerm);
?>

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Manajemen Siswa Terdaftar</h1>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'enrolled'): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Sukses!</strong>
            <span> Siswa berhasil didaftarkan.</span>
        </div>
    <?php endif; ?>

    <div class="mb-4">
        <a href="dashboard-cooking.php?page=add_student" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            Daftarkan Siswa ke Aktivitas
        </a>
    </div>

    <div class="mb-6">
        <form action="dashboard-cooking.php" method="GET">
            <input type="hidden" name="page" value="students">
            <div class="flex">
                <input type="text" name="search" class="w-full px-4 py-2 border rounded-l-md" placeholder="Cari siswa berdasarkan nama atau email..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700">Cari</button>
            </div>
        </form>
    </div>

    <div class="space-y-6">
        <?php if (empty($activities_with_students)): ?>
            <div class="text-center py-8 text-gray-500 bg-white rounded-lg shadow-md">
                <p>
                    <?php if (!empty($searchTerm)): ?>
                        Siswa dengan nama atau email "<?php echo htmlspecialchars($searchTerm); ?>" tidak ditemukan.
                    <?php else: ?>
                        Belum ada siswa yang mendaftar di aktivitas manapun.
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>
            <?php foreach ($activities_with_students as $activity): ?>
                <div class="bg-white rounded-lg shadow-md">
                    <div class="p-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold"><?php echo htmlspecialchars($activity['title']); ?></h2>
                        <p class="text-sm text-gray-500">Jadwal: <?php echo date('d M Y, H:i', strtotime($activity['schedule'])); ?></p>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold mb-2">Siswa Terdaftar (<?php echo count($activity['students']); ?>):</h3>
                        <ul class="space-y-2">
                            <?php foreach ($activity['students'] as $student): ?>
                                <li class="p-2 border rounded-md flex justify-between items-center">
                                    <div>
                                        <p class="font-medium"><?php echo htmlspecialchars($student['name']); ?></p>
                                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars($student['email']); ?></p>
                                    </div>
                                    <span class="text-xs text-gray-500">
                                        Mendaftar pada: <?php echo date('d M Y', strtotime($student['enrolledAt'])); ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>