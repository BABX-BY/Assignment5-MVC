<?php
function insertCourse($course): bool
{
    global $conn;
    // ใช้ INSERT IGNORE เพื่อถ้าลงซ้ำจะไม่ Error แต่จะไม่บันทึกเพิ่ม
    //$sql = "INSERT IGNORE INTO registrations (student_email, course_code) VALUES (?, ?)";

    $check = $conn->prepare("SELECT course_code FROM courses WHERE course_code = ? OR course_name = ?");
    $check->bind_param("ss", $course['code'], $course['name']);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        return false;
    }

    $sql = 'insert into courses (course_name, course_code, instructor) VALUES (?,?,?)';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss',$course['name'], $course['code'], $course['instructor']);
    $stmt->execute();
    
    return $stmt->execute();;
}

function getCourses(): mysqli_result
{
    $conn = getConnection();
    $sql = 'select * from courses';
    $result = $conn->query($sql);
    $conn->close();
    return $result;
}

function getCoursesByKeyword(string $keyword): mysqli_result
{
    $conn = getConnection();
    $sql = 'select * from courses where course_name like ? or course_code like ?';
    $stmt = $conn->prepare($sql);
    $keyword = '%'. $keyword .'%';
    $stmt->bind_param('ss',$keyword, $keyword);
    $res = $stmt->execute();
    $result = $stmt->get_result();
    return $result;
}

function deleteRegistration($email, $course_code): bool
{
    global $conn;
    $sql = 'delete from registrations where student_email like ? and course_code like ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss', $email, $course_code);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}