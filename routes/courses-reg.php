<?php

if (!isset($_SESSION['user_email'])) {
    header('Location: /login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_SESSION['user_email'];
    $code = $_POST['course_code'];

    if (registerCourse($email, $code)) {
        // กรณีสำเร็จ: ฝากข้อความสีเขียว (success) แล้วเด้งไปหน้า profile
        $_SESSION['alert'] = [
            'icon' => 'success',
            'title' => 'สำเร็จ!',
            'text' => 'ลงทะเบียนวิชา ' . $code . ' เรียบร้อยแล้ว'
        ];
        header('Location: /profile');
        exit;
        
    } else {
        // กรณีไม่สำเร็จ: ฝากข้อความสีเหลือง (warning) แล้วเด้งกลับไปหน้า course
        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'เดี๋ยวก่อน!',
            'text' => 'ลงทะเบียนไม่สำเร็จ คุณลงทะเบียนวิชานี้ไปแล้ว'
        ];
        header('Location: /course');
        exit;
    }
} else {
    header('Location: /course');
    exit;
}