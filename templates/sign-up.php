<?php include 'header.php'; ?>

<div class="max-w-2xl mx-auto py-10 px-4">
    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800"><?= $data['title'] ?></h1>
            <p class="text-gray-500 mt-2 text-sm">กรุณากรอกข้อมูลส่วนตัวเพื่อสร้างบัญชีใหม่</p>
        </div>

        <form action="/sign-up" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-1">
                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">ชื่อ</label>
                <input type="text" id="first_name" name="first_name" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none bg-gray-50">
            </div>

            <div class="md:col-span-1">
                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">นามสกุล</label>
                <input type="text" id="last_name" name="last_name" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none bg-gray-50">
            </div>

            <div class="md:col-span-1">
                <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1">วันเกิด</label>
                <input type="date" id="date_of_birth" name="date_of_birth" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none bg-gray-50 text-gray-600">
            </div>

            <div class="md:col-span-1">
                <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">เบอร์โทรศัพท์</label>
                <input type="text" id="phone_number" name="phone_number" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none bg-gray-50">
            </div>

            <div class="md:col-span-2 border-t pt-4 mt-2">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">อีเมล (ใช้สำหรับเข้าสู่ระบบ)</label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none bg-gray-50">
            </div>

            <div class="md:col-span-2">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">กำหนดรหัสผ่าน</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none bg-gray-50">
            </div>

            <div class="md:col-span-2 pt-4">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-md hover:shadow-lg active:scale-[0.98]">
                    สร้างบัญชีสมาชิก
                </button>
            </div>
        </form>

        <p class="text-center text-gray-600 text-sm mt-8 border-t pt-6">
            มีบัญชีอยู่แล้ว? <a href="/login" class="text-blue-600 font-semibold hover:underline">เข้าสู่ระบบ</a>
        </p>
    </div>
</div>

<?php include 'footer.php'; ?>