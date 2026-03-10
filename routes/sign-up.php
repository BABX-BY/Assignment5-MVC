<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = [
        'first_name' => $_POST['first_name'] ?? '',
        'last_name' => $_POST['last_name'] ?? '',
        'birth_date' => $_POST['date_of_birth'] ?? '',
        'phone_number' => $_POST['phone_number'] ?? '',
        'image' => $_POST['image'] ?? '',
        'email' => $_POST['email'] ?? '',
        'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
    ];
    if (insertUser($user)) {
        alertAndRedirect('สมัครสมาชิกสำเร็จ', '/login');
    } else {
        echo "Error inserting user.";
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    renderView('sign-up', ['title' => 'สมัครสมาชิก']);
} else {
    renderView('sign-up', ['title' => 'สมัครสมาชิก']);
}

function insertUser($user)
{
    global $conn;
    $sql = "INSERT INTO students (first_name, last_name, date_of_birth, phone_number, email, password) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssss",
        $user['first_name'],
        $user['last_name'],
        $user['birth_date'],
        $user['phone_number'],
        $user['email'],
        $user['password']
    );
    return $stmt->execute();
}

function alertAndRedirect($message, $url)
{
    echo "<script type='text/javascript'>alert('$message'); window.location.href='$url';</script>";
    exit;
}
