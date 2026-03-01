<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Kanit', sans-serif; } </style>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <div class="absolute w-96 h-96 bg-cyan-500/10 rounded-full blur-[100px] -top-20 -left-20"></div>
    <div class="absolute w-96 h-96 bg-blue-600/10 rounded-full blur-[100px] -bottom-20 -right-20"></div>

    <div class="max-w-md w-full bg-slate-900/40 backdrop-blur-xl rounded-3xl shadow-2xl p-10 border border-slate-800">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-cyan-500/10 rounded-2xl mb-4 border border-cyan-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white tracking-tight">เข้าสู่ระบบ</h1>
            <p class="text-slate-500 mt-2 font-light">กรุณาใช้บัญชีนักศึกษาเพื่อเข้าใช้งาน</p>
        </div>

        <form id="loginForm" class="space-y-6">
            <div>
                <label class="block text-slate-400 text-xs font-semibold uppercase tracking-widest mb-2 ml-1" for="username">Username</label>
                <input type="text" id="username" class="w-full px-5 py-4 rounded-xl bg-slate-950 border border-slate-800 text-white focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all outline-none" placeholder="รหัสนักศึกษา" required>
            </div>
            <div>
                <label class="block text-slate-400 text-xs font-semibold uppercase tracking-widest mb-2 ml-1" for="password">Password</label>
                <input type="password" id="password" class="w-full px-5 py-4 rounded-xl bg-slate-950 border border-slate-800 text-white focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all outline-none" placeholder="••••••••" required>
            </div>
            <button type="submit" id="btnSubmit" class="w-full bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-bold py-4 px-4 rounded-xl shadow-lg shadow-cyan-900/20 transition-all active:scale-[0.98] flex justify-center items-center">
                <span>LOGIN</span>
            </button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault(); 
                let btn = $('#btnSubmit');
                
                // เริ่ม Animation การโหลด
                btn.html('<svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> ตรวจสอบ...')
                   .prop('disabled', true).addClass('opacity-70 cursor-not-allowed');

                $.ajax({
                    url: 'auth_controller.php',
                    type: 'POST',
                    data: {
                        username: $('#username').val(),
                        password: $('#password').val()
                    },
                    dataType: 'json',
                    success: function(res) {
                        btn.html('LOGIN').prop('disabled', false).removeClass('opacity-70 cursor-not-allowed');
                        
                        if(res.status === 'success') {
                            $.confirm({
                                title: '🎉 สำเร็จ!',
                                content: res.message,
                                type: 'green',
                                theme: 'modern',
                                buttons: {
                                    ok: {
                                        text: 'ไปที่ Dashboard',
                                        btnClass: 'btn-green',
                                        action: function() { window.location.href = 'dashboard.php'; }
                                    }
                                }
                            });
                        } else {
                            $.confirm({
                                title: '🚨 เข้าสู่ระบบไม่สำเร็จ',
                                content: res.message,
                                type: 'red',
                                theme: 'modern',
                                buttons: { tryAgain: { text: 'ลองอีกครั้ง', btnClass: 'btn-red' } }
                            });
                        }
                    },
                    error: function() {
                        btn.html('LOGIN').prop('disabled', false).removeClass('opacity-70 cursor-not-allowed');
                        $.alert({ title: 'ผิดพลาด!', content: 'ไม่สามารถติดต่อเซิร์ฟเวอร์ได้ค่ะ', type: 'red' });
                    }
                });
            });
        });
    </script>
</body>
</html>