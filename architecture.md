### 2. `architecture.md`


#### 🛠 Technology Stack
- **Backend:** PHP 8.x (PDO)
- **Database:** MySQL 8.0
- **Frontend:** Tailwind CSS, jQuery, AJAX
- **Library:** jQuery Confirm (Internal Alerts)

#### 📁 Directory Structure
```text
/src
  /assets
    /css
    /js (main.js, auth.js, inventory.js)
  /config
    - database.php (PDO Connection)
  /controllers (AJAX Handlers)
    - auth_controller.php
    - item_controller.php
  /views
    /layouts (header, footer)
    - login.php
    - dashboard.php
  - index.php