<?php include 'header.php'; ?>

<div class="max-w-md mx-auto py-12 px-4">
    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">เข้าสู่ระบบ</h1>
            <p class="text-gray-500 mt-2 text-sm">ยินดีต้อนรับกลับมา! กรุณากรอกข้อมูลเพื่อใช้งาน</p>
        </div>

        <form action="login" method="post" class="space-y-5">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">อีเมลผู้ใช้</label>
                <input type="email" name="email" id="email" required
                    placeholder="example@mail.com"
                    value="<?= htmlspecialchars($_SESSION['old_email'] ?? '') ?>"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white" />

                <?php unset($_SESSION['old_email']);
                ?>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">รหัสผ่าน</label>
                <input type="password" name="password" id="password" required placeholder="••••••••"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white" />
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-all shadow-md hover:shadow-lg active:scale-[0.98]">
                    เข้าสู่ระบบ
                </button>
            </div>
        </form>

        <div class="mt-8 text-center border-t pt-6">
            <p class="text-gray-600 text-sm">ยังไม่มีบัญชีใช่ไหม?
                <a href="/sign-up" class="text-blue-600 font-semibold hover:underline">สมัครสมาชิกที่นี่</a>
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>