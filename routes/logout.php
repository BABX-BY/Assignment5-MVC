<?php
session_start();

// ล้างค่าตัวแปร Session ทั้งหมด
session_unset();

// เด้งกลับไปที่หน้าแรกสุด (หน้าดูกิจกรรม)
header('Location: /');
exit();
?>