<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }
require_once 'config/db.php';

$u_id = $_SESSION['user_id'];

// 1. ดึงรายการอุปกรณ์ทั้งหมด (สำหรับยืม)
$stmt = $conn->query("SELECT * FROM equipments");
$equipments = $stmt->fetchAll();

// 2. ดึงรายการที่ User คนนี้ยืมค้างไว้ (สำหรับคืน)
$stmt_borrowed = $conn->prepare("
    SELECT t.id as trans_id, e.name, e.code, t.borrow_date 
    FROM transactions t 
    JOIN equipments e ON t.equipment_id = e.id 
    WHERE t.user_id = ? AND t.status = 'borrowed'
    ORDER BY t.borrow_date DESC
");
$stmt_borrowed->execute([$u_id]);
$my_borrows = $stmt_borrowed->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Sports Dashboard | ยืม-คืนอุปกรณ์</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
        /* ตกแต่ง Pop-up ให้ดูโมเดิร์นเข้ากับ Dark Mode */
        .jconfirm.jconfirm-modern .jconfirm-box {
            background-color: #1e293b !important; /* slate-800 */
            color: white !important;
            border-radius: 1.5rem !important;
            padding: 20px !important;
        }
        .jconfirm.jconfirm-modern .jconfirm-title-c .jconfirm-title {
            color: #22d3ee !important; /* cyan-400 */
            font-weight: 600 !important;
        }
        .jconfirm.jconfirm-modern .jconfirm-content {
            color: #cbd5e1 !important; /* slate-300 */
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-200 min-h-screen pb-20">

    <nav class="bg-slate-900/50 backdrop-blur-md border-b border-slate-800 sticky top-0 z-50 px-6 py-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent">🏅 SPORTS SYSTEM</h1>
            <div class="flex items-center gap-4">
                <span class="text-sm border-r border-slate-700 pr-4">คุณ <b><?php echo htmlspecialchars($_SESSION['full_name']); ?></b></span>
                <a href="logout.php" class="text-sm text-red-400 hover:text-red-300 transition font-medium">ออกจากระบบ</a>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1">
            <h2 class="text-lg font-semibold mb-4 flex items-center gap-2 text-cyan-400">
                📦 ของที่ยืมอยู่ (<span id="borrow-count"><?php echo count($my_borrows); ?></span>)
            </h2>
            <div id="my-borrow-list" class="space-y-3">
                <?php if(empty($my_borrows)): ?>
                    <p class="text-slate-500 text-sm italic empty-msg">ยังไม่มีรายการยืมค่ะ</p>
                <?php endif; ?>
                <?php foreach($my_borrows as $row): ?>
                <div class="bg-slate-900 border border-slate-800 p-4 rounded-xl flex justify-between items-center borrow-item-row shadow-lg" id="row-trans-<?php echo $row['trans_id']; ?>">
                    <div>
                        <p class="font-medium text-white"><?php echo htmlspecialchars($row['name']); ?></p>
                        <p class="text-[10px] text-slate-500 uppercase"><?php echo $row['borrow_date']; ?></p>
                    </div>
                    <button onclick="returnItem(<?php echo $row['trans_id']; ?>, '<?php echo addslashes($row['name']); ?>')" class="text-xs bg-orange-500/10 text-orange-500 border border-orange-500/20 px-3 py-1.5 rounded-lg hover:bg-orange-500 hover:text-white transition-all font-semibold">คืนของ</button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="lg:col-span-2">
            <h2 class="text-lg font-semibold mb-4 text-white">🏟️ คลังอุปกรณ์กีฬา</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach($equipments as $item): ?>
                <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl hover:border-cyan-500/30 transition shadow-xl group">
                    <div class="flex justify-between mb-2">
                        <span class="text-xs font-mono text-slate-500 group-hover:text-cyan-500 transition"><?php echo $item['code']; ?></span>
                        <span class="text-xs bg-slate-800 px-2 py-1 rounded text-slate-400 qty-display" id="qty-<?php echo $item['id']; ?>">คงเหลือ: <?php echo $item['quantity']; ?></span>
                    </div>
                    <h3 class="text-white font-medium mb-4 text-lg"><?php echo htmlspecialchars($item['name']); ?></h3>
                    <button onclick="borrowItem(<?php echo $item['id']; ?>, '<?php echo addslashes($item['name']); ?>')" 
                        id="btn-borrow-<?php echo $item['id']; ?>"
                        <?php echo $item['quantity'] <= 0 ? 'disabled' : ''; ?>
                        class="w-full py-3 rounded-xl font-bold transition-all <?php echo $item['quantity'] > 0 ? 'bg-cyan-600 hover:bg-cyan-500 text-white shadow-lg shadow-cyan-900/20' : 'bg-slate-800 text-slate-600 cursor-not-allowed'; ?>">
                        <?php echo $item['quantity'] > 0 ? 'ยืมอุปกรณ์' : 'หมด'; ?>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
    // ✅ ฟังก์ชันยืมของ พร้อม Pop-up ที่สวยงาม
    function borrowItem(id, name) {
        $.confirm({
            title: 'ยืนยันการยืม 🏅',
            content: 'คุณมิวต้องการยืม <b>' + name + '</b> ใช่ไหมคะ?',
            theme: 'modern',
            type: 'blue',
            animation: 'scale',
            buttons: {
                confirm: {
                    text: 'ยืนยันการยืม',
                    btnClass: 'btn-blue',
                    action: function() {
                        $.post('borrow_controller.php', { equipment_id: id }, function(res) {
                            if(res.status === 'success') {
                                // 1. อัปเดตตัวเลขคงเหลือบนหน้าจอ
                                let qtyLabel = $('#qty-'+id);
                                let currentQty = parseInt(qtyLabel.text().replace(/[^0-9]/g, ''));
                                qtyLabel.text('คงเหลือ: ' + (currentQty - 1));
                                
                                if(currentQty - 1 <= 0) {
                                    $('#btn-borrow-'+id).prop('disabled', true).text('หมด').removeClass('bg-cyan-600').addClass('bg-slate-800 text-slate-600');
                                }

                                // 2. เพิ่มรายการเข้าไปในฝั่ง "ของที่ยืมอยู่"
                                $('.empty-msg').remove();
                                let newRow = `
                                    <div class="bg-slate-900 border border-slate-800 p-4 rounded-xl flex justify-between items-center borrow-item-row shadow-lg" id="row-trans-${res.trans_id}" style="display:none;">
                                        <div>
                                            <p class="font-medium text-white">${name}</p>
                                            <p class="text-[10px] text-slate-500 uppercase">เมื่อสักครู่</p>
                                        </div>
                                        <button onclick="returnItem(${res.trans_id}, '${name}')" class="text-xs bg-orange-500/10 text-orange-500 border border-orange-500/20 px-3 py-1.5 rounded-lg hover:bg-orange-500 hover:text-white transition-all font-semibold">คืนของ</button>
                                    </div>`;
                                $('#my-borrow-list').prepend(newRow);
                                $('#row-trans-' + res.trans_id).slideDown(); // เพิ่ม Animation ตอนโผล่มา
                                $('#borrow-count').text(parseInt($('#borrow-count').text()) + 1);

                                $.alert({ title: 'สำเร็จ!', content: res.message, type: 'green', theme: 'modern' });
                            } else {
                                $.alert({ title: 'ผิดพลาด!', content: res.message, type: 'red', theme: 'modern' });
                            }
                        }, 'json');
                    }
                },
                cancel: { text: 'ยกเลิก', btnClass: 'btn-default' }
            }
        });
    }

    // ✅ ฟังก์ชันคืนของ พร้อม Pop-up ที่สวยงาม
    function returnItem(trans_id, name) {
        $.confirm({
            title: 'คืนอุปกรณ์ 📦',
            content: 'คุณมิวใช้งาน <b>' + name + '</b> เสร็จเรียบร้อยแล้วใช่ไหมคะ?',
            theme: 'modern',
            type: 'orange',
            animation: 'zoom',
            buttons: {
                confirm: {
                    text: 'ใช่, คืนอุปกรณ์',
                    btnClass: 'btn-orange',
                    action: function() {
                        $.post('return_controller.php', { trans_id: trans_id }, function(res) {
                            if(res.status === 'success') {
                                // 1. ลบแถวออกจากหน้าจอพร้อม Animation
                                $('#row-trans-' + trans_id).fadeOut(400, function() { 
                                    $(this).remove(); 
                                    let newCount = parseInt($('#borrow-count').text()) - 1;
                                    $('#borrow-count').text(newCount);
                                    if(newCount === 0) {
                                        $('#my-borrow-list').html('<p class="text-slate-500 text-sm italic empty-msg">ยังไม่มีรายการยืมค่ะ</p>');
                                    }
                                });

                                // 2. อัปเดตจำนวนสต็อกในคลัง
                                let qtyLabel = $('#qty-' + res.equipment_id);
                                let currentQty = parseInt(qtyLabel.text().replace(/[^0-9]/g, ''));
                                qtyLabel.text('คงเหลือ: ' + (currentQty + 1));
                                
                                // เปิดปุ่มยืมคืนมาถ้าของเคยหมด
                                $('#btn-borrow-'+res.equipment_id).prop('disabled', false).text('ยืมอุปกรณ์').addClass('bg-cyan-600').removeClass('bg-slate-800 text-slate-600');

                                $.alert({ title: 'สำเร็จ!', content: res.message, type: 'green', theme: 'modern' });
                            }
                        }, 'json');
                    }
                },
                cancel: { text: 'ยังไม่คืน', btnClass: 'btn-default' }
            }
        });
    }
    </script>
</body>
</html>