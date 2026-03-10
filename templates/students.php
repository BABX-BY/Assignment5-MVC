<?php include 'header.php'; ?>

<div class="max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($data['title'] ?? 'ข้อมูลนักเรียนทั้งหมด') ?></h1>
            <p class="text-sm text-gray-500 mt-1">จัดการข้อมูล ค้นหา และแก้ไขรหัสผ่านของนักเรียน</p>
        </div>
        
        <form action="students" method="get" class="w-full md:w-80 relative">
            <input type="text" name="keyword" placeholder="ค้นหาชื่อ หรือ นามสกุล..." 
                   class="w-full pl-4 pr-10 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-shadow shadow-sm"
                   value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>" />
            <button type="submit" class="absolute right-0 top-0 h-full px-3 text-gray-400 hover:text-purple-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                        <th class="px-6 py-4 font-semibold">รหัส นศ.</th>
                        <th class="px-6 py-4 font-semibold">ชื่อ</th>
                        <th class="px-6 py-4 font-semibold">นามสกุล</th>
                        <th class="px-6 py-4 font-semibold">เบอร์โทรศัพท์</th>
                        <th class="px-6 py-4 font-semibold">อีเมล</th>
                        <th class="px-6 py-4 font-semibold text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (isset($data['result']) && $data['result'] != [] && $data['result']->num_rows > 0) { ?>
                        <?php while ($row = $data['result']->fetch_object()) { ?>
                            <tr class="hover:bg-purple-50/50 transition-colors group">
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800"><?= htmlspecialchars((string)$row->student_id) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= htmlspecialchars($row->first_name) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= htmlspecialchars($row->last_name) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= htmlspecialchars($row->phone_number) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= htmlspecialchars($row->email) ?></td>
                                <td class="px-6 py-4 text-sm text-center">
                                    <div class="flex justify-center items-center gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                                        <a href="/students-chgpwd?id=<?= htmlspecialchars((string)$row->student_id) ?>" 
                                           class="text-purple-600 hover:text-purple-800 hover:bg-purple-100 px-3 py-1.5 rounded-md font-medium transition-colors">
                                            เปลี่ยนรหัส
                                        </a>
                                        <span class="text-gray-300">|</span>
                                        <a href="/students-delete?id=<?= htmlspecialchars((string)$row->student_id) ?>" 
                                           onclick="return confirm('ยืนยันการลบข้อมูลของ <?= htmlspecialchars($row->first_name) ?> ?');" 
                                           class="text-red-600 hover:text-red-800 hover:bg-red-50 px-3 py-1.5 rounded-md font-medium transition-colors">
                                            ลบ
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <p>ไม่พบข้อมูลนักเรียน</p>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>