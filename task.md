# 📝 Project Roadmap & Tasks

## Phase 1: Infrastructure & Authentication (Current)
- [ ] Setup Docker Compose (PHP + MySQL + PhpMyAdmin)
- [ ] Database Connection Class (PDO Singleton)
- [ ] UI Login Page (Tailwind CSS)
- [ ] AJAX Login Logic with `password_verify`
- [ ] Implementation of jQuery Confirm for login status

## Phase 2: Core Management (CRUD)
- [ ] Middleware สำหรับตรวจสอบ Session/Role
- [ ] ระบบจัดการอุปกรณ์ (เพิ่ม/ลบ/แก้ไข/เรียกดู) ผ่าน AJAX
- [ ] ระบบค้นหาอุปกรณ์แบบ Live Search

## Phase 3: Borrowing Logic
- [ ] ฟังก์ชันการกด "ยืม" และตัด Stock อัตโนมัติ
- [ ] หน้าประวัติการยืม-คืนส่วนตัว
- [ ] ระบบยืนยันการคืนสำหรับ Admin

## Phase 4: Final Polish
- [ ] ทำ Data Validation ทั้งฝั่ง Client และ Server
- [ ] จัดการ Error Handling ด้วย Try-Catch
- [ ] ทำความสะอาดโค้ด (Refactoring)