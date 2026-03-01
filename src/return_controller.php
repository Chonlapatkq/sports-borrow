<?php
// src/return_controller.php
session_start();
require_once 'config/db.php';
header('Content-Type: application/json');

$trans_id = $_POST['trans_id'] ?? null;

if (!$trans_id) {
    echo json_encode(['status' => 'error', 'message' => 'ไม่พบรหัสรายการยืมค่ะ']);
    exit;
}

try {
    $conn->beginTransaction();

    // 1. หาข้อมูลว่ารายการยืมนี้มีอยู่จริงและ "ยังไม่ได้คืน"
    $stmt = $conn->prepare("SELECT equipment_id FROM transactions WHERE id = ? AND status = 'borrowed' FOR UPDATE");
    $stmt->execute([$trans_id]);
    $trans = $stmt->fetch();

    if ($trans) {
        $eq_id = $trans['equipment_id'];

        // 2. อัปเดตสถานะเป็น 'returned'
        $upd_trans = $conn->prepare("UPDATE transactions SET status = 'returned', return_date = NOW() WHERE id = ?");
        $upd_trans->execute([$trans_id]);

        // 3. บวกสต็อกกลับคืนไปในตาราง equipments
        $upd_stock = $conn->prepare("UPDATE equipments SET quantity = quantity + 1 WHERE id = ?");
        $upd_stock->execute([$eq_id]);

        $conn->commit();
        
        // ส่ง equipment_id กลับไปเพื่อให้ JS รู้ว่าต้องไปเพิ่มเลขที่ช่องไหน
        echo json_encode([
            'status' => 'success', 
            'message' => 'คืนอุปกรณ์เรียบร้อยแล้วค่ะ', 
            'equipment_id' => $eq_id 
        ]);
    } else {
        throw new Exception('ไม่พบรายการยืมที่ยังค้างอยู่ หรือรายการนี้ถูกคืนไปแล้วค่ะ');
    }
} catch (Exception $e) {
    if ($conn->inTransaction()) { $conn->rollBack(); }
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}