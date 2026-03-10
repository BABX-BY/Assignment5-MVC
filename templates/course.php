<?php include 'header.php'; ?>

<div class="max-w-7xl mx-auto">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($data['title'] ?? 'รายวิชาทั้งหมด') ?></h1>
            <p class="text-sm text-gray-500 mt-1">ค้นหาและลงทะเบียนรายวิชาที่คุณต้องการ</p>
        </div>
        
        <form action="course" method="get" class="w-full md:w-80 relative">
            <input type="text" name="keyword" placeholder="ค้นหารายวิชา..." 
                   class="w-full pl-4 pr-10 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-shadow shadow-sm"
                   value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>" />
            <button type="submit" class="absolute right-0 top-0 h-full px-3 text-gray-400 hover:text-blue-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <?php if (isset($data['result']) && $data['result']->num_rows > 0) {
            while ($row = $data['result']->fetch_object()) { ?>
                
            <div class="bg-white rounded-xl border border-gray-100 p-5 flex flex-col h-full hover:shadow-lg hover:border-blue-200 transition-all duration-300 group">
                
                <div class="flex-grow">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-sm font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-md">
                            <?= htmlspecialchars($row->course_code) ?>
                        </span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-700 transition-colors line-clamp-2">
                        <?= htmlspecialchars($row->course_name) ?>
                    </h2>
                    <p class="text-gray-500 text-sm mt-2 flex items-center gap-2 mb-6">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        อ. <?= htmlspecialchars($row->instructor) ?>
                    </p>
                </div>

                <div class="mt-auto pt-4 border-t border-gray-50">
                    <form action="courses-reg" method="post" onsubmit="return confirmReg(event, this, '<?= htmlspecialchars($row->course_code) ?>');" class="w-full">
                        <input type="hidden" name="course_code" value="<?= htmlspecialchars($row->course_code) ?>">
                        <button type="submit" class="w-full px-4 py-2.5 bg-blue-50 text-blue-600 text-sm font-semibold rounded-lg hover:bg-blue-600 hover:text-white transition-colors duration-200 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            ลงทะเบียนเรียน
                        </button>
                    </form>
                </div>

            </div>

        <?php } 
        } else { ?>
            <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-16 bg-white rounded-xl border border-dashed border-gray-300">
                <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <p class="mt-4 text-gray-500 text-base">ไม่พบข้อมูลรายวิชา</p>
            </div>
        <?php } ?>
    </div>
</div>

<?php include 'footer.php'; ?>