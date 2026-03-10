<?php

declare(strict_types=1);

if (!isset($_SESSION['user_email'])) {
    header('Location: /profile');
    exit;
} 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_code = $_POST['course_code'];
    $email = $_SESSION['user_email'] ?? '';

    $res = deleteRegistration($email,$course_code);
    if ($res > 0) {
        header('Location: /profile');
    } else {
        renderView('400', ['message' => 'Something went wrong! on delete registration']);
    }
    
}else {
    header('Location: /profile');
}