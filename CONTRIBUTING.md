# 🤝 Development Standards

เพื่อให้โค้ดของเราสะอาดและบำรุงรักษาง่าย ขอให้ปฏิบัติตามกฎดังนี้ค่ะ:

## 🏷 Naming Conventions
- **Variables:** ใช้ `camelCase` (เช่น `$userData`, `$isAvailable`)
- **Functions:** ใช้ `snake_case` (เช่น `get_user_by_id()`)
- **Database Fields:** ใช้ `snake_case` ทั้งหมด
- **CSS Classes:** ใช้ Tailwind Standard Classes เท่านั้น

## 🧪 Coding Standards
- ทุก Query ต้องใช้ **PDO Prepared Statements** เท่านั้น ห้ามใส่ตัวแปรลงใน SQL ตรงๆ
- Response จาก Controller ต้องส่งกลับเป็น **JSON Format** เสมอ
- ใช้ `try-catch` ในการจัดการ Database Error

## 🌿 Git Commit Messages
รูปแบบ: `[Type]: Short description`
- `feat`: เพิ่มฟีเจอร์ใหม่
- `fix`: แก้ไขบั๊ก
- `docs`: แก้ไขเอกสาร
- `refactor`: แก้ไขโค้ดให้สะอาดขึ้นโดยไม่มีผลต่อ Logic