<?php

$result = [];
$keyword = $_GET['keyword'] ?? '';
if ($keyword == '') {    
    // ดึงข้อมูลวิชาทั้งหมด
    $result = getCourses();
}else {
    // ค้นหาข้อมูลวิชาตามคำค้นหา
    $result = getCoursesByKeyword($keyword);

}
renderView('course', ['title' => 'Course', 'result' => $result]);