<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบลงทะเบียนรายวิชา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kanit', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <div class="flex-shrink-0 flex items-center">
                    <a href="/home" class="text-xl font-bold text-blue-600 hover:text-blue-800 transition-colors">
                        📚 ระบบลงทะเบียนเรียน
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-1">
                    <a href="/home" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">หน้าหลัก</a>

                    <?php if (isset($_SESSION['user_email'])): ?>
                        <a href="/profile" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">ข้อมูลส่วนตัว</a>
                        <a href="/course" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">รายวิชา</a>


                        <div class="border-l border-gray-300 h-5 mx-2"></div>

                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Admin'): ?>
                            <a href="/students" class="text-purple-600 hover:text-purple-800 px-3 py-2 rounded-md text-sm font-medium transition-colors">นักเรียนทั้งหมด</a>
                        <?php endif; ?>

                        <a href="/courses-new" class="text-purple-600 hover:text-purple-800 px-3 py-2 rounded-md text-sm font-medium transition-colors">เพิ่มวิชาใหม่</a>


                        <div class="border-l border-gray-300 h-5 mx-2"></div>
                        <a href="/logout" class="text-red-500 hover:text-red-700 hover:bg-red-50 px-3 py-2 rounded-md text-sm font-medium transition-colors">ออกจากระบบ</a>

                    <?php else: ?>
                        <div class="border-l border-gray-300 h-5 mx-2"></div>
                        <a href="/login" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">เข้าสู่ระบบ</a>
                        <a href="/sign-up" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors shadow-sm">สมัครสมาชิก</a>
                    <?php endif; ?>
                </div>

                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-gray-500 hover:text-blue-600 focus:outline-none p-2 rounded-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-gray-50 border-t border-gray-200">
            <div class="px-4 pt-2 pb-4 space-y-1">
                <a href="/home" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">หน้าหลัก</a>

                <?php if (isset($_SESSION['user_email'])): ?>
                    <a href="/profile" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">ข้อมูลส่วนตัว</a>
                    <a href="/course" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">รายวิชา</a>

                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Admin'): ?>
                        <a href="/students" class="block px-3 py-2 rounded-md text-base font-medium text-purple-600 hover:bg-purple-50">นักเรียนทั้งหมด</a>
                    <?php endif; ?>
                    <a href="/courses-new" class="block px-3 py-2 rounded-md text-base font-medium text-purple-600 hover:bg-purple-50">เพิ่มวิชาใหม่</a>


                    <a href="/logout" class="block px-3 py-2 rounded-md text-base font-medium text-red-500 hover:bg-red-50">ออกจากระบบ</a>

                <?php else: ?>
                    <a href="/login" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">เข้าสู่ระบบ</a>
                    <a href="/sign-up" class="block px-3 py-2 rounded-md text-base font-medium text-blue-600 hover:bg-blue-50">สมัครสมาชิก</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full overflow-x-hidden">