<?php include 'header.php'; ?>

<div class="mx-auto py-8 w-full max-w-3xl px-4">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 ">
        
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">➕ เพิ่มข้อมูลวิชาใหม่</h1>
            <p class="text-sm text-gray-500 mt-2">สำหรับผู้ดูแลระบบในการเพิ่มรายวิชาเข้าสู่ระบบ</p>
        </div>

        <?php if (!empty($data['message'])): ?>
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm text-center font-medium">
                <?= htmlspecialchars($data['message']) ?>
            </div>
        <?php endif; ?>

        <form action="courses-new" method="post" onsubmit="return confirmSubmission()" class="space-y-5">
            
            <div>
                <label for="code" class="block text-sm font-medium text-gray-700 mb-1">รหัสวิชา (Course Code)</label>
                <input type="text" name="code" id="code" required placeholder="เช่น CS101"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-shadow text-gray-800 bg-gray-50 focus:bg-white" />
            </div>
            
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">ชื่อวิชา (Course Name)</label>
                <input type="text" name="name" id="name" required placeholder="เช่น Introduction to Programming"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-shadow text-gray-800 bg-gray-50 focus:bg-white" />
            </div>

            <div>
                <label for="instructor" class="block text-sm font-medium text-gray-700 mb-1">อาจารย์ผู้สอน (Instructor)</label>
                <input type="text" name="instructor" id="instructor" required placeholder="เช่น ผศ.ดร. ใจดี"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-shadow text-gray-800 bg-gray-50 focus:bg-white" />
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-lg transition-colors shadow-sm flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    บันทึกข้อมูลรายวิชา
                </button>
            </div>
            
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    function confirmSubmission() {
        return confirm("ต้องการเพิ่มข้อมูลรายวิชาใหม่นี้ จริงหรือไม่ ?");
    }
</script>