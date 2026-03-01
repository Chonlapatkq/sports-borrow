<?php
session_start();
session_destroy(); // ทำลาย Session ทั้งหมด
header('Location: index.php'); // พากลับไปหน้า Login
exit;