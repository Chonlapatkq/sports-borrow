<?php
session_start();
require_once 'config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { die(json_encode(['status'=>'error'])); }

$eq_id = $_POST['equipment_id'];
$u_id = $_SESSION['user_id'];

try {
    $conn->beginTransaction();
    $upd = $conn->prepare("UPDATE equipments SET quantity = quantity - 1 WHERE id = ? AND quantity > 0");
    $upd->execute([$eq_id]);

    if($upd->rowCount() > 0) {
        $ins = $conn->prepare("INSERT INTO transactions (user_id, equipment_id, status) VALUES (?, ?, 'borrowed')");
        $ins->execute([$u_id, $eq_id]);
        $new_id = $conn->lastInsertId(); // เก็บ ID ที่เพิ่ง insert
        
        $conn->commit();
        echo json_encode(['status' => 'success', 'message' => 'ยืมสำเร็จ!', 'trans_id' => $new_id]);
    } else {
        throw new Exception('หมดสต็อก');
    }
} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}