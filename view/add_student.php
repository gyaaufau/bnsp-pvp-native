<?php
require_once __DIR__ . '/../controller/db_connection.php';
require_once __DIR__ . '/../controller/get_options.php';
require_once __DIR__ . '/../controller/activities_crud.php';
require_once __DIR__ . '/../controller/students_crud.php';

$activities = getAllActivities(); 
$allStudents = getAllStudents();
?>

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Daftarkan Siswa ke Aktivitas</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="dashboard-cooking.php?page=create_student" method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <select name="studentId" class="md:col-span-2 mt-1 block w-full rounded-md border-gray-300" required>
                    <option value="">Pilih Siswa</option>
                    <?php foreach ($allStudents as $student): ?>
                        <option value="<?php echo $student['id']; ?>"><?php echo htmlspecialchars($student['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="activityId" class="md:col-span-2 mt-1 block w-full rounded-md border-gray-300" required>
                    <option value="">Pilih Aktivitas</option>
                    <?php foreach ($activities as $activity): ?>
                        <option value="<?php echo $activity['id']; ?>"><?php echo htmlspecialchars($activity['title']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mt-6">
                <button type="submit" name="enroll_student" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Daftarkan Siswa</button>
            </div>
        </form>
    </div>
</div>