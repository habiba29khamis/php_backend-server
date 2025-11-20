# Report - PHP CRUD Cars (Assignment 7)

## Database schema
See `schema.sql`. Database name: `cars_db`. Table `cars` with fields:
- car_id INT AUTO_INCREMENT PRIMARY KEY
- make VARCHAR(100)
- model VARCHAR(100)
- year INT
- color VARCHAR(50)
- price DECIMAL(10,2)

## How to deploy (Apache2 + PHP + MySQL)
1. Install Apache, PHP and MySQL (on Ubuntu):
   - sudo apt update
   - sudo apt install apache2 php php-mysql mysql-server
2. Place project files into Apache document root, e.g. `/var/www/html/cars`:
   - sudo mkdir -p /var/www/html/cars
   - sudo cp -r * /var/www/html/cars
   - sudo chown -R www-data:www-data /var/www/html/cars
3. Import schema:
   - mysql -u root -p < schema.sql
4. Edit `db.php` with correct DB credentials if different.
5. Restart Apache:
   - sudo systemctl restart apache2

## Endpoints and testing (examples using curl)

1. Index - get all cars (GET)
   - URL: http://your-server/cars/index.php
   - curl: curl http://localhost/cars/index.php
   - Result: JSON array of all cars

2. Show - get a car by id (GET) [SAFE]
   - URL: http://your-server/cars/show.php?car_id=1
   - curl: curl "http://localhost/cars/show.php?car_id=1"

3. Show (Vulnerable) - intentionally vulnerable endpoint
   - URL: http://your-server/cars/show_vuln.php?car_id=1
   - Vulnerability: the `car_id` is concatenated into SQL without sanitization.
   - Example SQL injection exploitation:
     - Payload to return all rows: car_id=0 OR 1=1
     - curl: curl "http://localhost/cars/show_vuln.php?car_id=0%20OR%201=1"
     - Explanation: the SQL becomes `SELECT * FROM cars WHERE car_id = 0 OR 1=1` which is always true and returns all rows.
     - Another demonstration to extract database version (if an error-based or union-based technique is allowed) would depend on DBMS settings and is not necessary here.

4. Create - create a car (POST)
   - URL: http://your-server/cars/create.php
   - curl JSON:
     curl -X POST -H "Content-Type: application/json" -d '{"make":"Kia","model":"Rio","year":2019,"color":"Blue","price":12000}' http://localhost/cars/create.php

5. Update - update a car (POST)
   - URL: http://your-server/cars/update.php
   - curl:
     curl -X POST -H "Content-Type: application/json" -d '{"car_id":1,"color":"Silver","price":14500}' http://localhost/cars/update.php

6. Delete - delete a car (POST)
   - URL: http://your-server/cars/delete.php
   - curl:
     curl -X POST -H "Content-Type: application/json" -d '{"car_id":3}' http://localhost/cars/delete.php

## SQL Injection endpoint exploited (explanation)
- The vulnerable file `show_vuln.php` constructs the SQL query by directly inserting the `car_id` GET parameter into the SQL string.
- Example: if the attacker sends `car_id=0 OR 1=1`, the SQL becomes:
  `SELECT * FROM cars WHERE car_id = 0 OR 1=1`
  Because `1=1` is always true, the WHERE clause is effectively bypassed and all rows are returned.
- How to fix: Always use prepared statements with bound parameters (see `show.php`) and validate/whitelist inputs.

## What I included in the zip
- All PHP files
- schema.sql
- this report.md
- README.md

## Notes about screenshots (what to capture)
For the assignment you must include screenshots for each endpoint result. Suggested screenshots:
- Importing the schema in MySQL (terminal or phpMyAdmin)
- curl output or browser view of index.php (list)
- curl output or browser view of show.php for an existing id
- curl output showing the SQL injection on show_vuln.php (payload and response)
- curl output for create.php showing created id
- curl output for update.php showing rows affected
- curl output for delete.php showing rows affected

Since I cannot take screenshots of your local environment, run the curl commands above on your machine and take screenshots of the terminal/browser responses to include in your report.
