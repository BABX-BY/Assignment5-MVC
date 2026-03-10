<?php include 'header.php'; ?>

<div class="max-w-lg mx-auto mt-8 mb-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">เปลี่ยนรหัสผ่าน</h1>

    <div class="bg-white shadow-md rounded-lg p-6 md:p-8 border border-gray-100">
        
        <?php
        if (isset($data['result'])) {
            $row = $data['result']->fetch_object();
        ?>
            <div class="text-center mb-6 pb-4 border-b border-gray-100">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-blue-100 text-blue-600 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h2 class="text-lg font-semibold text-gray-800">
                    <?= htmlspecialchars($row->first_name) ?> <?= htmlspecialchars($row->last_name) ?>
                </h2>
                <p class="text-sm text-gray-500">รหัสนักศึกษา: <?= htmlspecialchars($row->student_id) ?></p>
            </div>

            <form action="students-chgpwd?id=<?= htmlspecialchars($row->student_id) ?>" method="post" class="space-y-5">
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">รหัสผ่านใหม่ (New Password)</label>
                    <input type="password" name="password" id="password" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-gray-700">
                </div>

                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">ยืนยันรหัสผ่าน (Confirm Password)</label>
                    <input type="password" name="confirm_password" id="confirm_password" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-gray-700">
                </div>

                <div class="pt-4 flex flex-col sm:flex-row gap-3">
                    <button type="submit" 
                            class="w-full sm:w-auto flex-1 bg-blue-600 text-white font-medium py-2.5 px-4 rounded-md hover:bg-blue-700 transition-colors shadow-sm focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        บันทึกรหัสผ่านใหม่
                    </button>
                    <a href="/profile" 
                       class="w-full sm:w-auto flex-1 text-center bg-gray-100 text-gray-700 font-medium py-2.5 px-4 rounded-md hover:bg-gray-200 transition-colors border border-gray-200">
                        ยกเลิก
                    </a>
                </div>

            </form>
        <?php
        } else {
        ?>
            <div class="text-center py-8">
                <p class="text-gray-500 text-lg">ไม่พบข้อมูลผู้ใช้งาน</p>
                <a href="/profile" class="mt-4 inline-block text-blue-600 hover:underline">กลับไปหน้าหลัก</a>
            </div>
        <?php
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>