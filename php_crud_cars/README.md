PHP CRUD Cars - Assignment 7
============================

Files:
- db.php            : Database connection (PDO). Update credentials if needed.
- index.php         : GET all cars (Index)
- show.php          : GET a car by car_id (safe, prepared statement)
- show_vuln.php     : GET a car by car_id (vulnerable to SQL injection)
- create.php        : POST to create a car (accepts JSON or form-data)
- update.php        : POST to update a car (accepts JSON or form-data)
- delete.php        : POST to delete a car (car_id)
- schema.sql        : SQL to create database, table and sample rows
- report.md         : Report with screenshots instructions, SQLi explanation, schema and testing examples
- zip this folder to upload to your apache www directory or place files inside /var/www/html/yourfolder
