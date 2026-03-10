<?php include 'header.php'; ?>

<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center"><?= $data['title'] ?></h1>

    <div class="bg-white shadow-md rounded-lg p-6 mb-8 border border-gray-100">
        <h2 class="text-xl font-semibold text-gray-700 mb-4 border-b pb-2">ข้อมูลนักศึกษา</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-600">
            <p><span class="font-medium text-gray-800">ชื่อ:</span> <?= htmlspecialchars($data['result']['first_name'] ?? 'ไม่พบข้อมูล') ?></p>
            <p><span class="font-medium text-gray-800">นามสกุล:</span> <?= htmlspecialchars($data['result']['last_name'] ?? 'ไม่พบข้อมูล') ?></p>
            <p><span class="font-medium text-gray-800">วันเกิด:</span> <?= htmlspecialchars($data['result']['date_of_birth'] ?? 'ไม่พบข้อมูล') ?></p>
            <p><span class="font-medium text-gray-800">เบอร์โทร:</span> <?= htmlspecialchars($data['result']['phone_number'] ?? 'ไม่พบข้อมูล') ?></p>
        </div>
        <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col sm:flex-row gap-4 justify-start">
            <a href="/students-chgpwd?id=<?= $data['result']['student_id'] ?? '' ?>" class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-200 transition-colors">
                เปลี่ยนรหัสผ่าน
            </a>
            <a href="/students-edit?id=<?= $data['result']['student_id'] ?? '' ?>" class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-300 transition-colors">
                แก้ไขข้อมูลส่วนตัว
            </a>
        </div>

    </div>

    <div class="bg-white shadow-md rounded-lg p-6 border border-gray-100">
        <h2 class="text-xl font-semibold text-gray-700 mb-4 border-b pb-2">วิชาที่ลงทะเบียนเรียน</h2>

        <?php if ($data['courses']->num_rows > 0) { ?>
            <div class="space-y-3">
                <?php while ($row = $data['courses']->fetch_object()) { ?>
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-4 bg-gray-50 rounded-lg border border-gray-100 hover:bg-blue-50 transition-colors">
                        <div class="mb-3 sm:mb-0">
                            <p class="font-medium text-gray-800 text-lg">
                                <span class="text-blue-600">
                                    (<?= htmlspecialchars($row->course_code) ?>)
                                </span>
                                <?= htmlspecialchars($row->course_name) ?>
                            </p>
                            <p class="text-sm text-gray-500 mt-1">อาจารย์ <?= htmlspecialchars($row->instructor) ?></p>
                        </div>

                        <form action="course-delete" method="post" class="w-full sm:w-auto" 
                        onsubmit="return confirmDelete(event, this)">
                            <input type="hidden" name="course_code" value="<?= htmlspecialchars($row->course_code) ?>">
                            <input type="hidden" name="course_name" value="<?= htmlspecialchars($row->course_name) ?>">

                            <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-white text-red-600 text-sm font-medium border border-red-200 rounded-md hover:bg-red-50 hover:text-red-700 transition-colors shadow-sm flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                ถอนวิชา
                            </button>
                        </form>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="text-center py-8 bg-gray-50 rounded-lg border border-gray-100">
                <p class="text-gray-500">ยังไม่มีข้อมูลวิชาที่ลงทะเบียนเรียน</p>
            </div>
        <?php } ?>
    </div>
</div>

<?php include 'footer.php'; ?>