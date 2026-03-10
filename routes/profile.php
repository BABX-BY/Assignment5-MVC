<?php

if (!isset($_SESSION['user_email'])) {
    header('Location: /login');
    exit;
}
$email = $_SESSION['user_email'] ?? '';
//ดึงข้อมูลมาก่อน
$student_info = getStudentByEmail($email);
$my_courses = getMyCourses($email); // ดึงรายวิชา
renderView('profile', [
    'title' => 'ข้อมูลส่วนตัว',
    'result' => $student_info,
    'courses' => $my_courses // ✅ ส่งไปหน้า View
]);
