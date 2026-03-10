<?php

//ฟังก์ชันลงทะเบียนเรียน
function registerCourse($email, $course_code)
{
    global $conn;
    // ใช้ INSERT IGNORE เพื่อถ้าลงซ้ำจะไม่ Error แต่จะไม่บันทึกเพิ่ม
    //$sql = "INSERT IGNORE INTO registrations (student_email, course_code) VALUES (?, ?)";

    $check = $conn->prepare("select * from registrations WHERE student_email like ? AND course_code like ?");
    $check->bind_param("ss", $email, $course_code);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        return false; // มีซ้ำนะอิอิ
        //ค่อยเพิ่มการตีerror ว่าลงซ้ำได้ในอนาคต
    }

    $sql = "insert into registrations (student_email, course_code) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $course_code);
    return $stmt->execute();
}

// ฟังก์ชันดึงรายวิชาที่ลงทะเบียนแล้ว (Join กับตาราง courses เพื่อเอาชื่อวิชา)
function getMyCourses($email)
{
    global $conn;
    $sql = "select r.*, c.course_name, c.instructor 
            from registrations r 
            join courses c ON r.course_code = c.course_code 
            where r.student_email like ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    return $stmt->get_result();
}
