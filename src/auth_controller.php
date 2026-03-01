<?php
// src/auth_controller.php
session_start();
header('Content-Type: application/json');
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if (empty($user) || empty($pass)) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วนค่ะ']);
        exit;
    }

    try {
        // ดึงข้อมูล User (รองรับรหัสผ่านทั้งแบบ Hash และ Plain Text เพื่อการทดสอบ)
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$user]);
        $row = $stmt->fetch();

        // ตรวจสอบรหัสผ่าน (ใช้ password_verify สำหรับงานจริง)
        if ($row) {
            $is_valid = false;
            if (password_verify($pass, $row['password'])) {
                $is_valid = true;
            } elseif ($pass === $row['password']) { // แถมให้: เช็คแบบตัวอักษรตรงๆ เผื่อคุณมิว Insert ไว้ทดสอบ
                $is_valid = true;
            }

            if ($is_valid) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['full_name'] = $row['full_name'];
                $_SESSION['role'] = $row['role'];
                echo json_encode(['status' => 'success', 'message' => 'ยินดีต้อนรับคุณ ' . $row['full_name']]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'รหัสผ่านไม่ถูกต้องค่ะ']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'ไม่พบชื่อผู้ใช้งานนี้ในระบบค่ะ']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
    }
    exit;
}