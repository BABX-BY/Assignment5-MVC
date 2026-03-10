<?php
// router/login.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (checkLogin($email, $password)) {
        $_SESSION['timestamp'] = time();
        $_SESSION['user_email'] = $email;

        $student_info = getStudentByEmail($email);
        if ($student_info) {
            
            $_SESSION['user_role'] = $student_info['first_name'];
        }

        // ล็อกอินสำเร็จ -> ไปหน้า Profile
        header('Location: /profile');
        exit;
    } else {
        $_SESSION['old_email'] = $email;

        $_SESSION['alert'] = [
            'icon' => 'error',
            'title' => 'เข้าสู่ระบบไม่สำเร็จ',
            'text' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง'
        ];

        header('Location: /login');
        exit;
    }
} else {
    renderView('login');
}
