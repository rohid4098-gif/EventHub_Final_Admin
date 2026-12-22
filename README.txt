EVENTHUB - FINAL TERM ADMIN MODULE

WHAT IS INCLUDED
- Dashboard with live database counts
- Manage Users: view, add, block, unblock, delete
- Approve Events: view, approve, reject
- Manage Categories: view, add, delete
- PHP + MySQLi procedural style + simple MVC folders
- Existing CSS look retained; JavaScript is only used for delete confirmation

IMPORTANT DATABASE NOTE
The database name is eventhub_db as requested. The SQL file creates these tables:
users(id, name, email, role, status)
events(id, event_name, organizer, event_date, status)
categories(id, category_name)
Before merging, share these exact table and column names with your group. If another member has already designed these tables differently, agree on one common schema and update the model queries. Do not import conflicting CREATE TABLE definitions into a shared database.

HOW TO RUN
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin and import database.sql.
3. Copy the EventHub-Final folder into C:\xampp\htdocs.
4. If your MySQL username/password differs, edit model/db.php. Default here is root with an empty password.
5. Open http://localhost/EventHub-Final/view/index.php

WHY THERE ARE PHP FILES WITH HTML TAGS
There are no standalone .html files. PHP pages still contain HTML markup because PHP generates the page sent to the browser. This is normal PHP development and matches the course examples.

MVC
model/db.php: database connection
model/adminModel.php: database queries and functions
controller/adminController.php: receives POST actions, validates, calls model, sets session messages and redirects
view/*.php: pages and forms

SCOPE
No login/authentication, event creation, or file upload was added. The Add User form creates a user record only; it does not create login credentials. Those can be integrated by other group members.
