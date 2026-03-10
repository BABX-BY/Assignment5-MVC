<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = [
        'name' => $_POST['name'] ?? '',
        'code' => $_POST['code'] ?? '',
        'instructor' => $_POST['instructor'] ?? '',
    ];
    if (insertCourse($course)) {
        $_SESSION['alert'] = [
            'icon' => 'success',
            'title' => 'สำเร็จ!',
            'text' => 'เพิ่มคอร์ส ' . $course['code'] . ' ' . $course['name'] . ' ' . $course['instructor'] . ' เรียบร้อยแล้ว'
        ];
        header('Location: /profile');
        exit;
    } else {
        $_SESSION['alert'] = [
            'icon' => 'warning',
            'title' => 'เดี๋ยวก่อน!',
            'text' => 'เพิ่มข้อมูลคอร์สไม่สำเร็จ หากมีคอร์สนี้อยู่แล้ว'
        ];
        header('Location: /courses-new');
        exit;
    }
} else {
    renderView('courses-new');
}